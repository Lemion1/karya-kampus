<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Comment;
use App\Models\Faculty;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PublicationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sanctum_login_user_and_logout_flow(): void
    {
        $user = User::factory()->create();

        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $loginResponse->assertOk()
            ->assertHeader('X-API-Version', '1.0')
            ->assertHeader('Deprecation', 'true')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['token', 'token_type', 'user' => ['id', 'name', 'email', 'role']],
            ]);

        $token = $loginResponse->json('data.token');

        $this->withToken($token)
            ->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk();
    }

    public function test_sanctum_authenticated_user_can_create_publication_via_v1_api(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/publications', [
            'title' => 'Panduan Sanctum REST API Laravel 13',
            'body' => 'Dokumentasi lengkap implementasi Sanctum token dan versioned API.',
            'category' => PublicationCategory::CatatanKuliah->value,
            'status' => PublicationStatus::Published->value,
        ]);

        $response->assertCreated()
            ->assertHeader('X-API-Version', '1.0')
            ->assertHeader('Deprecation', 'true')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['id', 'title', 'slug', 'category', 'status', 'author'],
            ]);
    }

    public function test_v2_publications_returns_extended_metadata(): void
    {
        $faculty = Faculty::factory()->create();
        $user = User::factory()->create(['faculty_id' => $faculty->id]);
        $publication = Publication::factory()->published()->create(['user_id' => $user->id]);

        Comment::factory()->count(2)->create([
            'user_id' => $user->id,
            'commentable_type' => Publication::class,
            'commentable_id' => $publication->id,
        ]);

        $response = $this->getJson('/api/v2/publications/'.$publication->slug);

        $response->assertOk()
            ->assertHeader('X-API-Version', '2.0')
            ->assertHeaderMissing('Deprecation')
            ->assertJsonPath('data.comments_count', 2)
            ->assertJsonPath('data.faculty.code', $faculty->code)
            ->assertJsonStructure([
                'status',
                'data' => ['reading_time', 'comments_count', 'faculty'],
            ]);
    }

    public function test_standardized_json_errors_for_401_403_404_and_422(): void
    {
        // 401 Unauthenticated
        $this->getJson('/api/v1/user')
            ->assertUnauthorized()
            ->assertJsonPath('status', 'error');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $publication = Publication::factory()->published()->create(['user_id' => $owner->id]);

        // 403 Forbidden
        Sanctum::actingAs($other);
        $this->deleteJson('/api/v1/publications/'.$publication->slug)
            ->assertForbidden()
            ->assertJsonPath('status', 'error');

        // 422 Validation Error
        $this->postJson('/api/v1/publications', ['title' => 'a'])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error')
            ->assertJsonStructure(['status', 'message', 'errors']);

        // 404 Not Found
        $this->getJson('/api/v1/publications/slug-tidak-ada')
            ->assertNotFound()
            ->assertJsonPath('status', 'error');
    }

    public function test_ajax_comment_crud_and_fragment_search_work_without_reload(): void
    {
        $user = User::factory()->create();
        $publication = Publication::factory()->published()->create(['title' => 'Materi Ajax Fetch']);

        // Store comment via Ajax
        $storeRes = $this->actingAs($user)->postJson('/publications/'.$publication->slug.'/comments', [
            'body' => 'Penjelasan sangat jelas dan membantu!',
        ]);
        $storeRes->assertCreated()->assertJsonPath('data.body', 'Penjelasan sangat jelas dan membantu!');

        // Validation 422
        $this->actingAs($user)
            ->postJson('/publications/'.$publication->slug.'/comments', ['body' => ''])
            ->assertUnprocessable()
            ->assertJsonStructure(['status', 'message', 'errors' => ['body']]);

        // Delete comment via Ajax
        $commentId = $storeRes->json('data.id');
        $this->actingAs($user)
            ->deleteJson('/comments/'.$commentId)
            ->assertOk();

        $this->assertDatabaseMissing('comments', ['id' => $commentId]);

        // Fragment live search
        $this->get('/publications?q=Ajax&fragment=1')
            ->assertOk()
            ->assertSee('Materi Ajax Fetch')
            ->assertDontSee('<!DOCTYPE html>');
    }
}
