<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Upload de fichiers par morceaux (chunks).
 *
 * Le navigateur découpe le fichier en morceaux assez petits pour passer sous la limite
 * de taille des requêtes du serveur web (nginx client_max_body_size, erreur 413),
 * puis le serveur les réassemble et contrôle le fichier final.
 *
 * Les morceaux sont stockés sur le disque privé « local » dans chunked-uploads/{id}/ :
 *  - meta.json : nom, taille attendue, nombre de morceaux, propriétaire, état
 *  - part-{index} : chaque morceau reçu
 *  - file : le fichier réassemblé, une fois l'upload terminé
 */
class ChunkedUploadService
{
    public const MAX_FILE_SIZE = 20 * 1024 * 1024; // aligné sur la validation des sliders (max:20240 Ko)
    public const MAX_CHUNK_SIZE = 1024 * 1024;
    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    public const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    private const BASE_DIR = 'chunked-uploads';
    private const EXPIRATION_HOURS = 24;

    private function disk()
    {
        return Storage::disk('local');
    }

    private function dir(string $uploadId): string
    {
        return self::BASE_DIR . '/' . $uploadId;
    }

    private function readMeta(string $uploadId): ?array
    {
        if (!Str::isUuid($uploadId) || !$this->disk()->exists($this->dir($uploadId) . '/meta.json')) {
            return null;
        }

        return json_decode($this->disk()->get($this->dir($uploadId) . '/meta.json'), true);
    }

    private function writeMeta(string $uploadId, array $meta): void
    {
        $this->disk()->put($this->dir($uploadId) . '/meta.json', json_encode($meta));
    }

    /**
     * Démarre un upload. Retourne l'identifiant et le nombre de morceaux attendus.
     */
    public function start(string $filename, int $size, int $chunkSize, int $userId): array
    {
        $this->pruneExpired();

        $uploadId = (string) Str::uuid();
        $meta = [
            'filename' => $filename,
            'extension' => strtolower(pathinfo($filename, PATHINFO_EXTENSION)),
            'size' => $size,
            'chunk_size' => $chunkSize,
            'total_chunks' => (int) ceil($size / $chunkSize),
            'user_id' => $userId,
            'completed' => false,
            'created_at' => now()->timestamp,
        ];
        $this->disk()->makeDirectory($this->dir($uploadId));
        $this->writeMeta($uploadId, $meta);

        return ['upload_id' => $uploadId, 'total_chunks' => $meta['total_chunks'], 'chunk_size' => $chunkSize];
    }

    /**
     * Enregistre un morceau. Retourne un message d'erreur, ou null si tout va bien.
     */
    public function storeChunk(string $uploadId, int $index, UploadedFile $chunk, int $userId): ?string
    {
        $meta = $this->readMeta($uploadId);
        if (!$meta || $meta['user_id'] !== $userId) {
            return 'Upload introuvable.';
        }
        if ($meta['completed']) {
            return 'Cet upload est déjà terminé.';
        }
        if ($index < 0 || $index >= $meta['total_chunks']) {
            return 'Numéro de morceau invalide.';
        }
        if ($chunk->getSize() > $meta['chunk_size']) {
            return 'Morceau trop volumineux.';
        }

        $this->disk()->putFileAs($this->dir($uploadId), $chunk, 'part-' . $index);

        return null;
    }

    /**
     * Réassemble les morceaux et contrôle le fichier. Retourne un message d'erreur, ou null.
     * En cas de fichier invalide, l'upload est supprimé.
     */
    public function complete(string $uploadId, int $userId): ?string
    {
        $meta = $this->readMeta($uploadId);
        if (!$meta || $meta['user_id'] !== $userId) {
            return 'Upload introuvable.';
        }
        if ($meta['completed']) {
            return null;
        }

        $dir = $this->dir($uploadId);
        for ($i = 0; $i < $meta['total_chunks']; $i++) {
            if (!$this->disk()->exists("{$dir}/part-{$i}")) {
                return "Le morceau {$i} est manquant.";
            }
        }

        $finalPath = $this->disk()->path("{$dir}/file");
        $out = fopen($finalPath, 'wb');
        if ($out === false) {
            throw new RuntimeException("Impossible de créer le fichier {$finalPath}");
        }
        for ($i = 0; $i < $meta['total_chunks']; $i++) {
            $in = fopen($this->disk()->path("{$dir}/part-{$i}"), 'rb');
            stream_copy_to_stream($in, $out);
            fclose($in);
        }
        fclose($out);

        $error = $this->validateAssembledFile($finalPath, $meta);
        if ($error) {
            $this->discard($uploadId);

            return $error;
        }

        for ($i = 0; $i < $meta['total_chunks']; $i++) {
            $this->disk()->delete("{$dir}/part-{$i}");
        }
        $meta['completed'] = true;
        $meta['mime'] = mime_content_type($finalPath);
        $this->writeMeta($uploadId, $meta);

        return null;
    }

    private function validateAssembledFile(string $path, array $meta): ?string
    {
        if (filesize($path) !== $meta['size']) {
            return 'La taille du fichier reçu ne correspond pas à la taille annoncée.';
        }
        $mime = mime_content_type($path);
        if (!in_array($mime, self::ALLOWED_MIME_TYPES, true) || @getimagesize($path) === false) {
            return 'Le fichier reçu n\'est pas une image valide (JPG, PNG ou WebP).';
        }

        return null;
    }

    /**
     * Vérifie qu'un upload est terminé et appartient à l'utilisateur. Retourne un message d'erreur, ou null.
     */
    public function checkReady(string $uploadId, int $userId): ?string
    {
        $meta = $this->readMeta($uploadId);
        if (!$meta || $meta['user_id'] !== $userId) {
            return 'Upload introuvable.';
        }
        if (!$meta['completed']) {
            return 'L\'upload n\'est pas terminé.';
        }

        return null;
    }

    /**
     * Déplace le fichier terminé vers sa destination finale et nettoie l'upload.
     * Retourne le chemin relatif sur le disque de destination.
     */
    public function consume(string $uploadId, int $userId, string $destinationDir, string $destinationDisk = 'public'): string
    {
        if ($error = $this->checkReady($uploadId, $userId)) {
            throw new RuntimeException($error);
        }
        $meta = $this->readMeta($uploadId);
        $extension = $meta['mime'] === 'image/png' ? 'png' : ($meta['mime'] === 'image/webp' ? 'webp' : 'jpg');
        $target = trim($destinationDir, '/') . '/' . Str::random(40) . '.' . $extension;

        $stream = fopen($this->disk()->path($this->dir($uploadId) . '/file'), 'rb');
        Storage::disk($destinationDisk)->writeStream($target, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }
        $this->discard($uploadId);

        return $target;
    }

    public function checkOwner(string $uploadId, int $userId): bool
    {
        $meta = $this->readMeta($uploadId);

        return $meta && $meta['user_id'] === $userId;
    }

    public function discard(string $uploadId): void
    {
        if (Str::isUuid($uploadId)) {
            $this->disk()->deleteDirectory($this->dir($uploadId));
        }
    }

    /** Supprime les uploads abandonnés depuis plus de 24 h */
    public function pruneExpired(): void
    {
        $limit = now()->subHours(self::EXPIRATION_HOURS)->timestamp;
        foreach ($this->disk()->directories(self::BASE_DIR) as $dir) {
            $id = basename($dir);
            $meta = $this->readMeta($id);
            if ($meta && $meta['created_at'] < $limit) {
                $this->disk()->deleteDirectory($dir);
            }
        }
    }
}
