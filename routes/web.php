<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FallbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublishPublicationController;
use App\Http\Controllers\StudyEventController;
use Illuminate\Support\Facades\Route;

Route::metadata([
    'head' => [
        'robots' => ['index,follow'],
        'author' => 'KaryaKampus',
    ],
])->group(function (): void {
    Route::get('/', HomeController::class)
        ->metadata([
            'head' => [
                'title' => 'Beranda — KaryaKampus',
                'description' => 'Portal repositori catatan kuliah, modul praktikum, karya mahasiswa, dan agenda kampus.',
            ],
        ])
        ->name('home');

    Route::view('/about', 'pages.about')
        ->metadata([
            'head' => [
                'title' => 'Tentang — KaryaKampus',
                'description' => 'Informasi platform akademik KaryaKampus untuk mahasiswa dan dosen.',
            ],
        ])
        ->name('about');

    Route::match(['get', 'post'], '/contact', [ContactController::class, 'handle'])
        ->metadata([
            'head' => [
                'title' => 'Kontak — KaryaKampus',
                'description' => 'Hubungi pengelola KaryaKampus untuk saran dan bantuan.',
            ],
        ])
        ->name('contact');

    Route::controller(ExploreController::class)->group(function (): void {
        Route::get('/explore', 'index')
            ->metadata([
                'head' => [
                    'title' => 'Jelajah Karya — KaryaKampus',
                    'description' => 'Jelajahi catatan kuliah dan modul praktikum kampus.',
                ],
            ])
            ->name('explore.index');

        Route::get('/categories/{category}', 'byCategory')->name('categories.show');

        Route::get('/contributors/id/{id}', 'byContributorId')
            ->whereNumber('id')
            ->name('contributors.by-id');

        Route::get('/archive/{year}/{month}', 'archive')
            ->whereNumber('year')
            ->whereAlpha('month')
            ->name('explore.archive');

        Route::get('/directory/{role}', 'byRole')
            ->whereIn('role', ['dosen', 'mahasiswa'])
            ->name('explore.role');
    });

    Route::scopeBindings()->group(function (): void {
        Route::get('/contributors/{contributor}/publications/{publication:slug}', [ExploreController::class, 'contributorPublication'])
            ->name('contributors.publications.show');
    });
});

Route::redirect('/home', '/dashboard');
Route::permanentRedirect('/modul', '/publications');

Route::middleware('auth')->group(function (): void {
    Route::get('/publications/trash', [PublicationController::class, 'trash'])->name('publications.trash');
    Route::post('/publications/{id}/restore', [PublicationController::class, 'restore'])->name('publications.restore');
    Route::delete('/publications/{id}/force-delete', [PublicationController::class, 'forceDestroy'])->name('publications.force-destroy');
});

Route::resource('publications', PublicationController::class);
Route::post('/publications/{publication}/publish', PublishPublicationController::class)
    ->middleware('auth')
    ->name('publications.publish');

Route::get('/documents/{publication}/download', DocumentDownloadController::class)
    ->middleware('signed')
    ->name('documents.download');
Route::get('/documents/{publication}/preview', [DocumentDownloadController::class, 'preview'])
    ->middleware('signed')
    ->name('documents.preview');

Route::resource('events', StudyEventController::class);

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::singleton('profile', ProfileController::class);
});

require __DIR__.'/auth.php';

Route::fallback([FallbackController::class, '__invoke']);
