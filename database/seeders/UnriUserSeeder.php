<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Faculty;
use App\Models\Profile;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UnriUserSeeder extends Seeder
{
    /**
     * Seed primary demo accounts and 20 realistic Universitas Riau civitas across all 10 faculties.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $fmipa = Faculty::query()->where('code', 'FMIPA')->firstOrFail();
        $siProgram = StudyProgram::query()->where('slug', 's1-sistem-informasi')->firstOrFail();

        $this->createUserWithProfile([
            'faculty_id' => $fmipa->id,
            'name' => 'Admin KaryaKampus UNRI',
            'email' => 'admin@karyakampus.test',
            'phone' => '081275000001',
            'password' => $password,
            'role' => UserRole::Admin,
            'is_verified_member' => true,
            'points' => 500,
        ], $siProgram, null, 'Administrator Portal Repositori Akademik KaryaKampus Universitas Riau.');

        $this->createUserWithProfile([
            'faculty_id' => $fmipa->id,
            'name' => 'Dr. Hendra Wijaya, M.Kom.',
            'email' => 'dosen@karyakampus.test',
            'phone' => '081275000002',
            'password' => $password,
            'role' => UserRole::Dosen,
            'is_verified_member' => true,
            'points' => 380,
        ], $siProgram, null, 'Dosen Program Studi Sistem Informasi FMIPA UNRI. Bidang riset: Rekayasa Perangkat Lunak dan Tata Kelola TI.');

        $this->createUserWithProfile([
            'faculty_id' => $fmipa->id,
            'name' => 'Sulthan Mahasiswa SI',
            'email' => 'mahasiswa@karyakampus.test',
            'phone' => '081275000003',
            'password' => $password,
            'role' => UserRole::Mahasiswa,
            'is_verified_member' => true,
            'points' => 200,
        ], $siProgram, 2024, 'Mahasiswa S1 Sistem Informasi FMIPA UNRI angkatan 2024. Aktif mengembangkan aplikasi web berbasis Laravel.');

        $civitasByFaculty = [
            'FMIPA' => [
                ['Dr. Ratna Sari, M.Si.', 'ratna.fmipa@unri.test', 's1-statistika', UserRole::Dosen, null, 'Dosen Statistika FMIPA UNRI dengan fokus pemodelan data lingkungan Riau.'],
                ['Nabila Putri Rahma', 'nabila.fmipa@unri.test', 's1-biologi', UserRole::Mahasiswa, 2023, 'Mahasiswa Biologi FMIPA UNRI yang meneliti keanekaragaman hayati lahan basah.'],
            ],
            'FT' => [
                ['Ir. Rahmat Hidayat, S.T., M.T.', 'rahmat.ft@unri.test', 's1-teknik-informatika', UserRole::Dosen, null, 'Dosen Teknik Informatika FT UNRI bidang arsitektur sistem terdistribusi.'],
                ['Dimas Pratama Putra', 'dimas.ft@unri.test', 's1-teknik-sipil', UserRole::Mahasiswa, 2022, 'Mahasiswa Teknik Sipil FT UNRI, anggota himpunan riset struktur tanah gambut.'],
            ],
            'FEB' => [
                ['Dr. Dewi Anggraini, S.E., M.Ak.', 'dewi.feb@unri.test', 's1-akuntansi', UserRole::Dosen, null, 'Dosen Akuntansi FEB UNRI yang membina riset akuntansi UMKM Pekanbaru.'],
                ['Fajar Ramadhan', 'fajar.feb@unri.test', 's1-manajemen', UserRole::Mahasiswa, 2024, 'Mahasiswa Manajemen FEB UNRI peminat pemasaran digital dan kewirausahaan.'],
            ],
            'FISIP' => [
                ['Dr. Syafrizal, M.Si.', 'syafrizal.fisip@unri.test', 's1-ilmu-administrasi-publik', UserRole::Dosen, null, 'Dosen Administrasi Publik FISIP UNRI fokus kebijakan tata kelola daerah.'],
                ['Ayu Lestari', 'ayu.fisip@unri.test', 's1-ilmu-komunikasi', UserRole::Mahasiswa, 2023, 'Mahasiswa Ilmu Komunikasi FISIP UNRI, pegiat jurnalisme kampus.'],
            ],
            'FKIP' => [
                ['Dr. Nurhayati, M.Pd.', 'nurhayati.fkip@unri.test', 's1-pendidikan-matematika', UserRole::Dosen, null, 'Dosen Pendidikan Matematika FKIP UNRI peneliti media pembelajaran interaktif.'],
                ['Rizky Maulana', 'rizky.fkip@unri.test', 's1-pendidikan-bahasa-inggris', UserRole::Mahasiswa, 2024, 'Mahasiswa Pendidikan Bahasa Inggris FKIP UNRI angkatan 2024.'],
            ],
            'FP' => [
                ['Prof. Dr. Ir. Zulkarnain, M.P.', 'zulkarnain.fp@unri.test', 's1-agroteknologi', UserRole::Dosen, null, 'Guru Besar Agroteknologi FP UNRI bidang pengelolaan lahan gambut berkelanjutan.'],
                ['Siti Khadijah', 'siti.fp@unri.test', 's1-agribisnis', UserRole::Mahasiswa, 2023, 'Mahasiswa Agribisnis FP UNRI fokus rantai pasok komoditas unggulan Riau.'],
            ],
            'FPK' => [
                ['Dr. Indra Suhendra, S.Pi., M.Si.', 'indra.fpk@unri.test', 's1-budidaya-perairan', UserRole::Dosen, null, 'Dosen Budidaya Perairan FPK UNRI meneliti akuakultur air tawar berbasis bioflok.'],
                ['Bagus Setiawan', 'bagus.fpk@unri.test', 's1-ilmu-kelautan', UserRole::Mahasiswa, 2022, 'Mahasiswa Ilmu Kelautan FPK UNRI peminat pemetaan ekosistem pesisir.'],
            ],
            'FK' => [
                ['dr. Maya Puspita, M.Kes.', 'maya.fk@unri.test', 's1-kedokteran', UserRole::Dosen, null, 'Dosen Fakultas Kedokteran UNRI bidang kesehatan masyarakat dan epidemiologi.'],
                ['Farhan Hakim', 'farhan.fk@unri.test', 's1-kedokteran', UserRole::Mahasiswa, 2023, 'Mahasiswa Kedokteran FK UNRI aktif dalam penyuluhan kesehatan kampus.'],
            ],
            'FH' => [
                ['Dr. Arman Tanjung, S.H., M.H.', 'arman.fh@unri.test', 's1-ilmu-hukum', UserRole::Dosen, null, 'Dosen Fakultas Hukum UNRI spesialis hukum siber dan perlindungan data pribadi.'],
                ['Tiara Maharani', 'tiara.fh@unri.test', 's1-ilmu-hukum', UserRole::Mahasiswa, 2025, 'Mahasiswa Ilmu Hukum FH UNRI anggota komunitas peradilan semu.'],
            ],
            'FKp' => [
                ['Ns. Fitriani, M.Kep.', 'fitriani.fkp@unri.test', 's1-ilmu-keperawatan', UserRole::Dosen, null, 'Dosen Fakultas Keperawatan UNRI bidang keperawatan komunitas dan gerontik.'],
                ['Lia Oktaviani', 'lia.fkp@unri.test', 's1-ilmu-keperawatan', UserRole::Mahasiswa, 2024, 'Mahasiswa Ilmu Keperawatan FKp UNRI angkatan 2024.'],
            ],
        ];

        $phoneCounter = 10;
        foreach ($civitasByFaculty as $facultyCode => $members) {
            $faculty = Faculty::query()->where('code', $facultyCode)->firstOrFail();

            foreach ($members as [$name, $email, $programSlug, $role, $angkatan, $bio]) {
                $program = StudyProgram::query()->where('slug', $programSlug)->firstOrFail();

                $this->createUserWithProfile([
                    'faculty_id' => $faculty->id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => '0812750000'.str_pad((string) $phoneCounter++, 2, '0', STR_PAD_LEFT),
                    'password' => $password,
                    'role' => $role,
                    'is_verified_member' => true,
                    'points' => $role === UserRole::Dosen ? 260 : 120,
                ], $program, $angkatan, $bio);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function createUserWithProfile(
        array $attributes,
        StudyProgram $program,
        ?int $angkatan,
        string $bio,
    ): User {
        $user = User::query()->updateOrCreate(
            ['email' => $attributes['email']],
            array_merge($attributes, [
                'email_verified_at' => now(),
                'active' => true,
            ])
        );

        Profile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'study_program_id' => $program->id,
                'prodi' => $program->degree.' '.$program->name,
                'angkatan' => $angkatan,
                'bio' => $bio,
            ]
        );

        return $user;
    }
}
