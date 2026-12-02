<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prodiList = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Elektro',
            'Manajemen',
            'Ilmu Komputer',
            'Desain Komunikasi Visual',
        ];

        return [
            'user_id' => User::factory(),
            'prodi' => fake()->randomElement($prodiList),
            'angkatan' => fake()->numberBetween(2020, 2026),
            'bio' => fake()->sentence(15),
            'linkedin_url' => 'https://linkedin.com/in/'.fake()->slug(2),
        ];
    }
}
