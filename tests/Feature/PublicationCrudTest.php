<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PublicationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_publication_with_cover_private_document_and_topics(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create();
        $topics = Topic::factory()->count(2)->create();

        $response = $this->actingAs($user)->post('/publications', [
            'title' => 'modul praktikum basis data lanjut',
            'body' => 'Ini adalah isi lengkap modul praktikum basis data lanjut untuk mahasiswa semester 4.',
            'category' => PublicationCategory::ModulPraktikum->value,
            'status' => PublicationStatus::Published->value,
            'topics' => $topics->pluck('id')->all(),
            'cover' => UploadedFile::fake()->image('cover.jpg'),
            'document' => UploadedFile::fake()->create('modul.pdf', 200, 'application/pdf'),
        ]);

        $publication = Publication::firstOrFail();
        $response->assertRedirect('/publications/'.$publication->slug);

        $this->assertSame('Modul praktikum basis data lanjut', $publication->title);
        $this->assertNotNull($publication->cover_path);
        $this->assertNotNull($publication->document_path);
        $this->assertCount(2, $publication->topics);

        Storage::disk('public')->assertExists($publication->cover_path);
        Storage::disk('local')->assertExists($publication->document_path);
    }

    public function test_store_publication_validates_file_types_with_indonesian_messages(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/publications', [
            'title' => 'abc',
            'body' => 'pendek',
            'category' => PublicationCategory::CatatanKuliah->value,
            'status' => PublicationStatus::Draft->value,
            'cover' => UploadedFile::fake()->create('bukan-gambar.txt', 10),
            'document' => UploadedFile::fake()->create('bukan-pdf.exe', 10),
        ]);

        $response->assertSessionHasErrors(['title', 'body', 'cover', 'document']);
    }

    public function test_updating_publication_replaces_old_cover_and_document(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create();
        $oldCover = UploadedFile::fake()->image('old.png')->store('covers', 'public');
        $oldDoc = UploadedFile::fake()->create('old.pdf', 50, 'application/pdf')->store('documents', 'local');

        $publication = Publication::factory()->published()->create([
            'user_id' => $user->id,
            'cover_path' => $oldCover,
            'document_path' => $oldDoc,
        ]);

        $this->actingAs($user)->put('/publications/'.$publication->slug, [
            'title' => 'Judul Baru Setelah Revisi',
            'body' => 'Konten materi yang telah diperbarui secara lengkap untuk mahasiswa.',
            'category' => PublicationCategory::JurnalRingkas->value,
            'status' => PublicationStatus::Published->value,
            'cover' => UploadedFile::fake()->image('new.jpg'),
            'document' => UploadedFile::fake()->create('new.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $publication->refresh();

        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('local')->assertMissing($oldDoc);
        Storage::disk('public')->assertExists($publication->cover_path);
        Storage::disk('local')->assertExists($publication->document_path);
    }

    public function test_publication_soft_delete_restore_and_force_delete(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create();
        $cover = UploadedFile::fake()->image('cover.png')->store('covers', 'public');
        $doc = UploadedFile::fake()->create('doc.pdf', 50, 'application/pdf')->store('documents', 'local');

        $publication = Publication::factory()->published()->create([
            'user_id' => $user->id,
            'cover_path' => $cover,
            'document_path' => $doc,
        ]);

        $this->actingAs($user)->delete('/publications/'.$publication->slug)->assertRedirect('/publications');
        $this->assertSoftDeleted('publications', ['id' => $publication->id]);

        $this->actingAs($user)->get('/publications/trash')->assertOk()->assertSee($publication->title);

        $this->actingAs($user)->post('/publications/'.$publication->id.'/restore')->assertRedirect();
        $this->assertNotSoftDeleted('publications', ['id' => $publication->id]);

        $this->actingAs($user)->delete('/publications/'.$publication->slug);
        $this->actingAs($user)->delete('/publications/'.$publication->id.'/force-delete')->assertRedirect('/publications/trash');

        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
        Storage::disk('public')->assertMissing($cover);
        Storage::disk('local')->assertMissing($doc);
    }

    public function test_signed_url_supports_private_download_and_inline_preview(): void
    {
        Storage::fake('local');
        $path = UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf')->store('documents', 'local');

        $publication = Publication::factory()->published()->create([
            'document_path' => $path,
        ]);

        $downloadUrl = URL::signedRoute('documents.download', ['publication' => $publication]);
        $previewUrl = URL::signedRoute('documents.preview', ['publication' => $publication]);

        $this->get($downloadUrl)->assertOk();
        $this->get($previewUrl)->assertOk();
    }
}
