<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FileStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_cover_and_private_document_are_stored_on_separate_disks(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create();

        $this->actingAs($user)->post('/publications', [
            'title' => 'Modul Penyimpanan File Laravel 13',
            'body' => 'Materi lengkap tentang disk public dan local private di Laravel 13.',
            'category' => PublicationCategory::ModulPraktikum->value,
            'status' => PublicationStatus::Published->value,
            'cover' => UploadedFile::fake()->image('cover.png'),
            'document' => UploadedFile::fake()->create('modul-privat.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $publication = Publication::firstOrFail();

        Storage::disk('public')->assertExists($publication->cover_path);
        Storage::disk('local')->assertExists($publication->document_path);
        Storage::disk('public')->assertMissing($publication->document_path);

        $signedDownload = URL::signedRoute('documents.download', ['publication' => $publication]);
        $this->get($signedDownload)->assertOk();
    }
}
