<?php

namespace Tests\Feature;

use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ChunkedUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->admin = User::factory()->create(['profile' => 'admin']);
    }

    /** Contenu binaire d'une vraie image PNG */
    private function pngBytes(int $width = 400, int $height = 300): string
    {
        $image = imagecreatetruecolor($width, $height);
        // Bruit pour que le fichier dépasse plusieurs morceaux
        for ($i = 0; $i < 20000; $i++) {
            imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), random_int(0, 0xFFFFFF));
        }
        ob_start();
        imagepng($image, null, 0);
        imagedestroy($image);

        return ob_get_clean();
    }

    /** Envoie un fichier morceau par morceau et retourne l'identifiant d'upload */
    private function uploadInChunks(string $bytes, string $filename = 'slide.png', int $chunkSize = 100_000, bool $complete = true): string
    {
        $init = $this->postJson('/api/chunked-uploads', [
            'filename' => $filename,
            'size' => strlen($bytes),
            'chunk_size' => $chunkSize,
        ])->assertCreated();

        $uploadId = $init->json('data.upload_id');
        $chunks = str_split($bytes, $chunkSize);

        foreach ($chunks as $index => $chunk) {
            $this->post("/api/chunked-uploads/{$uploadId}/chunks", [
                'index' => $index,
                'chunk' => UploadedFile::fake()->createWithContent("part-{$index}", $chunk),
            ], ['Accept' => 'application/json'])->assertOk();
        }

        if ($complete) {
            $this->postJson("/api/chunked-uploads/{$uploadId}/complete")->assertOk();
        }

        return $uploadId;
    }

    public function test_guest_cannot_start_an_upload(): void
    {
        $this->postJson('/api/chunked-uploads', ['filename' => 'a.png', 'size' => 10, 'chunk_size' => 10])
            ->assertUnauthorized();
    }

    public function test_file_sent_in_chunks_is_reassembled_and_used_by_a_new_slider(): void
    {
        Sanctum::actingAs($this->admin);
        $bytes = $this->pngBytes();
        $this->assertGreaterThan(300_000, strlen($bytes), 'Le fichier de test doit nécessiter plusieurs morceaux');

        $uploadId = $this->uploadInChunks($bytes);

        $response = $this->postJson('/api/sliders', [
            'slide_upload_id' => $uploadId,
            'text' => 'Nouvelle slide',
            'is_published' => true,
        ])->assertOk()->assertJsonPath('status', 201);

        $slider = Slider::findOrFail($response->json('data.slider.id'));
        $this->assertStringStartsWith('/storage/sliders/', $slider->slide_path);
        $storedPath = substr($slider->slide_path, strlen('/storage/'));
        Storage::disk('public')->assertExists($storedPath);
        $this->assertSame($bytes, Storage::disk('public')->get($storedPath));
        // Les fichiers temporaires sont nettoyés
        Storage::disk('local')->assertMissing("chunked-uploads/{$uploadId}");
    }

    public function test_existing_slider_image_can_be_replaced_with_a_chunked_upload(): void
    {
        Sanctum::actingAs($this->admin);
        $slider = Slider::create([
            'user_id' => $this->admin->id,
            'slide_path' => '/storage/sliders/ancienne.jpg',
            'text' => 'Institution d’épargne et de crédit',
            'is_published' => true,
        ]);

        $uploadId = $this->uploadInChunks($this->pngBytes());

        $this->postJson("/api/sliders/{$slider->id}", [
            '_method' => 'PUT',
            'slide_upload_id' => $uploadId,
            'text' => $slider->text,
            'is_published' => true,
        ])->assertOk()->assertJsonPath('status', 200);

        $slider->refresh();
        $this->assertNotSame('/storage/sliders/ancienne.jpg', $slider->slide_path);
        Storage::disk('public')->assertExists(substr($slider->slide_path, strlen('/storage/')));
    }

    public function test_complete_fails_when_a_chunk_is_missing(): void
    {
        Sanctum::actingAs($this->admin);
        $bytes = $this->pngBytes();

        $uploadId = $this->postJson('/api/chunked-uploads', [
            'filename' => 'slide.png', 'size' => strlen($bytes), 'chunk_size' => 100_000,
        ])->json('data.upload_id');

        $this->post("/api/chunked-uploads/{$uploadId}/chunks", [
            'index' => 0,
            'chunk' => UploadedFile::fake()->createWithContent('part-0', substr($bytes, 0, 100_000)),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->postJson("/api/chunked-uploads/{$uploadId}/complete")->assertStatus(422);
    }

    public function test_assembled_file_that_is_not_an_image_is_rejected(): void
    {
        Sanctum::actingAs($this->admin);
        // Faux fichier « .png » qui contient du code
        $bytes = str_repeat('<?php echo "pas une image"; ?>', 10_000);

        $uploadId = $this->uploadInChunks($bytes, 'slide.png', 100_000, complete: false);

        $this->postJson("/api/chunked-uploads/{$uploadId}/complete")->assertStatus(422);
        Storage::disk('local')->assertMissing("chunked-uploads/{$uploadId}");
    }

    public function test_upload_larger_than_the_limit_is_refused_at_start(): void
    {
        Sanctum::actingAs($this->admin);

        $this->postJson('/api/chunked-uploads', [
            'filename' => 'enorme.png',
            'size' => 50 * 1024 * 1024,
            'chunk_size' => 512 * 1024,
        ])->assertStatus(422);
    }

    public function test_disallowed_extension_is_refused_at_start(): void
    {
        Sanctum::actingAs($this->admin);

        $this->postJson('/api/chunked-uploads', [
            'filename' => 'script.php',
            'size' => 1000,
            'chunk_size' => 512 * 1024,
        ])->assertStatus(422);
    }

    public function test_upload_cannot_be_used_by_another_user(): void
    {
        Sanctum::actingAs($this->admin);
        $uploadId = $this->uploadInChunks($this->pngBytes());

        $otherAdmin = User::factory()->create(['profile' => 'admin']);
        Sanctum::actingAs($otherAdmin);

        $this->postJson('/api/sliders', [
            'slide_upload_id' => $uploadId,
            'is_published' => true,
        ])->assertOk()->assertJsonPath('status', 400);
        $this->assertSame(0, Slider::count());
    }

    public function test_slider_cannot_use_an_upload_that_is_not_completed(): void
    {
        Sanctum::actingAs($this->admin);
        $uploadId = $this->uploadInChunks($this->pngBytes(), complete: false);

        $this->postJson('/api/sliders', [
            'slide_upload_id' => $uploadId,
            'is_published' => true,
        ])->assertOk()->assertJsonPath('status', 400);
        $this->assertSame(0, Slider::count());
    }
}
