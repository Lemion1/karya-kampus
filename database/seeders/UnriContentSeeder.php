<?php

namespace Database\Seeders;

use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UnriContentSeeder extends Seeder
{
    /**
     * Seed 20 UNRI cross-disciplinary topics, 25 rich Markdown publications with
     * generated SVG covers and PDF attachments, 12 UNRI campus events, comments, and logs.
     */
    public function run(): void
    {
        $topics = $this->seedTopics();
        $usersByEmail = User::query()->get()->keyBy('email');

        $publications = $this->seedPublications($usersByEmail, $topics);
        $events = $this->seedEvents($usersByEmail);
        $this->seedComments($publications, $events, $usersByEmail);
        $this->seedActivityLogs($usersByEmail);
    }

    /**
     * @return \Illuminate\Support\Collection<string, Topic>
     */
    protected function seedTopics()
    {
        $names = [
            'Laravel 13',
            'Basis Data',
            'Data Mining',
            'Tata Kelola TI',
            'UI/UX Design',
            'Jaringan Komputer',
            'Kecerdasan Buatan',
            'Teknik Sipil',
            'Energi Terbarukan',
            'Akuntansi & Keuangan',
            'Ekonomi Digital',
            'Kebijakan Publik',
            'Komunikasi Massa',
            'Hukum Lingkungan',
            'Pendidikan Digital',
            'Agroteknologi Gambut',
            'Kelautan & Perikanan',
            'Kesehatan Masyarakat',
            'Keperawatan Klinis',
            'Metodologi Penelitian',
            'Keamanan Siber',
        ];

        return collect($names)->mapWithKeys(function (string $name): array {
            $slug = Str::slug($name);
            $topic = Topic::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);

            return [$name => $topic];
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<string, User>  $usersByEmail
     * @param  \Illuminate\Support\Collection<string, Topic>  $topics
     * @return \Illuminate\Support\Collection<int, Publication>
     */
    protected function seedPublications($usersByEmail, $topics)
    {
        /** @var array<int, array<string, mixed>> $part1 */
        $part1 = require __DIR__.'/data/unri_publications_part1.php';
        /** @var array<int, array<string, mixed>> $part2 */
        $part2 = require __DIR__.'/data/unri_publications_part2.php';

        $items = array_merge($part1, $part2);

        $publications = collect();
        foreach ($items as $item) {
            $author = $usersByEmail->get($item['email']) ?? $usersByEmail->first();
            $author->loadMissing('faculty');

            $title = (string) $item['title'];
            $body = (string) $item['body'];
            /** @var PublicationCategory $category */
            $category = $item['category'];
            $slug = Str::slug($title);
            $facultyCode = $author->faculty?->code ?? 'UNRI';
            $facultyName = $author->faculty?->name ?? 'Universitas Riau';

            $coverPath = "covers/{$slug}.svg";
            $svg = $this->buildEditorialCoverSvg($title, $category->label(), $facultyCode, $category);
            Storage::disk('public')->put($coverPath, $svg);

            $documentPath = "documents/{$slug}.pdf";
            $summary = Str::limit(trim(strip_tags(Str::markdown($body))), 180);
            $pdfBytes = $this->buildMinimalPdf($title, $author->name, $facultyName, $summary);
            Storage::disk('local')->put($documentPath, $pdfBytes);

            $publication = Publication::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $author->id,
                    'title' => $title,
                    'body' => $body,
                    'category' => $category,
                    'status' => PublicationStatus::Published,
                    'cover_path' => $coverPath,
                    'document_path' => $documentPath,
                    'views_count' => $item['views'],
                    'published_at' => now()->subDays((int) $item['days_ago']),
                ]
            );

            $topicIds = collect($item['topics'])
                ->map(fn (string $name) => $topics->get($name)?->id)
                ->filter()
                ->values()
                ->all();

            $publication->topics()->sync($topicIds);
            $publications->push($publication);
        }

        return $publications;
    }

    /**
     * @param  \Illuminate\Support\Collection<string, User>  $usersByEmail
     * @return \Illuminate\Support\Collection<int, StudyEvent>
     */
    protected function seedEvents($usersByEmail)
    {
        $eventsData = [
            [
                'email' => 'dosen@karyakampus.test',
                'title' => 'Seminar Nasional Teknologi Informasi & Sains Data FMIPA UNRI 2026',
                'location' => 'Auditorium Gedung Rektorat Kampus Bina Widya UNRI',
                'days_ahead' => 5,
                'description' => "Seminar nasional tahunan yang diselenggarakan oleh FMIPA Universitas Riau membahas pemanfaatan kecerdasan buatan, big data, dan tata kelola sistem informasi untuk transformasi digital di Sumatera.\n\nTerbuka bagi mahasiswa, dosen, dan praktisi industri. Tersedia e-sertifikat dan sesi call for papers.",
            ],
            [
                'email' => 'dosen@karyakampus.test',
                'title' => 'Workshop Intensif Laravel 13, Blade Flowbite & Sanctum REST API',
                'location' => 'Lab Komputer Sistem Informasi FMIPA UNRI',
                'days_ahead' => 8,
                'description' => "Pelatihan praktik langsung membangun aplikasi web modern dengan Laravel 13, Tailwind CSS v4, dan otentikasi API menggunakan Sanctum.\n\nPeserta wajib membawa laptop dengan PHP 8.3+ dan Composer terpasang.",
            ],
            [
                'email' => 'rahmat.ft@unri.test',
                'title' => 'Hackathon Inovasi Digital Riau 2026 — Smart Campus & Sustainability',
                'location' => 'Aula Fakultas Teknik UNRI, Kampus Bina Widya',
                'days_ahead' => 12,
                'description' => 'Kompetisi pengembangan prototipe aplikasi selama 24 jam bagi tim mahasiswa lintas fakultas di Universitas Riau dengan tema solusi digital kampus dan lingkungan berkelanjutan.',
            ],
            [
                'email' => 'dewi.feb@unri.test',
                'title' => 'Kuliah Umum Ekonomi Digital & Manajemen Keuangan UMKM Pekanbaru',
                'location' => 'Gedung Serbaguna FEB Kampus Bina Widya UNRI',
                'days_ahead' => 14,
                'description' => 'Kuliah umum menghadirkan praktisi perbankan syariah dan pelaku UMKM sukses Pekanbaru untuk membedah strategi pendanaan serta adopsi pembayaran digital.',
            ],
            [
                'email' => 'ratna.fmipa@unri.test',
                'title' => 'Pelatihan Penulisan Artikel Jurnal Terakreditasi SINTA & Manajemen Sitasi',
                'location' => 'Perpustakaan Pusat Universitas Riau Lt. 2',
                'days_ahead' => 17,
                'description' => 'Klinik penulisan ilmiah untuk mahasiswa tingkat akhir dan dosen muda UNRI, mencakup teknik pencarian literatur, sitasi Mendeley/Zotero, dan penyusunan manuskrip.',
            ],
            [
                'email' => 'syafrizal.fisip@unri.test',
                'title' => 'Simposium Kebijakan Publik: Tata Kelola Gambut & Ketahanan Ekologi Riau',
                'location' => 'Aula FISIP Universitas Riau, Kampus Bina Widya',
                'days_ahead' => 20,
                'description' => 'Diskusi panel akademik membahas evaluasi program restorasi gambut dan kolaborasi multi-pihak dalam pencegahan kebakaran lahan di Provinsi Riau.',
            ],
            [
                'email' => 'nurhayati.fkip@unri.test',
                'title' => 'Lomba Karya Tulis Ilmiah Mahasiswa (LKTIM) & Media Pembelajaran UNRI',
                'location' => 'Auditorium FKIP Universitas Riau, Kampus Bina Widya',
                'days_ahead' => 23,
                'description' => 'Ajang kompetisi ilmiah mahasiswa se-Universitas Riau untuk mempresentasikan inovasi riset dan media pembelajaran berbasis teknologi.',
            ],
            [
                'email' => 'zulkarnain.fp@unri.test',
                'title' => 'Field Day & Expo Agroteknologi Lahan Basah Fakultas Pertanian UNRI',
                'location' => 'Kebun Percobaan Fakultas Pertanian Kampus Bina Widya',
                'days_ahead' => 26,
                'description' => 'Pameran hasil riset pertanian lahan gambut, demonstrasi pembuatan pupuk organik, serta temu wicara antara mahasiswa FP UNRI dan kelompok tani Riau.',
            ],
            [
                'email' => 'indra.fpk@unri.test',
                'title' => 'Workshop Akuakultur Modern: Sistem Bioflok & Pemantauan Kualitas Air IoT',
                'location' => 'Laboratorium Terpadu FPK Universitas Riau',
                'days_ahead' => 29,
                'description' => 'Pelatihan gabungan budidaya perairan dan sensor IoT untuk pemantauan pH, suhu, dan oksigen terlarut kolam budidaya secara real-time.',
            ],
            [
                'email' => 'maya.fk@unri.test',
                'title' => 'Seminar Kesehatan Kampus & Aksi Donor Darah Civitas UNRI',
                'location' => 'Kampus Kedokteran UNRI, Jl. Diponegoro Pekanbaru',
                'days_ahead' => 32,
                'description' => 'Kegiatan edukasi pencegahan penyakit tropis di lingkungan kampus disertai bakti sosial donor darah bekerja sama dengan PMI Kota Pekanbaru.',
            ],
            [
                'email' => 'arman.fh@unri.test',
                'title' => 'Diskusi Publik UU Perlindungan Data Pribadi & Keamanan Siber Kampus',
                'location' => 'Kampus Pattimura Gobah, Fakultas Hukum UNRI',
                'days_ahead' => 35,
                'description' => 'Bedah regulasi UU No. 27 Tahun 2022 dari perspektif hukum siber dan implikasinya bagi pengelola sistem informasi perguruan tinggi.',
            ],
            [
                'email' => 'fitriani.fkp@unri.test',
                'title' => 'Pelatihan Bantuan Hidup Dasar (BHD) untuk Relawan Mahasiswa UNRI',
                'location' => 'Gedung Laboratorium Keperawatan FKp UNRI',
                'days_ahead' => 38,
                'description' => 'Pelatihan praktik langsung penanganan kegawatdaruratan awal bagi mahasiswa lintas fakultas sebelum pelaksanaan KKN Universitas Riau.',
            ],
        ];

        $events = collect();
        foreach ($eventsData as $data) {
            $organizer = $usersByEmail->get($data['email']) ?? $usersByEmail->first();
            $slug = Str::slug($data['title']);

            $event = StudyEvent::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $organizer->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'location' => $data['location'],
                    'event_date' => now()->addDays($data['days_ahead'])->setTime(9, 0),
                    'registration_url' => 'https://unri.ac.id/agenda/'.$slug,
                ]
            );

            $events->push($event);
        }

        return $events;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Publication>  $publications
     * @param  \Illuminate\Support\Collection<int, StudyEvent>  $events
     * @param  \Illuminate\Support\Collection<string, User>  $usersByEmail
     */
    protected function seedComments($publications, $events, $usersByEmail): void
    {
        $commentPool = [
            'Terima kasih atas rangkumannya, sangat membantu persiapan UTS minggu depan!',
            'Penjelasan pada bagian studi kasusnya sangat jelas dan mudah dipraktikkan.',
            'Izin bertanya, apakah referensi metode ini juga bisa diterapkan untuk skripsi S1?',
            'Modul praktikumnya rapi sekali, contoh kode langsung bisa dijalankan di lokal.',
            'Bagus sekali analisisnya, semoga ada seri lanjutan untuk topik terkait di UNRI.',
            'Sangat bermanfaat bagi mahasiswa lintas prodi yang ingin memahami dasar konsepnya.',
        ];

        $allUsers = $usersByEmail->values();

        foreach ($publications as $index => $publication) {
            if ($publication->comments()->exists()) {
                continue;
            }

            $count = ($index % 2 === 0) ? 3 : 2;
            for ($i = 0; $i < $count; $i++) {
                $commenter = $allUsers->get(($index + $i + 2) % $allUsers->count());
                Comment::query()->create([
                    'user_id' => $commenter->id,
                    'commentable_type' => Publication::class,
                    'commentable_id' => $publication->id,
                    'body' => $commentPool[($index + $i) % count($commentPool)],
                ]);
            }
        }

        $eventComments = [
            'Apakah peserta dari luar FMIPA/fakultas lain juga boleh mendaftar?',
            'Sangat menantikan acara ini, semoga kuota pendaftarannya masih tersedia.',
            'Terima kasih informasinya, sudah saya bagikan ke grup himpunan jurusan.',
        ];

        foreach ($events as $index => $event) {
            if ($event->comments()->exists()) {
                continue;
            }

            for ($i = 0; $i < 2; $i++) {
                $commenter = $allUsers->get(($index + $i + 3) % $allUsers->count());
                Comment::query()->create([
                    'user_id' => $commenter->id,
                    'commentable_type' => StudyEvent::class,
                    'commentable_id' => $event->id,
                    'body' => $eventComments[($index + $i) % count($eventComments)],
                ]);
            }
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<string, User>  $usersByEmail
     */
    protected function seedActivityLogs($usersByEmail): void
    {
        if (ActivityLog::query()->count() >= 30) {
            return;
        }

        $paths = [
            ['GET', '/publications', 200],
            ['GET', '/explore', 200],
            ['GET', '/dashboard', 200],
            ['GET', '/events', 200],
            ['GET', '/categories/modul_praktikum', 200],
            ['GET', '/admin/analytics', 200],
            ['GET', '/api/v2/publications', 200],
        ];

        $allUsers = $usersByEmail->values();

        for ($i = 0; $i < 30; $i++) {
            [$method, $path, $status] = $paths[$i % count($paths)];
            $user = $allUsers->get($i % $allUsers->count());

            ActivityLog::query()->create([
                'user_id' => $user->id,
                'method' => $method,
                'path' => $path,
                'status_code' => $status,
                'duration_ms' => 14 + (($i * 7) % 65),
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subMinutes(30 - $i),
            ]);
        }
    }

    /**
     * Generate a crisp 16:9 editorial SVG cover image for each seeded publication.
     */
    protected function buildEditorialCoverSvg(
        string $title,
        string $categoryLabel,
        string $facultyCode,
        PublicationCategory $category,
    ): string {
        [$bgStart, $bgEnd, $accent] = match ($category) {
            PublicationCategory::CatatanKuliah => ['#064e3b', '#0f172a', '#34d399'],
            PublicationCategory::ModulPraktikum => ['#0f172a', '#1e293b', '#10b981'],
            PublicationCategory::JurnalRingkas => ['#134e4a', '#0f172a', '#f59e0b'],
            PublicationCategory::KaryaMahasiswa => ['#1e293b', '#065f46', '#2dd4bf'],
        };

        $wrapped = explode("\n", wordwrap($title, 38, "\n"));
        $line1 = htmlspecialchars($wrapped[0] ?? $title, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $line2 = htmlspecialchars($wrapped[1] ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $line3 = htmlspecialchars(isset($wrapped[2]) ? Str::limit(implode(' ', array_slice($wrapped, 2)), 38) : '', ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $safeCategory = htmlspecialchars($categoryLabel, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $safeFaculty = htmlspecialchars($facultyCode, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675" fill="none">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1200" y2="675" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="{$bgStart}"/>
      <stop offset="100%" stop-color="{$bgEnd}"/>
    </linearGradient>
    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
      <circle cx="2" cy="2" r="1.5" fill="#ffffff" fill-opacity="0.08"/>
    </pattern>
  </defs>
  <rect width="1200" height="675" fill="url(#bg)"/>
  <rect width="1200" height="675" fill="url(#grid)"/>
  <circle cx="1050" cy="110" r="180" fill="{$accent}" fill-opacity="0.10"/>
  <circle cx="1120" cy="590" r="220" fill="{$accent}" fill-opacity="0.08"/>
  <rect x="72" y="72" width="10" height="531" rx="5" fill="{$accent}"/>
  <rect x="116" y="84" width="130" height="40" rx="8" fill="{$accent}" fill-opacity="0.18"/>
  <text x="181" y="110" text-anchor="middle" fill="{$accent}" font-family="system-ui, -apple-system, sans-serif" font-size="18" font-weight="700">{$safeFaculty}</text>
  <rect x="262" y="84" width="230" height="40" rx="8" fill="#ffffff" fill-opacity="0.10"/>
  <text x="377" y="110" text-anchor="middle" fill="#e2e8f0" font-family="system-ui, -apple-system, sans-serif" font-size="17" font-weight="600">{$safeCategory}</text>
  <text x="116" y="250" fill="#ffffff" font-family="system-ui, -apple-system, sans-serif" font-size="44" font-weight="800">{$line1}</text>
  <text x="116" y="312" fill="#ffffff" font-family="system-ui, -apple-system, sans-serif" font-size="44" font-weight="800">{$line2}</text>
  <text x="116" y="374" fill="#cbd5e1" font-family="system-ui, -apple-system, sans-serif" font-size="38" font-weight="700">{$line3}</text>
  <text x="116" y="575" fill="#94a3b8" font-family="system-ui, -apple-system, sans-serif" font-size="22" font-weight="600">KaryaKampus • Universitas Riau (UNRI)</text>
</svg>
SVG;
    }

    /**
     * Build a valid lightweight PDF 1.4 document in pure PHP without external libraries.
     */
    protected function buildMinimalPdf(string $title, string $author, string $faculty, string $summary): string
    {
        $escape = static fn (string $text): string => str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            (string) preg_replace('/[^\x20-\x7E]/', ' ', $text)
        );

        $lines = [
            'BT',
            '/F1 14 Tf',
            '50 760 Td',
            '('.$escape('KaryaKampus - Universitas Riau (UNRI)').') Tj',
            '/F1 12 Tf',
            '0 -28 Td',
            '('.$escape(Str::limit($title, 78)).') Tj',
            '/F1 10 Tf',
            '0 -22 Td',
            '('.$escape('Penulis: '.$author.' | '.$faculty).') Tj',
            '0 -24 Td',
            '('.$escape(Str::limit($summary, 88)).') Tj',
            'ET',
        ];

        $stream = implode("\n", $lines);
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
