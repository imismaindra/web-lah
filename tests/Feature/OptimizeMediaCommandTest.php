<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OptimizeMediaCommandTest extends TestCase
{
    use RefreshDatabase;

    private function makeJpegBytes(int $width, int $height): string
    {
        $image = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($image, 30, 58, 95);
        imagefill($image, 0, 0, $bg);

        ob_start();
        imagejpeg($image, null, 90);
        $bytes = ob_get_clean();
        imagedestroy($image);

        return (string) $bytes;
    }

    public function test_dry_run_does_not_modify_files_or_database(): void
    {
        Storage::fake('public');

        $kategori = Kategori::create(['nama' => 'Sejarah', 'slug' => 'sejarah', 'deskripsi' => 'Desc']);
        $user = User::factory()->create();

        Storage::disk('public')->put('artikel/legacy-cover.jpg', $this->makeJpegBytes(1400, 800));
        Storage::disk('public')->put('avatars/legacy-avatar.jpg', $this->makeJpegBytes(500, 500));

        $artikel = Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Cover Lama',
            'konten' => '<p>Konten artikel.</p>',
            'gambar' => 'artikel/legacy-cover.jpg',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $penulis = Penulis::create([
            'user_id' => $user->id,
            'nama' => 'Penulis Uji',
            'slug' => 'penulis-uji',
            'avatar' => 'avatars/legacy-avatar.jpg',
        ]);

        $this->artisan('app:optimize-media', ['--dry-run' => true])
            ->assertSuccessful()
            ->expectsOutputToContain('Covers processed: 1, Avatars processed: 1');

        $this->assertSame('artikel/legacy-cover.jpg', $artikel->fresh()->gambar);
        $this->assertSame('avatars/legacy-avatar.jpg', $penulis->fresh()->avatar);
        Storage::disk('public')->assertExists('artikel/legacy-cover.jpg');
        Storage::disk('public')->assertExists('avatars/legacy-avatar.jpg');
    }

    public function test_command_optimizes_legacy_covers_and_avatars_idempotently(): void
    {
        Storage::fake('public');

        $kategori = Kategori::create(['nama' => 'Sejarah', 'slug' => 'sejarah', 'deskripsi' => 'Desc']);
        $user = User::factory()->create();

        Storage::disk('public')->put('artikel/legacy-cover.jpg', $this->makeJpegBytes(1400, 800));
        Storage::disk('public')->put('avatars/legacy-avatar.jpg', $this->makeJpegBytes(500, 500));

        $artikel = Artikel::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'judul' => 'Artikel Cover Lama',
            'konten' => '<p>Konten artikel.</p>',
            'gambar' => 'artikel/legacy-cover.jpg',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $penulis = Penulis::create([
            'user_id' => $user->id,
            'nama' => 'Penulis Uji',
            'slug' => 'penulis-uji',
            'avatar' => 'avatars/legacy-avatar.jpg',
        ]);

        $this->artisan('app:optimize-media')
            ->assertSuccessful()
            ->expectsOutputToContain('Covers processed: 1, Avatars processed: 1');

        $artikel->refresh();
        $penulis->refresh();

        $this->assertStringEndsWith('-large.webp', $artikel->gambar);
        $this->assertNotNull($artikel->srcset);
        $this->assertStringContainsString('400w', $artikel->srcset);
        $this->assertStringContainsString('800w', $artikel->srcset);
        $this->assertStringContainsString('1200w', $artikel->srcset);

        $base = str_replace('-large.webp', '', $artikel->gambar);
        Storage::disk('public')->assertMissing('artikel/legacy-cover.jpg');
        Storage::disk('public')->assertExists($base.'-thumb.webp');
        Storage::disk('public')->assertExists($base.'-medium.webp');
        Storage::disk('public')->assertExists($base.'-large.webp');
        Storage::disk('public')->assertExists($base.'-original.webp');

        $this->assertStringEndsWith('.webp', $penulis->avatar);
        Storage::disk('public')->assertMissing('avatars/legacy-avatar.jpg');
        Storage::disk('public')->assertExists($penulis->avatar);

        $avatarBytes = Storage::disk('public')->get($penulis->avatar);
        $dimensions = getimagesizefromstring($avatarBytes);
        $this->assertNotFalse($dimensions);
        $this->assertLessThanOrEqual(160, $dimensions[0]);
        $this->assertLessThanOrEqual(160, $dimensions[1]);

        // Second run must be idempotent (0 re-processed)
        $this->artisan('app:optimize-media')
            ->assertSuccessful()
            ->expectsOutputToContain('Covers processed: 0, Avatars processed: 0');
    }
}
