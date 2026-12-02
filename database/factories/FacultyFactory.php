<?php

namespace Database\Factories;

use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Faculty>
 */
class FacultyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Fakultas '.fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'code' => strtoupper(fake()->unique()->lexify('F??')),
        ];
    }
}
