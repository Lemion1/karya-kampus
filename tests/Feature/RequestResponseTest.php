<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Models\ActivityLog;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Response;
use Tests\TestCase;

class RequestResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_typed_request_helpers_filter_publications(): void
    {
        Publication::factory()->published()->create([
            'title' => 'Catatan Laravel Lanjut',
            'category' => PublicationCategory::CatatanKuliah,
        ]);

        Publication::factory()->published()->create([
            'title' => 'Modul Jaringan Komputer',
            'category' => PublicationCategory::ModulPraktikum,
        ]);

        $response = $this->get('/publications?q=%20Laravel%20&category=catatan_kuliah&per_page=5&published_only=1');

        $response->assertOk();
        $response->assertSee('Catatan Laravel Lanjut');
        $response->assertDontSee('Modul Jaringan Komputer');
    }

    public function test_publication_show_supports_markdown_json_and_html_negotiation(): void
    {
        $publication = Publication::factory()->published()->create([
            'title' => 'Panduan Negotiation Laravel 13',
            'body' => 'Isi materi markdown murni.',
        ]);

        // 1. Markdown Negotiation
        $mdResponse = $this->get('/publications/'.$publication->slug, [
            'Accept' => 'text/markdown',
        ]);
        $mdResponse->assertOk();
        $mdResponse->assertHeader('X-Content-Format', 'markdown');
        $this->assertStringContainsString('text/markdown', (string) $mdResponse->headers->get('Content-Type'));
        $mdResponse->assertSee('# Panduan Negotiation Laravel 13');

        // 2. JSON Negotiation
        $jsonResponse = $this->getJson('/publications/'.$publication->slug);
        $jsonResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', $publication->slug);

        // 3. Default HTML
        $htmlResponse = $this->get('/publications/'.$publication->slug);
        $htmlResponse->assertOk();
        $htmlResponse->assertHeader('X-Content-Format', 'html');
    }

    public function test_static_pages_have_cache_control_and_etag_headers(): void
    {
        $privacy = $this->get('/privacy');
        $privacy->assertOk();
        $this->assertStringContainsString('max-age=30', (string) $privacy->headers->get('Cache-Control'));
        $this->assertNotNull($privacy->headers->get('ETag'));

        $terms = $this->get('/terms');
        $terms->assertOk();
        $this->assertNotNull($terms->headers->get('ETag'));
    }

    public function test_theme_toggle_queues_encrypted_cookie(): void
    {
        $response = $this->post('/theme/toggle');

        $response->assertRedirect();
        $response->assertCookie('theme', 'dark');
    }

    public function test_response_macros_return_standardized_json(): void
    {
        $success = Response::apiSuccess(['id' => 1], 'OK', 201);
        $this->assertSame(201, $success->getStatusCode());
        $this->assertSame('success', $success->getData(true)['status']);

        $error = Response::apiError('Gagal', 422, ['title' => ['Wajib diisi']]);
        $this->assertSame(422, $error->getStatusCode());
        $this->assertSame('error', $error->getData(true)['status']);
    }

    public function test_streaming_json_sse_and_generator_report_endpoints(): void
    {
        $user = User::factory()->create();
        $publication = Publication::factory()->published()->create(['user_id' => $user->id]);

        ActivityLog::query()->create([
            'user_id' => $user->id,
            'method' => 'GET',
            'path' => '/dashboard',
            'status_code' => 200,
            'duration_ms' => 12,
            'created_at' => now(),
        ]);

        // 1. streamJson
        $jsonStream = $this->get('/export/publications/stream-json');
        $jsonStream->assertOk();
        $content = $jsonStream->streamedContent();
        $this->assertStringContainsString($publication->slug, $content);

        // 2. SSE eventStream
        $sse = $this->actingAs($user)->get('/stream/activity');
        $sse->assertOk();
        $sseContent = $sse->streamedContent();
        $this->assertStringContainsString('event: activity', $sseContent);
        $this->assertStringContainsString('/dashboard', $sseContent);

        // 3. Generator CSV stream
        $csv = $this->get('/stream/report');
        $csv->assertOk();
        $csvContent = $csv->streamedContent();
        $this->assertStringContainsString('ID,Judul,Kategori,Views', $csvContent);
        $this->assertStringContainsString($publication->title, $csvContent);
    }
}
