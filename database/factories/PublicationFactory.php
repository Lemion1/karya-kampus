<?php

namespace Database\Factories;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst(fake()->unique()->sentence(5));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'body' => "## Ringkasan Materi\n\n".fake()->paragraph(4)."\n\n### Poin Penting\n\n- ".fake()->sentence()."\n- ".fake()->sentence()."\n\n```php\n// Contoh implementasi ringkas\necho 'KaryaKampus';\n```\n",
            'category' => fake()->randomElement(PublicationCategory::cases()),
            'status' => PublicationStatus::Published,
            'cover_path' => null,
            'document_path' => null,
            'views_count' => fake()->numberBetween(5, 500),
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublicationStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublicationStatus::Published,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PublicationStatus::Archived,
        ]);
    }
}
