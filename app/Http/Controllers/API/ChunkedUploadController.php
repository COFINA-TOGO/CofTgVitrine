<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\ChunkedUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Upload par morceaux
 *
 * Envoi de fichiers volumineux découpés en morceaux, pour contourner la limite
 * de taille des requêtes du serveur web (erreur 413).
 * Étapes : démarrer l'upload, envoyer chaque morceau, terminer l'upload,
 * puis transmettre l'upload_id à la ressource (ex. slide_upload_id pour un slider).
 */
class ChunkedUploadController extends Controller
{
    public function __construct(private ChunkedUploadService $uploads)
    {
    }

    private function ok(array $data = [], int $status = 200): JsonResponse
    {
        return response()->json(['status' => $status, 'data' => $data, 'messages' => []], $status);
    }

    private function error(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => $status, 'errors' => ['upload' => $message]], $status);
    }

    /**
     * Démarrer un upload
     *
     * @bodyParam filename   string  required Nom du fichier. Example: slide.jpg
     * @bodyParam size       integer required Taille totale en octets. Example: 4386097
     * @bodyParam chunk_size integer required Taille d'un morceau en octets. Example: 524288
     */
    public function start(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'filename' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                $extension = strtolower(pathinfo($value, PATHINFO_EXTENSION));
                if (!in_array($extension, ChunkedUploadService::ALLOWED_EXTENSIONS, true)) {
                    $fail('Format non autorisé (JPG, PNG ou WebP uniquement).');
                }
            }],
            'size' => ['required', 'integer', 'min:1', 'max:' . ChunkedUploadService::MAX_FILE_SIZE],
            'chunk_size' => ['required', 'integer', 'min:1024', 'max:' . ChunkedUploadService::MAX_CHUNK_SIZE],
        ], [
            'size.max' => 'Le fichier dépasse la taille maximale de 20 Mo.',
        ]);
        if ($validator->fails()) {
            return $this->error($validator->errors()->first());
        }

        $data = $this->uploads->start(
            $request->input('filename'),
            (int) $request->input('size'),
            (int) $request->input('chunk_size'),
            $request->user()->id,
        );

        return $this->ok($data, 201);
    }

    /**
     * Envoyer un morceau
     *
     * @urlParam  uploadId string  required Identifiant de l'upload.
     * @bodyParam index    integer required Numéro du morceau (à partir de 0). Example: 0
     * @bodyParam chunk    file    required Contenu du morceau.
     */
    public function chunk(Request $request, string $uploadId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'index' => ['required', 'integer', 'min:0'],
            'chunk' => ['required', 'file'],
        ]);
        if ($validator->fails()) {
            return $this->error($validator->errors()->first());
        }

        $error = $this->uploads->storeChunk($uploadId, (int) $request->input('index'), $request->file('chunk'), $request->user()->id);

        return $error ? $this->error($error) : $this->ok(['index' => (int) $request->input('index')]);
    }

    /**
     * Terminer un upload (réassemblage et contrôle du fichier)
     *
     * @urlParam uploadId string required Identifiant de l'upload.
     */
    public function complete(Request $request, string $uploadId): JsonResponse
    {
        $error = $this->uploads->complete($uploadId, $request->user()->id);

        return $error ? $this->error($error) : $this->ok(['upload_id' => $uploadId]);
    }

    /**
     * Annuler un upload
     *
     * @urlParam uploadId string required Identifiant de l'upload.
     */
    public function cancel(Request $request, string $uploadId): JsonResponse
    {
        if (!$this->uploads->checkOwner($uploadId, $request->user()->id)) {
            return $this->error('Upload introuvable.', 404);
        }
        $this->uploads->discard($uploadId);

        return $this->ok();
    }
}
