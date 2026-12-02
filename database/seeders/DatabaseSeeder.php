<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\Faculty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faculties = collect([
            ['name' => 'Fakultas Teknologi Informasi', 'code' => 'FTI'],
            ['name' => 'Fakultas Teknik', 'code' => 'FT'],
            ['name' => 'Fakultas Ekonomi dan Bisnis', 'code' => 'FEB'],
            ['name' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'code' => 'FMIPA'],
            ['name' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'code' => 'FISIP'],
        ])->map(fn (array $data) => Faculty::create($data));

        $password = Hash::make('password');

        $admin = User::factory()->admin()->create([
            'faculty_id' => $faculties[0]->id,
            'name' => 'Admin KaryaKampus',
            'email' => 'admin@karyakampus.test',
            'phone' => '081234567890',
            'password' => $password,
            'points' => 500,
        ]);

        $dosen = User::factory()->dosen()->create([
            'faculty_id' => $faculties[0]->id,
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'email' => 'dosen@karyakampus.test',
            'phone' => '081234567891',
            'password' => $password,
            'points' => 350,
        ]);

        $mahasiswa = User::factory()->mahasiswa()->create([
            'faculty_id' => $faculties[0]->id,
            'name' => 'Siti Aisyah',
            'email' => 'mahasiswa@karyakampus.test',
            'phone' => '081234567892',
            'password' => $password,
            'is_verified_member' => true,
            'points' => 150,
        ]);

        $extraUsers = $faculties->flatMap(function (Faculty $faculty) use ($password) {
            return User::factory()->count(2)->create([
                'faculty_id' => $faculty->id,
                'password' => $password,
                'role' => fake()->randomElement([UserRole::Dosen, UserRole::Mahasiswa]),
            ]);
        });

        $allUsers = collect([$admin, $dosen, $mahasiswa])->merge($extraUsers);

        $allUsers->each(function (User $user): void {
            Profile::factory()->create([
                'user_id' => $user->id,
            ]);
        });

        $topics = collect([
            'Laravel',
            'Basis Data',
            'Data Mining',
            'Jaringan Komputer',
            'UI/UX',
            'Algoritma',
            'Cloud Computing',
            'Keamanan Siber',
        ])->map(fn (string $name) => Topic::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]));

        $publications = Publication::factory()
            ->count(25)
            ->recycle($allUsers)
            ->create();

        $publications->each(function (Publication $publication) use ($topics, $allUsers): void {
            $publication->topics()->attach(
                $topics->random(rand(1, 3))->pluck('id')->all()
            );

            Comment::factory()->count(rand(1, 3))->create([
                'user_id' => $allUsers->random()->id,
                'commentable_type' => Publication::class,
                'commentable_id' => $publication->id,
            ]);
        });

        $organizers = collect([$admin, $dosen]);

        $events = StudyEvent::factory()
            ->count(10)
            ->recycle($organizers)
            ->create();

        $events->each(function (StudyEvent $event) use ($allUsers): void {
            Comment::factory()->count(rand(1, 2))->create([
                'user_id' => $allUsers->random()->id,
                'commentable_type' => StudyEvent::class,
                'commentable_id' => $event->id,
            ]);
        });
    }
}
