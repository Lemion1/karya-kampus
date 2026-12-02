<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'faculty_id' => Faculty::factory(),
            'name' => $name,
            'degree' => fake()->randomElement(['S1', 'D3']),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
        ];
    }
}
