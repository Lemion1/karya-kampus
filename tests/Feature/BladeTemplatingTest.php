<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\User;
use App\Support\ReadingTime;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BladeTemplatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_alert_component_renders_with_type_and_title(): void
    {
        $view = $this->blade(
            '<x-alert type="success" title="Sukses">Data berhasil disimpan.</x-alert>'
        );

        $view->assertSee('Sukses');
        $view->assertSee('Data berhasil disimpan.');
        $view->assertSee('bg-emerald-50');
    }

    public function test_card_component_renders_named_slots(): void
    {
        $view = $this->blade('
            <x-card>
                <x-slot:header>Judul Kartu</x-slot:header>
                Isi utama kartu
                <x-slot:footer>Footer Kartu</x-slot:footer>
            </x-card>
        ');

        $view->assertSee('Judul Kartu');
        $view->assertSee('Isi utama kartu');
        $view->assertSee('Footer Kartu');
    }

    public function test_nav_menu_and_nav_item_share_aware_color(): void
    {
        $view = $this->blade('
            <x-nav-menu color="emerald">
                <x-nav-item href="/dashboard" :active="true">Dashboard</x-nav-item>
            </x-nav-menu>
        ');

        $view->assertSee('text-emerald-700');
        $view->assertSee('Dashboard');
    }

    public function test_custom_blade_directives_and_stringable_echo_handler(): void
    {
        $date = Carbon::parse('2026-12-02 10:30:00');
        $readingTime = new ReadingTime(str_repeat('kata ', 450));

        $rendered = Blade::render(
            'Waktu: @datetime($date) | Estimasi: {{ $readingTime }} | @disk("local") LocalDisk @enddisk',
            ['date' => $date, 'readingTime' => $readingTime]
        );

        $this->assertStringContainsString('02 Dec 2026, 10:30', $rendered);
        $this->assertStringContainsString('3 menit baca', $rendered);
        $this->assertStringContainsString('LocalDisk', $rendered);
    }

    public function test_dashboard_and_publications_render_with_blade_ecosystem(): void
    {
        $user = User::factory()->create(['is_verified_member' => true]);
        $publication = Publication::factory()->published()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ringkasan Akademik')
            ->assertSee('Target Kontribusi Semester');

        $this->get('/publications')
            ->assertOk()
            ->assertSee($publication->title);

        $this->get('/publications/'.$publication->slug)
            ->assertOk()
            ->assertSee('menit baca');
    }
}
