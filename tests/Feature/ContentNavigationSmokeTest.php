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
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $publicRoutes = [
            '/',
            '/explore',
            '/publications',
            '/events',
            '/about',
            '/contact',
            '/privacy',
            '/terms',
            '/faculties/FMIPA',
            '/faculties/FT',
            '/publications?topic=laravel-13',
            '/categories/modul_praktikum',
        ];

        foreach ($publicRoutes as $uri) {
            $this->get($uri)->assertOk();
        }

        $studyProgram = StudyProgram::query()->where('slug', 's1-sistem-informasi')->firstOrFail();
        $this->get('/study-programs/'.$studyProgram->slug)->assertOk();

        $publicationWithPdf = Publication::query()->whereNotNull('document_path')->firstOrFail();
        $this->get('/publications/'.$publicationWithPdf->slug)->assertOk();

        Storage::disk('local')->assertExists($publicationWithPdf->document_path);

        $downloadUrl = URL::signedRoute('documents.download', ['publication' => $publicationWithPdf]);
        $previewUrl = URL::signedRoute('documents.preview', ['publication' => $publicationWithPdf]);

        $this->get($downloadUrl)->assertOk();
        $this->get($previewUrl)->assertOk();

        $event = StudyEvent::query()->firstOrFail();
        $this->get('/events/'.$event->slug)->assertOk();

        $user = User::query()->where('email', 'mahasiswa@karyakampus.test')->firstOrFail();
        $this->actingAs($user)->get('/events/'.$event->slug)->assertOk();
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }
}
