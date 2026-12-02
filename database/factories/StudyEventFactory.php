<?php

namespace Database\Factories;

use App\Models\StudyEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyEvent>
 */
class StudyEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst(fake()->unique()->sentence(4));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->paragraphs(3, true),
            'location' => fake()->randomElement([
                'Auditorium Utama Kampus',
                'Gedung Lab Terpadu Lt. 3',
                'Aula Fakultas Teknologi Informasi',
                'Hybrid (Zoom & Ruang Seminar B)',
            ]),
            'event_date' => now()->addDays(fake()->numberBetween(3, 45)),
            'registration_url' => fake()->url(),
            'poster_path' => null,
        ];
    }
}
