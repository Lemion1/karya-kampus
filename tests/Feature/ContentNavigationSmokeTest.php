<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ContentNavigationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_and_unri_academic_routes_render_without_errors(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $publicRoutes = [
            '/',
            '/explore',
            '/publications',
            '/publications?faculty=FMIPA',
            '/publications?topic=laravel-13',
            '/categories/modul_praktikum',
            '/events',
            '/about',
            '/contact',
            '/privacy',
            '/terms',
            '/faculties/FMIPA',
            '/faculties/FT',
        ];

        foreach ($publicRoutes as $uri) {
            $this->get($uri)->assertOk();
        }

        $studyProgram = StudyProgram::query()->where('slug', 's1-sistem-informasi')->firstOrFail();
        $this->get('/study-programs/'.$studyProgram->slug)->assertOk();

        $publications = Publication::all();
        $this->assertGreaterThanOrEqual(25, $publications->count());

        foreach ($publications as $publication) {
            $this->assertGreaterThanOrEqual(300, mb_strlen($publication->body));
            $this->assertNotNull($publication->cover_path);
            Storage::disk('public')->assertExists($publication->cover_path);

            $this->get('/publications/'.$publication->slug)->assertOk();

            if ($publication->document_path) {
                Storage::disk('local')->assertExists($publication->document_path);
                $downloadUrl = URL::signedRoute('documents.download', ['publication' => $publication]);
                $this->get($downloadUrl)->assertOk();
            }
        }

        $event = StudyEvent::query()->firstOrFail();
        $this->get('/events/'.$event->slug)->assertOk();

        $user = User::query()->where('email', 'mahasiswa@karyakampus.test')->firstOrFail();
        $this->actingAs($user)->get('/events/'.$event->slug)->assertOk();
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }
}
