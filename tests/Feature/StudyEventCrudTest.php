<?php

namespace Tests\Feature;

use App\Models\StudyEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyEventCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_crud_study_event_with_poster(): void
    {
        Storage::fake('public');

        $user = User::factory()->dosen()->create();

        $createResponse = $this->actingAs($user)->post('/events', [
            'title' => 'Seminar Nasional AI Kampus 2026',
            'description' => 'Seminar membahas penerapan kecerdasan buatan di dunia akademik dan industri.',
            'location' => 'Auditorium Utama',
            'event_date' => now()->addDays(10)->format('Y-m-d H:i'),
            'registration_url' => 'https://karyakampus.test/daftar-ai',
            'poster' => UploadedFile::fake()->image('poster.png'),
        ]);

        $event = StudyEvent::firstOrFail();
        $createResponse->assertRedirect('/events/'.$event->slug);

        $oldPoster = $event->poster_path;
        Storage::disk('public')->assertExists($oldPoster);

        $this->actingAs($user)->put('/events/'.$event->slug, [
            'title' => 'Seminar Nasional AI Kampus 2026 (Edisi Revisi)',
            'description' => 'Deskripsi terbaru seminar nasional kecerdasan buatan di kampus.',
            'location' => 'Gedung Serba Guna',
            'event_date' => now()->addDays(12)->format('Y-m-d H:i'),
            'poster' => UploadedFile::fake()->image('poster-baru.jpg'),
        ])->assertRedirect('/events/'.$event->slug);

        $event->refresh();
        Storage::disk('public')->assertMissing($oldPoster);
        Storage::disk('public')->assertExists($event->poster_path);

        $this->actingAs($user)->delete('/events/'.$event->slug)->assertRedirect('/events');
        $this->assertDatabaseMissing('study_events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($event->poster_path);
    }
}
