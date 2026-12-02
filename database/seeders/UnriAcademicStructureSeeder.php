<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UnriAcademicStructureSeeder extends Seeder
{
    /**
     * Seed all 10 official faculties and 62 study programs of Universitas Riau (UNRI).
     */
    public function run(): void
    {
        $structure = [
            [
                'code' => 'FMIPA',
                'name' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
                'programs' => [
                    ['S1', 'Sistem Informasi'],
                    ['S1', 'Matematika'],
                    ['S1', 'Statistika'],
                    ['S1', 'Fisika'],
                    ['S1', 'Kimia'],
                    ['S1', 'Biologi'],
                    ['D3', 'Manajemen Informatika'],
                ],
            ],
            [
                'code' => 'FT',
                'name' => 'Fakultas Teknik',
                'programs' => [
                    ['S1', 'Teknik Informatika'],
                    ['S1', 'Teknik Sipil'],
                    ['S1', 'Teknik Mesin'],
                    ['S1', 'Teknik Kimia'],
                    ['S1', 'Teknik Elektro'],
                    ['S1', 'Teknik Lingkungan'],
                    ['S1', 'Arsitektur'],
                    ['D3', 'Teknik Sipil'],
                    ['D3', 'Teknik Mesin'],
                    ['D3', 'Teknik Kimia'],
                    ['D3', 'Teknik Elektro'],
                    ['D3', 'Teknologi Pulp dan Kertas'],
                ],
            ],
            [
                'code' => 'FEB',
                'name' => 'Fakultas Ekonomi dan Bisnis',
                'programs' => [
                    ['S1', 'Akuntansi'],
                    ['S1', 'Manajemen'],
                    ['S1', 'Ekonomi Pembangunan'],
                    ['D3', 'Akuntansi'],
                    ['D3', 'Perpajakan'],
                ],
            ],
            [
                'code' => 'FISIP',
                'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik',
                'programs' => [
                    ['S1', 'Ilmu Administrasi Publik'],
                    ['S1', 'Ilmu Administrasi Bisnis'],
                    ['S1', 'Ilmu Pemerintahan'],
                    ['S1', 'Ilmu Hubungan Internasional'],
                    ['S1', 'Ilmu Komunikasi'],
                    ['S1', 'Sosiologi'],
                    ['D3', 'Usaha Perjalanan Wisata'],
                ],
            ],
            [
                'code' => 'FKIP',
                'name' => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'programs' => [
                    ['S1', 'Pendidikan Matematika'],
                    ['S1', 'Pendidikan Fisika'],
                    ['S1', 'Pendidikan Kimia'],
                    ['S1', 'Pendidikan Biologi'],
                    ['S1', 'Pendidikan Bahasa dan Sastra Indonesia'],
                    ['S1', 'Pendidikan Bahasa Inggris'],
                    ['S1', 'Pendidikan Bahasa Jepang'],
                    ['S1', 'Pendidikan Ekonomi'],
                    ['S1', 'Pendidikan Sejarah'],
                    ['S1', 'Pendidikan Pancasila dan Kewarganegaraan'],
                    ['S1', 'Bimbingan dan Konseling'],
                    ['S1', 'Pendidikan Guru Sekolah Dasar'],
                    ['S1', 'Pendidikan Guru Pendidikan Anak Usia Dini'],
                    ['S1', 'Pendidikan Luar Sekolah'],
                    ['S1', 'Pendidikan Jasmani Kesehatan dan Rekreasi'],
                    ['S1', 'Pendidikan Kepelatihan Olahraga'],
                ],
            ],
            [
                'code' => 'FP',
                'name' => 'Fakultas Pertanian',
                'programs' => [
                    ['S1', 'Agribisnis'],
                    ['S1', 'Agroteknologi'],
                    ['S1', 'Kehutanan'],
                    ['S1', 'Teknologi Hasil Pertanian'],
                    ['S1', 'Teknologi Industri Pertanian'],
                ],
            ],
            [
                'code' => 'FPK',
                'name' => 'Fakultas Perikanan dan Kelautan',
                'programs' => [
                    ['S1', 'Agrobisnis Perikanan'],
                    ['S1', 'Budidaya Perairan'],
                    ['S1', 'Ilmu Kelautan'],
                    ['S1', 'Manajemen Sumber Daya Perairan'],
                    ['S1', 'Pemanfaatan Sumber Daya Perikanan'],
                    ['S1', 'Teknologi Hasil Perikanan'],
                ],
            ],
            [
                'code' => 'FK',
                'name' => 'Fakultas Kedokteran',
                'programs' => [
                    ['S1', 'Kedokteran'],
                    ['S1', 'Kedokteran Hewan'],
                ],
            ],
            [
                'code' => 'FH',
                'name' => 'Fakultas Hukum',
                'programs' => [
                    ['S1', 'Ilmu Hukum'],
                ],
            ],
            [
                'code' => 'FKp',
                'name' => 'Fakultas Keperawatan',
                'programs' => [
                    ['S1', 'Ilmu Keperawatan'],
                ],
            ],
        ];

        foreach ($structure as $facultyData) {
            $faculty = Faculty::query()->updateOrCreate(
                ['code' => $facultyData['code']],
                ['name' => $facultyData['name']]
            );

            foreach ($facultyData['programs'] as [$degree, $programName]) {
                $slug = Str::slug($degree.' '.$programName);

                StudyProgram::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'faculty_id' => $faculty->id,
                        'name' => $programName,
                        'degree' => $degree,
                    ]
                );
            }
        }
    }
}
