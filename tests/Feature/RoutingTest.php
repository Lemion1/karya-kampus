<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_view_and_redirects_work(): void
    {
        $this->get('/about')->assertOk()->assertSee('Tentang KaryaKampus');
        $this->get('/home')->assertRedirect('/dashboard');
        $this->get('/modul')->assertStatus(301)->assertRedirect('/publications');
    }

    public function test_contact_supports_get_and_post(): void
    {
        $this->get('/contact')->assertOk();

        $this->post('/contact', [
            'name' => 'Budi',
            'email' => 'budi@karyakampus.test',
            'subject' => 'Pertanyaan Modul',
            'message' => 'Halo, saya ingin bertanya mengenai modul Laravel.',
        ])->assertRedirect('/contact')->assertSessionHas('status');
    }

    public function test_route_parameter_constraints_enforce_valid_formats(): void
    {
        $user = User::factory()->create();

        $this->get('/contributors/id/'.$user->id)->assertOk();
        $this->get('/contributors/id/abc')->assertNotFound();

        $this->get('/archive/2026/desember')->assertOk();
        $this->get('/archive/abcd/12')->assertNotFound();

        $this->get('/directory/dosen')->assertOk();
        $this->get('/directory/admin')->assertNotFound();
    }

    public function test_implicit_enum_binding_resolves_valid_category_and_404_on_invalid(): void
    {
        $this->get('/categories/'.PublicationCategory::CatatanKuliah->value)
            ->assertOk()
            ->assertSee('Catatan Kuliah');

        $this->get('/categories/tidak-ada')->assertNotFound();
    }

    public function test_scoped_route_model_binding_and_explicit_contributor_binding(): void
    {
        $author = User::factory()->create(['name' => 'Rina Kartika']);
        $otherUser = User::factory()->create(['name' => 'Doni Saputra']);

        $publication = Publication::factory()->published()->create([
            'user_id' => $author->id,
        ]);

        $this->get('/contributors/Rina%20Kartika/publications/'.$publication->slug)
            ->assertOk()
            ->assertSee($publication->title);

        $this->get('/contributors/'.$otherUser->id.'/publications/'.$publication->slug)
            ->assertNotFound();
    }

    public function test_route_metadata_is_rendered_in_head(): void
    {
        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSee('<title>Tentang — KaryaKampus</title>', false);
        $response->assertSee('<meta name="author" content="KaryaKampus">', false);
        $response->assertSee('<meta name="robots" content="index,follow">', false);
    }

    public function test_signed_url_is_required_for_document_download(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/modul.pdf', 'dummy pdf content');

        $publication = Publication::factory()->published()->create([
            'document_path' => 'documents/modul.pdf',
        ]);

        $this->get('/documents/'.$publication->slug.'/download')->assertStatus(403);

        $signedUrl = URL::signedRoute('documents.download', ['publication' => $publication]);
        $this->get($signedUrl)->assertOk();
    }

    public function test_controller_middleware_protects_publication_write_and_study_events(): void
    {
        $this->get('/publications')->assertOk();
        $this->get('/publications/create')->assertRedirect('/login');
        $this->get('/events')->assertOk();
        $this->get('/events/create')->assertRedirect('/login');
    }

    public function test_invokable_publish_controller_publishes_draft(): void
    {
        $user = User::factory()->create();
        $draft = Publication::factory()->draft()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post('/publications/'.$draft->slug.'/publish')
            ->assertRedirect('/publications/'.$draft->slug);

        $this->assertSame(PublicationStatus::Published, $draft->fresh()->status);
    }

    public function test_fallback_route_returns_custom_404_page(): void
    {
        $this->get('/halaman-yang-tidak-pernah-ada')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
