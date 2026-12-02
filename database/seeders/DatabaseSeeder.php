<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UnriAcademicStructureSeeder::class,
            UnriUserSeeder::class,
        ]);

        $allUsers = User::all();
        $organizers = $allUsers->whereIn('role', [UserRole::Admin, UserRole::Dosen])->values();

        $topics = collect([
            'Laravel',
            'Basis Data',
            'Data Mining',
            'Jaringan Komputer',
            'UI/UX',
            'Algoritma',
            'Cloud Computing',
            'Keamanan Siber',
        ])->map(fn (string $name) => Topic::query()->firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));

        $publications = Publication::factory()
            ->count(25)
            ->recycle($allUsers)
            ->create();

        $publications->each(function (Publication $publication) use ($topics, $allUsers): void {
            $publication->topics()->syncWithoutDetaching(
                $topics->random(rand(1, 3))->pluck('id')->all()
            );

            Comment::factory()->count(rand(1, 3))->create([
                'user_id' => $allUsers->random()->id,
                'commentable_type' => Publication::class,
                'commentable_id' => $publication->id,
            ]);
        });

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
