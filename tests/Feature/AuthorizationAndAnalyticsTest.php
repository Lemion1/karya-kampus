<?php

namespace Tests\Feature;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Faculty;
use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\User;
use App\Services\AcademicMetricsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorizationAndAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_gates_allow_admin_and_block_inactive_users(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->mahasiswa()->create();
        $inactive = User::factory()->inactive()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('access-admin'));
        $this->assertFalse(Gate::forUser($mahasiswa)->allows('access-admin'));
        $this->assertFalse(Gate::forUser($inactive)->allows('active-account'));

        $this->actingAs($inactive)->get('/publications/create')->assertForbidden();
    }

    public function test_publication_policy_denies_non_owner_and_allows_admin_via_gate_before(): void
    {
        $owner = User::factory()->mahasiswa()->create();
        $other = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();

        $publication = Publication::factory()->published()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get('/publications/'.$publication->slug.'/edit')
            ->assertForbidden();

        $this->actingAs($other)
            ->delete('/publications/'.$publication->slug)
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/publications/'.$publication->slug.'/edit')
            ->assertOk();
    }

    public function test_study_event_policy_registered_via_use_policy_attribute(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();
        $dosen = User::factory()->dosen()->create();
        $event = StudyEvent::factory()->create(['user_id' => $dosen->id]);

        $this->actingAs($mahasiswa)->get('/events/create')->assertForbidden();
        $this->actingAs($dosen)->get('/events/create')->assertOk();
        $this->actingAs($mahasiswa)->get('/events/'.$event->slug.'/edit')->assertForbidden();
    }

    public function test_verified_member_middleware_blocks_unverified_exclusive_download(): void
    {
        Storage::fake('local');
        $doc = UploadedFile::fake()->create('modul.pdf', 50, 'application/pdf')->store('documents', 'local');
        $publication = Publication::factory()->published()->create(['document_path' => $doc]);

        $unverified = User::factory()->unverifiedMember()->create();
        $verified = User::factory()->create(['is_verified_member' => true]);

        $this->actingAs($unverified)->get('/documents/'.$publication->slug.'/exclusive')->assertForbidden();
        $this->actingAs($verified)->get('/documents/'.$publication->slug.'/exclusive')->assertOk();
    }

    public function test_terminable_middleware_logs_request_to_activity_logs(): void
    {
        $this->get('/about')->assertOk();

        $this->assertDatabaseHas('activity_logs', [
            'method' => 'GET',
            'path' => '/about',
            'status_code' => 200,
        ]);
    }

    public function test_admin_analytics_route_requires_admin_role_and_renders_metrics(): void
    {
        $faculty = Faculty::factory()->create();
        $admin = User::factory()->admin()->create(['faculty_id' => $faculty->id]);
        $mahasiswa = User::factory()->mahasiswa()->create(['faculty_id' => $faculty->id]);

        Publication::factory()->published()->create([
            'user_id' => $mahasiswa->id,
            'category' => PublicationCategory::CatatanKuliah,
            'views_count' => 150,
        ]);

        $this->actingAs($mahasiswa)->get('/admin/analytics')->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/analytics')
            ->assertOk()
            ->assertSee('Analitik Akademik Kampus')
            ->assertSee($faculty->name);

        $metrics = app(AcademicMetricsService::class)->summarizeCollectionMetrics();
        $this->assertSame(1, $metrics['popular_count']);
        $this->assertSame(150, $metrics['total_views_via_reduce']);
        $this->assertTrue($metrics['has_high_view_item']);
    }

    public function test_point_transfer_transaction_updates_sender_and_recipient_atomically(): void
    {
        $sender = User::factory()->create(['points' => 100]);
        $author = User::factory()->create(['points' => 20]);
        $publication = Publication::factory()->published()->create([
            'user_id' => $author->id,
            'status' => PublicationStatus::Published,
        ]);

        $this->actingAs($sender)
            ->post('/publications/'.$publication->slug.'/appreciate', ['amount' => 15])
            ->assertRedirect('/publications/'.$publication->slug);

        $this->assertSame(85, $sender->fresh()->points);
        $this->assertSame(35, $author->fresh()->points);

        $this->actingAs($sender)
            ->post('/publications/'.$publication->slug.'/appreciate', ['amount' => 50])
            ->assertSessionHasNoErrors();

        $this->assertSame(35, $sender->fresh()->points);

        $this->actingAs($sender)
            ->post('/publications/'.$publication->slug.'/appreciate', ['amount' => 40])
            ->assertSessionHasErrors('amount');

        $this->assertSame(35, $sender->fresh()->points);
    }
}
