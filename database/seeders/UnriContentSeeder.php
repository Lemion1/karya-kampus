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
     * Seed 20 UNRI cross-disciplinary topics, 25 rich Markdown publications,
     * 12 realistic UNRI campus events, discussion comments, and 30 activity logs.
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
        $items = [
            // FMIPA (4)
            [
                'email' => 'dosen@karyakampus.test',
                'title' => 'Modul Praktikum Laravel 13: Routing Modern, Eloquent ORM & REST API',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 412,
                'days_ago' => 2,
                'topics' => ['Laravel 13', 'Basis Data'],
                'body' => <<<'MD'
## Tujuan Praktikum

Modul ini disusun untuk mahasiswa Program Studi S1 Sistem Informasi FMIPA Universitas Riau pada mata kuliah Pemrograman Web Lanjut. Setelah menyelesaikan praktikum ini, mahasiswa diharapkan mampu membangun aplikasi web terstruktur menggunakan arsitektur Laravel 13 tanpa `Http\Kernel`, mengelola relasi Eloquent ORM, serta menyediakan RESTful API yang aman dengan Sanctum.

> **Ringkasan Inti:** Laravel 13 menyederhanakan konfigurasi middleware, routing, dan exception handling langsung di `bootstrap/app.php` sehingga struktur proyek lebih ringkas dan mudah diaudit.

### 1. Konfigurasi Routing & Controller Middleware

Berbeda dari versi lama, proteksi route di level controller kini dapat dideklarasikan melalui interface `HasMiddleware` atau PHP Attribute `#[Middleware('auth')]`. Hindari penggunaan *route closure* pada route produksi agar perintah `php artisan route:cache` dapat berjalan optimal.

```php
#[Middleware('auth')]
class StudyEventController extends Controller
{
    public function index(): View
    {
        return view('events.index', [
            'events' => StudyEvent::query()->orderBy('event_date')->paginate(10),
        ]);
    }
}
```

### 2. Perbandingan Pola Query Data

| Pendekatan | Kelebihan Utama | Kapan Digunakan |
|---|---|---|
| Eloquent ORM + Eager Loading | Mencegah N+1 query dengan `with()` | CRUD standar & API Resource |
| Query Builder (`DB::table`) | Ringan untuk agregasi `join` & `having` | Laporan analitik fakultas |
| `cursor()` / `lazyById()` | Hemat memori pada dataset besar | Ekspor streaming JSON/CSV |

### 3. Latihan Mandiri

1. Buat endpoint `/api/v1/publications` yang mengembalikan daftar karya dengan `Cache::remember`.
2. Terapkan `PublicationPolicy` agar hanya pemilik karya atau admin yang dapat mengubah data.
3. Uji seluruh skenario menggunakan `php artisan test` dengan `RefreshDatabase`.
MD,
            ],
            [
                'email' => 'mahasiswa@karyakampus.test',
                'title' => 'Catatan Kuliah Data Mining: Klasterisasi K-Means & Evaluasi Silhouette Score',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 328,
                'days_ago' => 4,
                'topics' => ['Data Mining', 'Kecerdasan Buatan', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Pengantar Klasterisasi K-Means

Algoritma **K-Means** merupakan metode *unsupervised learning* yang mengelompokkan dataset ke dalam $k$ klaster berdasarkan kedekatan jarak Euclidean terhadap titik pusat (*centroid*). Di lingkungan FMIPA UNRI, metode ini sering diterapkan untuk segmentasi data akademik maupun pemetaan indikator lingkungan di Provinsi Riau.

> **Catatan Penting:** Selalu lakukan *feature scaling* (StandardScaler atau MinMaxScaler) sebelum menjalankan K-Means karena skala atribut yang timpang akan mendistorsi perhitungan jarak Euclidean.

### Tahapan Algoritma

- **Inisialisasi:** Tentukan jumlah klaster $k$ dan pilih $k$ centroid awal (disarankan menggunakan metode `k-means++`).
- **Assignment:** Hitung jarak setiap titik data ke seluruh centroid, lalu masukkan data ke klaster terdekat.
- **Update Centroid:** Hitung ulang posisi centroid sebagai rata-rata seluruh anggota klaster.
- **Konvergensi:** Ulangi langkah 2 dan 3 hingga posisi centroid tidak berubah atau mencapai batas iterasi maksimum.

### Contoh Implementasi Python

```python
from sklearn.cluster import KMeans
from sklearn.metrics import silhouette_score

model = KMeans(n_clusters=3, init="k-means++", random_state=42)
labels = model.fit_predict(X_scaled)
score = silhouette_score(X_scaled, labels)
print(f"Silhouette Score: {score:.4f}")
```

### Interpretasi Silhouette Score

Nilai Silhouette berada pada rentang `-1` hingga `+1`. Nilai mendekati `+1` menandakan klaster terpisah dengan sangat baik, nilai sekitar `0` menunjukkan adanya tumpang tindih antar-klaster, sedangkan nilai negatif mengindikasikan kemungkinan data salah ditempatkan.
MD,
            ],
            [
                'email' => 'dosen@karyakampus.test',
                'title' => 'Panduan Normalisasi Basis Data (1NF–BCNF) untuk Sistem Informasi Kampus',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 295,
                'days_ago' => 7,
                'topics' => ['Basis Data', 'Tata Kelola TI'],
                'body' => <<<'MD'
## Mengapa Normalisasi Dibutuhkan?

Perancangan skema basis data relasional yang buruk dapat menimbulkan *insertion anomaly*, *update anomaly*, dan *deletion anomaly*. Pada sistem informasi akademik seperti **KaryaKampus UNRI**, pemisahan entitas `faculties`, `study_programs`, `users`, dan `profiles` memastikan integritas referensial tetap terjaga.

> **Prinsip Utama:** Satu fakta akademik sebaiknya hanya disimpan di satu tempat agar pembaruan nama program studi tidak memerlukan perubahan ribuan baris data mahasiswa secara manual.

### Tahapan Bentuk Normal

1. **First Normal Form (1NF):** Setiap kolom hanya menyimpan nilai atomik dan tidak ada grup atribut berulang.
2. **Second Normal Form (2NF):** Memenuhi 1NF dan seluruh atribut non-kunci bergantung penuh pada *primary key* (menghilangkan ketergantungan parsial).
3. **Third Normal Form (3NF):** Memenuhi 2NF dan tidak ada ketergantungan transitif antar-atribut non-kunci.
4. **Boyce-Codd Normal Form (BCNF):** Setiap determinan pada ketergantungan fungsional harus berupa *candidate key*.

### Contoh Query Agregasi Lintas Relasi

```sql
SELECT f.code, f.name, COUNT(p.id) AS total_karya
FROM faculties f
JOIN users u ON u.faculty_id = f.id
JOIN publications p ON p.user_id = u.id
WHERE p.deleted_at IS NULL
GROUP BY f.id, f.code, f.name
ORDER BY total_karya DESC;
```

Dengan menerapkan relasi *foreign key* `study_program_id` pada tabel `profiles`, sistem dapat menyajikan statistik prodi secara akurat tanpa duplikasi data.
MD,
            ],
            [
                'email' => 'ratna.fmipa@unri.test',
                'title' => 'Ringkasan Uji Validitas Pearson & Reliabilitas Cronbach Alpha pada Kuesioner Penelitian',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 240,
                'days_ago' => 10,
                'topics' => ['Metodologi Penelitian', 'Data Mining'],
                'body' => <<<'MD'
## Konsep Dasar Validitas dan Reliabilitas

Dalam penelitian kuantitatif di lingkungan Universitas Riau—baik pada bidang Statistika, Sistem Informasi, maupun Pendidikan—instrumen kuesioner wajib melewati uji validitas dan reliabilitas sebelum disebarkan kepada responden penuh.

> **Ringkasan Kaidah:** Instrumen dikatakan valid apabila mampu mengukur apa yang seharusnya diukur, dan dikatakan reliabel apabila memberikan hasil yang konsisten pada pengukuran berulang.

### 1. Uji Validitas Pearson Product-Moment

Setiap butir pertanyaan dikorelasikan dengan skor total konstruk menggunakan koefisien korelasi Pearson ($r_{hitung}$). Butir dinyatakan **valid** apabila:

- Nilai $r_{hitung} > r_{tabel}$ pada taraf signifikansi $\alpha = 0{,}05$ (uji dua arah), atau
- Nilai *p-value* (Sig. 2-tailed) $< 0{,}05$.

### 2. Uji Reliabilitas Cronbach's Alpha

Setelah seluruh butir tidak valid disingkirkan, konsistensi internal diukur dengan koefisien **Cronbach's Alpha ($\alpha$)**:

| Rentang Nilai $\alpha$ | Kategori Reliabilitas | Rekomendasi |
|---|---|---|
| $\alpha \ge 0{,}80$ | Sangat Baik | Layak digunakan langsung |
| $0{,}70 \le \alpha < 0{,}80$ | Baik / Diterima | Layak untuk riset empiris |
| $0{,}60 \le \alpha < 0{,}70$ | Cukup | Pertimbangkan perbaikan redaksi |
| $\alpha < 0{,}60$ | Rendah | Revisi ulang indikator kuesioner |

### Praktik Terbaik Pengolahan Data

Pastikan jumlah sampel uji coba (*pilot test*) minimal 30 responden agar distribusi korelasi lebih stabil sebelum analisis regresi atau SEM-PLS dilakukan.
MD,
            ],

            // FT (3)
            [
                'email' => 'rahmat.ft@unri.test',
                'title' => 'Arsitektur Microservices & Docker untuk Aplikasi Web Skala Menengah',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 365,
                'days_ago' => 5,
                'topics' => ['Cloud Computing', 'Jaringan Komputer', 'Laravel 13'],
                'body' => <<<'MD'
## Transisi dari Monolith ke Layanan Terkontainerisasi

Mahasiswa Teknik Informatika Fakultas Teknik UNRI sering menghadapi masalah *"works on my machine"* saat berkolaborasi dalam proyek tim. Penggunaan **Docker** dan **Docker Compose** memungkinkan seluruh anggota tim menjalankan versi PHP, Node.js, dan database yang identik.

> **Saran Arsitektur:** Mulailah dengan *Modular Monolith* yang rapi terlebih dahulu sebelum memecah sistem menjadi microservices, agar kompleksitas jaringan dan *distributed tracing* tidak membebani tim kecil.

### Komponen Layanan Standar

- **App Container:** PHP-FPM dengan ekstensi `pdo`, `mbstring`, dan `opcache` aktif.
- **Web Server:** Nginx sebagai *reverse proxy* yang melayani aset statis dan meneruskan request PHP.
- **Queue Worker:** Kontainer terpisah menjalankan `php artisan queue:work` untuk memproses notifikasi dan job latar belakang.
- **Database & Cache:** PostgreSQL/MySQL serta Redis untuk session dan cache API.

### Contoh Ringkas Konfigurasi Healthcheck

```yaml
services:
  app:
    build: .
    environment:
      APP_ENV: production
      QUEUE_CONNECTION: database
    healthcheck:
      test: ["CMD", "curl", "-f", "http://localhost:8000/up"]
      interval: 30s
      timeout: 5s
      retries: 3
```

Pemanfaatan endpoint `/up` bawaan Laravel 13 memudahkan orkestrator kontainer memantau kesiapan layanan secara otomatis.
MD,
            ],
            [
                'email' => 'dimas.ft@unri.test',
                'title' => 'Analisis Struktur Pondasi Beton Bertulang pada Kondisi Tanah Gambut Riau',
                'category' => PublicationCategory::KaryaMahasiswa,
                'views' => 198,
                'days_ago' => 12,
                'topics' => ['Teknik Sipil', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Tantangan Geoteknik Lahan Gambut di Provinsi Riau

Sebagian wilayah pesisir dan dataran rendah di Riau didominasi oleh lapisan tanah gambut yang memiliki kadar air tinggi, daya dukung rendah, serta kompresibilitas besar. Kondisi ini menuntut perencanaan pondasi yang cermat agar bangunan tidak mengalami penurunan (*settlement*) diferensial yang membahayakan struktur atas.

> **Kesimpulan Lapangan:** Penggunaan pondasi dangkal konvensional tanpa perbaikan tanah pada gambut tebal berisiko memicu retak struktural dalam jangka menengah.

### Karakteristik Teknis Tanah Gambut

- **Kadar Air Alami:** Dapat mencapai 200% hingga lebih dari 600%.
- **Angka Pori Tinggi:** Menyebabkan konsolidasi jangka panjang (*secondary compression*) berlangsung lebih lama.
- **Keasaman Air Tanah:** pH rendah berpotensi mempercepat korosi pada tulangan baja apabila selimut beton tidak memenuhi standar ketebalan.

### Strategi Desain yang Direkomendasikan

1. Gunakan **tiang pancang mini-pile** atau pondasi rakit (*raft foundation*) yang menjangkau lapisan tanah keras di bawah elevasi gambut.
2. Terapkan **semen tahan sulfat/asam** serta tambah ketebalan selimut beton minimal 50 mm untuk elemen struktur yang kontak langsung dengan air tanah.
3. Lakukan pemantauan penurunan berkala menggunakan instrumen *settlement plate* selama masa konstruksi.
MD,
            ],
            [
                'email' => 'rahmat.ft@unri.test',
                'title' => 'Optimasi Pengolahan Limbah Cair Industri Kelapa Sawit (POME) Menjadi Biogas',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 274,
                'days_ago' => 15,
                'topics' => ['Energi Terbarukan', 'Hukum Lingkungan'],
                'body' => <<<'MD'
## Potensi Energi Terbarukan dari Limbah POME di Riau

Sebagai salah satu provinsi penghasil kelapa sawit terbesar di Indonesia, Riau menghasilkan volume *Palm Oil Mill Effluent* (POME) yang sangat tinggi setiap tahunnya. Apabila dibuang langsung ke badan air tanpa pengolahan, tingginya nilai COD dan BOD akan mencemari ekosistem sungai.

> **Nilai Tambah:** Melalui teknologi *Anaerobic Digester* sistem tertutup, POME dapat dikonversi menjadi gas metana ($\text{CH}_4$) untuk pembangkit listrik sekaligus menekan emisi gas rumah kaca.

### Parameter Kunci Reaktor Anaerobik

| Parameter | Rentang Optimal | Dampak Jika Menyimpang |
|---|---|---|
| Suhu Operasi | $35^\circ\text{C} - 38^\circ\text{C}$ (Mesofilik) | Aktivitas bakteri metanogenik menurun |
| pH Umpan | $6{,}8 - 7{,}4$ | Asidifikasi menghambat pembentukan metana |
| Waktu Tinggal (HRT) | $20 - 30$ hari | Degradasi bahan organik tidak tuntas |

### Tahapan Pemanfaatan Biogas

1. **Pre-treatment & Cooling Pond:** Menurunkan suhu POME dari $80^\circ\text{C}$ menuju suhu mesofilik.
2. **Anaerobic Digestion:** Konversi senyawa organik kompleks menjadi biogas (55–65% $\text{CH}_4$).
3. **Scrubbing ($\text{H}_2\text{S}$ Removal):** Menghilangkan gas hidrogen sulfida agar mesin gas engine tidak cepat terkorosi.
MD,
            ],

            // FEB (3)
            [
                'email' => 'dewi.feb@unri.test',
                'title' => 'Analisis Laporan Keuangan UMKM Menggunakan Rasio Likuiditas & Profitabilitas',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 289,
                'days_ago' => 6,
                'topics' => ['Akuntansi & Keuangan', 'Ekonomi Digital'],
                'body' => <<<'MD'
## Pentingnya Evaluasi Kesehatan Keuangan UMKM

Pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) di Pekanbaru sering kali mencampurkan keuangan pribadi dengan kas usaha. Modul praktikum Akuntansi FEB UNRI ini membimbing mahasiswa melakukan audit pencatatan sederhana serta menghitung rasio likuiditas dan profitabilitas.

> **Catatan Praktikum:** Laba bersih yang tinggi di laporan laba rugi belum tentu menjamin kelangsungan usaha apabila arus kas operasional negatif akibat piutang menumpuk.

### Rasio Likuiditas Utama

- **Current Ratio:** $\frac{\text{Aset Lancar}}{\text{Liabilitas Jangka Pendek}}$. Nilai ideal berada di kisaran $1{,}5\times$ hingga $2{,}0\times$.
- **Quick Ratio:** $\frac{\text{Aset Lancar} - \text{Persediaan}}{\text{Liabilitas Jangka Pendek}}$, mengukur kemampuan bayar instan tanpa mengandalkan penjualan stok.

### Rasio Profitabilitas Utama

- **Gross Profit Margin (GPM):** Mengukur efisiensi biaya pokok produksi terhadap penjualan bersih.
- **Net Profit Margin (NPM):** Menunjukkan persentase keuntungan akhir yang benar-benar tersisa setelah pajak dan beban operasional.

Mahasiswa diminta menyusun laporan neraca sederhana menggunakan spreadsheet atau perangkat lunak akuntansi SAK EMKM serta memberikan rekomendasi efisiensi biaya kepada mitra UMKM binaan.
MD,
            ],
            [
                'email' => 'fajar.feb@unri.test',
                'title' => 'Strategi Pemasaran Digital & Omnichannel untuk UMKM Kuliner Pekanbaru',
                'category' => PublicationCategory::KaryaMahasiswa,
                'views' => 215,
                'days_ago' => 11,
                'topics' => ['Ekonomi Digital', 'UI/UX Design', 'Komunikasi Massa'],
                'body' => <<<'MD'
## Transformasi Perilaku Konsumen Pasca-Digitalisasi

Pertumbuhan transaksi QRIS dan layanan pesan-antar di Kota Pekanbaru mengubah cara konsumen menemukan produk kuliner lokal. UMKM tidak lagi cukup mengandalkan lokasi fisik strategis, melainkan perlu membangun kehadiran digital yang konsisten di peta pencarian dan media sosial.

> **Temuan Studi Kasus:** Usaha yang mengombinasikan optimasi Google Business Profile dengan konten video pendek autentik mencatat peningkatan pesanan ulang hingga 35% dalam tiga bulan.

### Pilar Strategi Omnichannel

1. **Visibilitas Lokal:** Pastikan jam buka, katalog menu, dan foto produk beresolusi baik terbarui di Google Maps dan platform pesan-antar.
2. **Konten Edukatif & Behind-the-Scenes:** Konsumen muda lebih percaya pada merek yang transparan menunjukkan proses higienis pembuatan produknya.
3. **Retensi Pelanggan Berbasis WhatsApp Business:** Gunakan label pelanggan untuk mengirim promo terarah tanpa melakukan *spam*.

### Indikator Evaluasi Kampanye

Pantau metrik *Customer Acquisition Cost* (CAC), tingkat konversi pesan menjadi transaksi, dan *repeat order rate* setiap akhir bulan untuk menilai efektivitas anggaran promosi digital.
MD,
            ],
            [
                'email' => 'dewi.feb@unri.test',
                'title' => 'Catatan Kuliah Ekonomi Pembangunan: Hilirisasi Komoditas dan Pertumbuhan Regional',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 164,
                'days_ago' => 18,
                'topics' => ['Akuntansi & Keuangan', 'Kebijakan Publik'],
                'body' => <<<'MD'
## Dari Ekspor Bahan Mentah Menuju Nilai Tambah Regional

Ketergantungan ekonomi daerah pada ekspor komoditas primer mentah membuat pertumbuhan PDRB rentan terhadap fluktuasi harga global. Kebijakan hilirisasi bertujuan menahan nilai tambah ekonomi agar berputar di dalam negeri, khususnya di wilayah sentra produksi seperti Provinsi Riau.

> **Konsep Kunci:** Efek pengganda (*multiplier effect*) industri pengolahan jauh lebih besar dibanding sektor ekstraktif murni karena menyerap tenaga kerja terampil dan mendorong tumbuhnya jasa pendukung.

### Prasyarat Keberhasilan Hilirisasi Daerah

- **Ketersediaan Infrastruktur Logistik:** Pelabuhan ekspor, jalan akses kawasan industri, dan pasokan listrik yang andal.
- **Kemitraan Riset Perguruan Tinggi:** Inovasi produk turunan oleokimia, bioenergi, dan material ramah lingkungan hasil riset kampus.
- **Keterlibatan Koperasi & Petani Lokal:** Memastikan rantai pasok bahan baku memberi margin adil bagi produsen hulu.

Dengan sinergi kebijakan fiskal daerah dan peningkatan kapasitas SDM lokal, hilirisasi dapat menjadi motor pemerataan ekonomi antar-kabupaten.
MD,
            ],

            // FISIP (3)
            [
                'email' => 'syafrizal.fisip@unri.test',
                'title' => 'Kebijakan Restorasi Lahan Gambut & Pencegahan Karhutla di Provinsi Riau',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 310,
                'days_ago' => 8,
                'topics' => ['Kebijakan Publik', 'Hukum Lingkungan', 'Agroteknologi Gambut'],
                'body' => <<<'MD'
## Tata Kelola Kolaboratif (*Collaborative Governance*) dalam Restorasi Gambut

Kebakaran hutan dan lahan (karhutla) di Riau berakar pada pengeringan lahan gambut akibat kanalisasi yang tidak terkendali. Penanganan efektif tidak dapat hanya mengandalkan penegakan hukum represif, melainkan membutuhkan tata kelola kolaboratif antara pemerintah daerah, masyarakat desa peduli api, akademisi UNRI, dan sektor swasta.

> **Pelajaran Kebijakan:** Pendekatan *3R* (Rewetting, Revegetation, dan Revitalization) terbukti lebih berkelanjutan karena menyentuh aspek hidrologi sekaligus mata pencaharian warga desa.

### Tiga Pilar Restorasi Berkelanjutan

1. **Pembasahan Kembali (*Rewetting*):** Pembangunan sekat kanal untuk menjaga tinggi muka air tanah gambut tetap berada di bawah 40 cm.
2. **Penanaman Kembali (*Revegetation*):** Pemilihan spesies endemik rawa gambut yang adaptif terhadap genangan musiman.
3. **Revitalisasi Ekonomi Lokal:** Pengembangan budidaya ikan rawa, madu kelulut, dan paludikultur tanpa pembakaran lahan.

Evaluasi berkala menunjukkan bahwa desa yang dilibatkan aktif dalam skema insentif ekonomi hijau memiliki tingkat kepatuhan pencegahan pembakaran jauh lebih tinggi.
MD,
            ],
            [
                'email' => 'ayu.fisip@unri.test',
                'title' => 'Catatan Kuliah Komunikasi Massa: Literasi Media & Verifikasi Informasi di Era AI',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 227,
                'days_ago' => 14,
                'topics' => ['Komunikasi Massa', 'Pendidikan Digital'],
                'body' => <<<'MD'
## Tantangan Disinformasi Generatif di Ruang Publik

Kemajuan kecerdasan buatan generatif mempermudah produksi teks, gambar, dan audio sintetis yang menyerupai fakta jurnalistik. Mahasiswa Ilmu Komunikasi FISIP UNRI dituntut menguasai teknik verifikasi berlapis sebelum membagikan ulang informasi di kanal media kampus maupun publik.

> **Prinsip SIFT:** *Stop* (berhenti sejenak), *Investigate the source* (telusuri sumber asli), *Find better coverage* (cari liputan pembanding), dan *Trace claims* (lacak klaim hingga rujukan primer).

### Indikator Awal Berita Meragukan

- Judul provokatif yang memicu emosi instan tanpa mencantumkan tanggal dan lokasi kejadian yang jelas.
- Tidak ada atribusi narasumber resmi atau tautan dokumen rujukan yang dapat diverifikasi.
- Penggunaan gambar lama yang dipotong ulang di luar konteks aslinya (*out-of-context media*).

Sebagai civitas akademika, mempraktikkan etika komunikasi digital berarti membiasakan verifikasi silang melalui kanal resmi institusi sebelum berkomentar atau menyebarkan ulang suatu kabar.
MD,
            ],
            [
                'email' => 'syafrizal.fisip@unri.test',
                'title' => 'Implementasi Sistem Pemerintahan Berbasis Elektronik (SPBE) di Pemerintah Daerah',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 182,
                'days_ago' => 20,
                'topics' => ['Tata Kelola TI', 'Kebijakan Publik'],
                'body' => <<<'MD'
## Mengatasi Ego Sektoral dalam Transformasi Digital Publik

Implementasi SPBE tidak sekadar memindahkan formulir kertas ke aplikasi web, melainkan menyederhanakan proses bisnis layanan publik agar interoperabel antar-organisasi perangkat daerah (OPD).

> **Fakta Lapangan:** Banyak pemerintah daerah memiliki ratusan aplikasi terpisah namun belum saling bertukar data karena ketiadaan arsitektur data dan API terstandar.

### Elemen Kunci Keberhasilan SPBE

1. **Integrasi Layanan Berbasis Kebutuhan Warga:** Satu portal layanan terpadu dengan *Single Sign-On* (SSO).
2. **Interoperabilitas Data:** Penerapan standar pertukaran data via REST API yang terdokumentasi dan teraudit.
3. **Keamanan Informasi:** Audit kerentanan berkala dan kepatuhan terhadap prinsip perlindungan data pribadi warga.

Kolaborasi antara analis kebijakan publik dan pengembang sistem informasi sangat krusial agar regulasi sejalan dengan kapabilitas teknis di lapangan.
MD,
            ],

            // FKIP (2)
            [
                'email' => 'nurhayati.fkip@unri.test',
                'title' => 'Media Pembelajaran Matematika Interaktif Berbasis Gamifikasi untuk Siswa SMA',
                'category' => PublicationCategory::KaryaMahasiswa,
                'views' => 256,
                'days_ago' => 9,
                'topics' => ['Pendidikan Digital', 'UI/UX Design', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Meningkatkan Motivasi Belajar Aljabar & Geometri melalui Gamifikasi

Banyak siswa SMA menganggap konsep fungsi kuadrat dan trigonometri terlalu abstrak. Penelitian pengembangan (*Research and Development*) di FKIP UNRI mengintegrasikan elemen gamifikasi—seperti poin penguasaan, level bertahap, dan umpan balik instan—ke dalam media pembelajaran berbasis web.

> **Hasil Uji Coba Terbatas:** Penggunaan media interaktif berbasis visualisasi grafik real-time meningkatkan ketuntasan pemahaman konsep siswa hingga 24% dibanding metode ceramah satu arah.

### Prinsip Desain Media Edukasi

- **Scaffolding Bertahap:** Mulai dari soal konseptual sederhana sebelum masuk ke pemecahan masalah kontekstual.
- **Umpan Balik Diagnostik:** Ketika siswa menjawab keliru, sistem menjelaskan letak kesalahan langkah aljabarnya, bukan sekadar menampilkan tanda silang.
- **Aksesibilitas Mobile:** Antarmuka responsif agar siswa tetap nyaman belajar menggunakan gawai dengan layar kecil.

Calon guru diharapkan mampu memadukan penguasaan pedagogi dengan literasi teknologi digital untuk menciptakan kelas yang partisipatif.
MD,
            ],
            [
                'email' => 'rizky.fkip@unri.test',
                'title' => 'Panduan Academic Writing & Parafrase Bahasa Inggris untuk Publikasi Jurnal Mahasiswa',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 204,
                'days_ago' => 16,
                'topics' => ['Pendidikan Digital', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Menghindari Plagiarisme Melalui Parafrase Akademik yang Tepat

Mahasiswa yang menyusun abstrak skripsi atau artikel jurnal berbahasa Inggris kerap terjebak pada penggantian sinonim kata per kata (*patchwriting*), yang tetap terdeteksi sebagai kemiripan tinggi oleh perangkat lunak pengecek kesamaan teks.

> **Aturan Emas Parafrase:** Baca paragraf sumber hingga paham maknanya, tutup sumber tersebut, tulis ulang gagasan utama dengan struktur kalimat Anda sendiri, lalu cantumkan sitasi yang akurat.

### Teknik Parafrase Efektif

1. **Ubah Struktur Kalimat:** Konversi kalimat aktif menjadi pasif atau gabungkan dua klausa pendek menjadi kalimat kompleks.
2. **Ubah Kelas Kata:** Ubah kata kerja menjadi kata benda (*nominalization*) sesuai gaya bahasa ilmiah (*academic register*).
3. **Gunakan Pelaporan Akademik (*Reporting Verbs*):** Variasikan kata seperti *demonstrates*, *argues*, *highlights*, dan *reveals* alih-alih selalu memakai *says*.

Biasakan juga menjaga koherensi antar-paragraf menggunakan penanda transisi logis seperti *furthermore*, *in contrast*, dan *consequently*.
MD,
            ],

            // FP (2)
            [
                'email' => 'zulkarnain.fp@unri.test',
                'title' => 'Pengelolaan Kesuburan Tanah Gambut untuk Budidaya Tanaman Hortikultura Berkelanjutan',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 189,
                'days_ago' => 13,
                'topics' => ['Agroteknologi Gambut', 'Hukum Lingkungan'],
                'body' => <<<'MD'
## Karakteristik Kimia Tanah Gambut Tropika

Tanah gambut di wilayah Riau memiliki pH sangat masam (3,2–4,5) dan kandungan unsur hara mikro seperti tembaga (Cu), seng (Zn), dan boron (B) yang relatif rendah. Pengelolaan kesuburan tanpa pembakaran menjadi kunci agar produktivitas tanaman hortikultura tetap optimal sekaligus menjaga kelestarian lingkungan.

> **Rekomendasi Praktis:** Aplikasi amelioran seperti abu boiler, dolomit, dan kompos matang mampu meningkatkan pH tanah secara bertahap serta memperbaiki kapasitas tukar kation.

### Langkah Persiapan Lahan Tanpa Bakar

- **Tata Air Mikro:** Jaga kelembapan zona perakaran agar tidak terlalu kering (*irreversible drying*) maupun tergenang terus-menerus.
- **Pemberian Kapur Pertanian:** Dosis disesuaikan dengan hasil uji pH tanah dan target pH komoditas (umumnya pH 5,5–6,0).
- **Pemupukan Berimbang:** Kombinasikan pupuk organik dengan unsur hara mikro terukur untuk mencegah gejala defisiensi pada daun muda.

Penerapan pola tanam tumpang sari juga membantu menjaga penutupan permukaan tanah dan menekan pertumbuhan gulma.
MD,
            ],
            [
                'email' => 'siti.fp@unri.test',
                'title' => 'Analisis Rantai Pasok & Nilai Tambah Produk Turunan Sagu di Kepulauan Meranti',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 176,
                'days_ago' => 21,
                'topics' => ['Agroteknologi Gambut', 'Akuntansi & Keuangan'],
                'body' => <<<'MD'
## Potensi Pangan Lokal Sagu sebagai Komoditas Unggulan Riau

Kabupaten Kepulauan Meranti merupakan salah satu sentra penghasil sagu terbesar di Indonesia. Namun, sebagian besar pengrajin masih menjual pati sagu basah dengan margin keuntungan tipis karena rantai distribusi yang panjang.

> **Temuan Analisis Nilai Tambah:** Pengolahan pati sagu menjadi mie sagu instan dan beras analog meningkatkan nilai tambah bersih hingga lebih dari 45% dibanding penjualan tepung curah.

### Hambatan Utama di Tingkat Pengrajin

1. Keterbatasan teknologi pengeringan higienis saat musim hujan tiba.
2. Standarisasi kemasan dan sertifikasi PIRT/BPOM yang belum merata.
3. Akses pemasaran antar-pulau yang masih bergantung pada tengkulak tunggal.

Penguatan kelembagaan koperasi tani serta integrasi pemasaran digital menjadi solusi strategis agar petani sagu memperoleh bagian nilai tambah yang lebih adil.
MD,
            ],

            // FPK (2)
            [
                'email' => 'indra.fpk@unri.test',
                'title' => 'Modul Praktikum Budidaya Ikan Patin Sistem Bioflok untuk Efisiensi Pakan',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 267,
                'days_ago' => 10,
                'topics' => ['Kelautan & Perikanan', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Prinsip Dasar Teknologi Bioflok pada Ikan Air Tawar

Ikan patin (*Pangasius* sp.) merupakan komoditas perikanan unggulan di Provinsi Riau. Tantangan terbesar dalam budidaya intensif adalah tingginya biaya pakan komersial (60–70% biaya produksi) serta penumpukan limbah amonia di kolam.

> **Keunggulan Sistem Bioflok:** Bakteri heterotrof mengubah limbah amonia beracun menjadi gumpalan mikroba berprotein tinggi (*flok*) yang dapat dimakan kembali oleh ikan, sehingga menekan *Feed Conversion Ratio* (FCR).

### Parameter Kualitas Air yang Wajib Dipantau

- **Oksigen Terlarut (DO):** Minimal 4 mg/L dengan aerasi kontinu 24 jam.
- **Rasio C/N (Karbon/Nitrogen):** Pertahankan pada rasio 12:1 hingga 15:1 dengan penambahan sumber karbon (molase).
- **Volume Flok (Imhoff Cone):** Jaga pada kisaran 10–25 mL/L agar air tidak terlalu pekat.

Mahasiswa FPK UNRI mempraktikkan pengukuran harian menggunakan DO meter dan pH meter serta menghitung laju pertumbuhan spesifik ikan selama 4 minggu pengamatan.
MD,
            ],
            [
                'email' => 'bagus.fpk@unri.test',
                'title' => 'Pemetaan Sebaran Ekosistem Mangrove Pesisir Riau Menggunakan Citra Satelit',
                'category' => PublicationCategory::KaryaMahasiswa,
                'views' => 191,
                'days_ago' => 23,
                'topics' => ['Kelautan & Perikanan', 'Data Mining'],
                'body' => <<<'MD'
## Peran Strategis Hutan Mangrove di Pesisir Timur Sumatera

Ekosistem mangrove di pesisir Dumai, Bengkalis, dan Indragiri Hilir berfungsi sebagai benteng alami terhadap abrasi gelombang serta tempat pemijahan berbagai biota laut bernilai ekonomis. Pemantauan tutupan mangrove secara konvensional di lapangan membutuhkan biaya besar dan akses medan yang sulit.

> **Pendekatan Penginderaan Jauh:** Pemanfaatan citra satelit Sentinel-2 dengan indeks vegetasi NDVI dan MNDWI memungkinkan pemetaan perubahan luas mangrove secara cepat dan akurat.

### Alur Pengolahan Data Spasial

1. **Akuisisi & Koreksi Atmosfer:** Unduh citra bebas awan pada periode surut terendah.
2. **Perhitungan Indeks Spektral:** Kombinasikan band *Near-Infrared* (NIR) dan *Red* untuk memisahkan kanopi vegetasi rapat dari perairan dangkal.
3. **Validasi Lapangan (*Ground Check*):** Uji akurasi klasifikasi menggunakan titik koordinat GPS di lokasi sampel.

Hasil peta tematik ini dapat menjadi rujukan pemerintah daerah dalam menentukan zona prioritas rehabilitasi pesisir.
MD,
            ],

            // FK (2)
            [
                'email' => 'maya.fk@unri.test',
                'title' => 'Edukasi Pencegahan Demam Berdarah Dengue (DBD) Melalui Gerakan 3M Plus di Kampus',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 234,
                'days_ago' => 12,
                'topics' => ['Kesehatan Masyarakat', 'Metodologi Penelitian'],
                'body' => <<<'MD'
## Epidemiologi Musiman Demam Berdarah di Wilayah Tropis

Curah hujan tinggi yang berselang dengan hari terik di Kota Pekanbaru menciptakan genangan air bersih yang ideal bagi perkembangbiakan nyamuk *Aedes aegypti*. Lingkungan kampus, asrama mahasiswa, dan rumah kos perlu menerapkan surveilans jentik secara rutin.

> **Pesan Kesehatan Masyarakat:** Pemberantasan Sarang Nyamuk (PSN) melalui 3M Plus jauh lebih efektif memutus rantai penularan dibanding hanya mengandalkan pengasapan (*fogging*) yang hanya membunuh nyamuk dewasa.

### Implementasi 3M Plus di Lingkungan Mahasiswa

- **Menguras:** Bersihkan bak mandi dan penampungan air dispenser minimal seminggu sekali dengan menyikat dinding wadah untuk melepas telur nyamuk.
- **Menutup:** Tutup rapat seluruh tempat penampungan air bersih.
- **Mendaur Ulang:** Kelola barang bekas (botol, kaleng, ban) yang berpotensi menampung air hujan.
- **Plus:** Gunakan kelambu, lotion anti-nyamuk, atau pelihara ikan pemakan jentik pada kolam hias fakultas.

Pengenalan dini gejala demam tinggi mendadak dan tanda bahaya (*warning signs*) sangat penting agar pasien segera mendapat evaluasi medis.
MD,
            ],
            [
                'email' => 'farhan.fk@unri.test',
                'title' => 'Ringkasan Jurnal: Pendekatan One Health dalam Pengendalian Penyakit Zoonosis',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 158,
                'days_ago' => 27,
                'topics' => ['Kesehatan Masyarakat', 'Kebijakan Publik'],
                'body' => <<<'MD'
## Kolaborasi Lintas Profesi dalam Konsep One Health

Lebih dari 60% penyakit menular baru pada manusia bersifat zoonotik (ditularkan dari hewan ke manusia). Pendekatan **One Health** menekankan bahwa kesehatan manusia, kesehatan hewan, dan kelestarian ekosistem saling terhubung erat dan tidak dapat ditangani secara terpisah.

> **Intisari Jurnal:** Koordinasi antara dokter umum, dokter hewan, ahli kesehatan masyarakat, dan pengelola satwa liar mampu mendeteksi wabah lebih dini sebelum meluas ke populasi manusia.

### Pilar Implementasi One Health

1. **Surveilans Terpadu:** Berbagi data kasus antara laboratorium kesehatan hewan dan dinas kesehatan manusia.
2. **Pengendalian Resistensi Antimikroba (AMR):** Pengawasan ketat penggunaan antibiotik di peternakan maupun fasilitas kesehatan.
3. **Edukasi Keamanan Pangan:** Memastikan rantai pengolahan produk asal hewan memenuhi standar higiene sanitasi.

Mahasiswa Kedokteran dan Kedokteran Hewan UNRI memiliki peluang riset kolaboratif yang luas pada topik ini, terutama di wilayah perbatasan hutan dan pemukiman.
MD,
            ],

            // FH (2)
            [
                'email' => 'arman.fh@unri.test',
                'title' => 'Aspek Hukum Perlindungan Data Pribadi (UU PDP) pada Sistem Informasi Akademik',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 298,
                'days_ago' => 3,
                'topics' => ['Hukum Lingkungan', 'Tata Kelola TI', 'Keamanan Siber'],
                'body' => <<<'MD'
## Implikasi UU No. 27 Tahun 2022 bagi Pengelola Platform Digital Kampus

Setiap portal akademik menyimpan data pribadi civitas seperti nama lengkap, alamat email, nomor telepon, hingga riwayat aktivitas. Undang-Undang Perlindungan Data Pribadi (UU PDP) mewajibkan pengendali data menerapkan prinsip legalitas, transparansi, minimalisasi data, serta keamanan pemrosesan.

> **Kewajiban Pengendali Data:** Data pribadi yang dikumpulkan untuk tujuan akademik tidak boleh disebarluaskan tanpa dasar pemrosesan yang sah dan persetujuan eksplisit dari subjek data.

### Penerapan Praktis di Aplikasi Web

- **Minimalisasi & Enkripsi:** Hanya kumpulkan atribut yang benar-benar dibutuhkan dan lindungi file privat melalui mekanisme *Signed URL* atau kontrol akses berbasis peran (*RBAC*).
- **Hak Subjek Data:** Sediakan fitur bagi pengguna untuk melihat dan memperbarui profil pribadinya secara mandiri.
- **Pencatatan Log & Retensi:** Batasi masa simpan log aktivitas (misalnya *pruning* otomatis setiap 30 hari) agar jejak akses tidak menumpuk tanpa batas.

Pemahaman lintas disiplin antara mahasiswa Hukum dan Informatika sangat dibutuhkan untuk membangun sistem digital yang patuh regulasi.
MD,
            ],
            [
                'email' => 'tiara.fh@unri.test',
                'title' => 'Analisis Penegakan Hukum Administrasi terhadap Pencemaran Lingkungan Daerah Aliran Sungai',
                'category' => PublicationCategory::JurnalRingkas,
                'views' => 149,
                'days_ago' => 30,
                'topics' => ['Hukum Lingkungan', 'Kebijakan Publik'],
                'body' => <<<'MD'
## Efektivitas Sanksi Administratif Sebelum Jalur Pidana

Dalam hukum lingkungan Indonesia, instrumen sanksi administratif—seperti teguran tertulis, paksaan pemerintah (*bestuursdwang*), pembekuan izin, hingga pencabutan izin lingkungan—dirancang sebagai garda terdepan untuk menghentikan pencemaran secara cepat sebelum menempuh proses pidana yang panjang.

> **Pokok Analisis:** Pemulihan fungsi ekologis sungai jauh lebih mendesak bagi masyarakat terdampak daripada sekadar menjatuhkan denda administratif yang tidak diikuti kewajiban remediasi.

### Prinsip Dasar Penegakan Hukum Lingkungan

1. **Prinsip Pencemar Membayar (*Polluter Pays Principle*):** Pihak pelaku usaha wajib menanggung biaya pemulihan lingkungan yang tercemar.
2. **Transparansi Amdal & Pengawasan:** Masyarakat berhak mengetahui hasil pemantauan baku mutu air limbah secara berkala.
3. **Asas Kehati-hatian (*Precautionary Principle*):** Ketidakpastian ilmiah tidak boleh dijadikan alasan menunda tindakan pencegahan kerusakan serius.

Studi kasus di beberapa daerah aliran sungai menunjukkan perlunya penguatan kapasitas pejabat pengawas lingkungan hidup daerah.
MD,
            ],

            // FKp (2)
            [
                'email' => 'fitriani.fkp@unri.test',
                'title' => 'Asuhan Keperawatan Komunitas untuk Pencegahan Hipertensi pada Lansia di Posyandu',
                'category' => PublicationCategory::ModulPraktikum,
                'views' => 218,
                'days_ago' => 14,
                'topics' => ['Keperawatan Klinis', 'Kesehatan Masyarakat'],
                'body' => <<<'MD'
## Pendekatan Keperawatan Berbasis Komunitas

Hipertensi sering dijuluki *silent killer* karena kerap tidak menimbulkan keluhan awal pada lanjut usia namun berisiko memicu stroke dan gagal jantung. Mahasiswa Fakultas Keperawatan UNRI melaksanakan praktik keperawatan komunitas di posyandu lansia binaan melalui deteksi dini dan edukasi gaya hidup.

> **Target Intervensi:** Meningkatkan kepatuhan minum obat antihipertensi serta menurunkan asupan natrium harian melalui pendampingan keluarga.

### Langkah Pengkajian & Intervensi

- **Pengukuran Tekanan Darah Terstandar:** Pastikan lansia beristirahat minimal 5 menit sebelum pengukuran dengan posisi lengan sejajar jantung.
- **Edukasi Diet DASH:** Anjurkan konsumsi sayur, buah kaya kalium, serta batasi garam dapur di bawah 1 sendok teh per hari.
- **Senam Lansia Terjadwal:** Latihan fisik intensitas ringan selama 30 menit tiga kali seminggu membantu menjaga elastisitas pembuluh darah.

Evaluasi dilakukan dengan membandingkan rata-rata tekanan darah sistolik dan diastolik peserta setelah 4 minggu pendampingan rutin.
MD,
            ],
            [
                'email' => 'lia.fkp@unri.test',
                'title' => 'Catatan Kuliah Keperawatan Klinis: Komunikasi Terapeutik pada Pasien Rawat Inap',
                'category' => PublicationCategory::CatatanKuliah,
                'views' => 172,
                'days_ago' => 25,
                'topics' => ['Keperawatan Klinis', 'Komunikasi Massa'],
                'body' => <<<'MD'
## Komunikasi Terapeutik sebagai Inti Asuhan Keperawatan

Komunikasi terapeutik berbeda dari percakapan sosial biasa karena memiliki tujuan klinis yang jelas: membangun rasa percaya, menurunkan kecemasan pasien, serta menggali informasi keluhan secara akurat.

> **Sikap Inti Perawat (SOLER):** *Sit squarely* (hadapi pasien), *Open posture* (postur terbuka), *Lean toward* (condongkan badan sedikit), *Eye contact* (kontak mata wajar), dan *Relax* (tetap tenang).

### Empat Fase Komunikasi Terapeutik

1. **Fase Pra-interaksi:** Perawat mengevaluasi kesiapan diri dan membaca catatan medis pasien sebelum masuk ruangan.
2. **Fase Orientasi:** Memperkenalkan diri, menjelaskan tujuan tindakan, serta menyepakati kontrak waktu.
3. **Fase Kerja:** Mendengarkan keluhan secara aktif menggunakan pertanyaan terbuka dan teknik klarifikasi.
4. **Fase Terminasi:** Mengevaluasi perasaan pasien setelah tindakan dan menyepakati rencana tindak lanjut.

Penerapan komunikasi terapeutik yang baik terbukti meningkatkan kepuasan pasien serta mempercepat kepatuhan terhadap rencana terapi.
MD,
            ],
        ];

        $publications = collect();
        foreach ($items as $item) {
            $author = $usersByEmail->get($item['email']) ?? $usersByEmail->first();
            $author->loadMissing('faculty');
            $slug = Str::slug($item['title']);

            $documentPath = null;
            if (in_array($item['category'], [PublicationCategory::ModulPraktikum, PublicationCategory::JurnalRingkas], true)) {
                $documentPath = "documents/{$slug}.pdf";
                $summary = Str::limit(trim(strip_tags(Str::markdown($item['body']))), 180);
                $pdfBytes = $this->buildMinimalPdf(
                    $item['title'],
                    $author->name,
                    $author->faculty?->name ?? 'Universitas Riau',
                    $summary
                );
                Storage::disk('local')->put($documentPath, $pdfBytes);
            }

            $publication = Publication::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $author->id,
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'category' => $item['category'],
                    'status' => PublicationStatus::Published,
                    'document_path' => $documentPath,
                    'views_count' => $item['views'],
                    'published_at' => now()->subDays($item['days_ago']),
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
                'description' => "Kompetisi pengembangan prototipe aplikasi selama 24 jam bagi tim mahasiswa lintas fakultas di Universitas Riau dengan tema solusi digital kampus dan lingkungan berkelanjutan.",
            ],
            [
                'email' => 'dewi.feb@unri.test',
                'title' => 'Kuliah Umum Ekonomi Digital & Manajemen Keuangan UMKM Pekanbaru',
                'location' => 'Gedung Serbaguna FEB Kampus Bina Widya UNRI',
                'days_ahead' => 14,
                'description' => "Kuliah umum menghadirkan praktisi perbankan syariah dan pelaku UMKM sukses Pekanbaru untuk membedah strategi pendanaan serta adopsi pembayaran digital.",
            ],
            [
                'email' => 'ratna.fmipa@unri.test',
                'title' => 'Pelatihan Penulisan Artikel Jurnal Terakreditasi SINTA & Manajemen Sitasi',
                'location' => 'Perpustakaan Pusat Universitas Riau Lt. 2',
                'days_ahead' => 17,
                'description' => "Klinik penulisan ilmiah untuk mahasiswa tingkat akhir dan dosen muda UNRI, mencakup teknik pencarian literatur, sitasi Mendeley/Zotero, dan penyusunan manuskrip.",
            ],
            [
                'email' => 'syafrizal.fisip@unri.test',
                'title' => 'Simposium Kebijakan Publik: Tata Kelola Gambut & Ketahanan Ekologi Riau',
                'location' => 'Aula FISIP Universitas Riau, Kampus Bina Widya',
                'days_ahead' => 20,
                'description' => "Diskusi panel akademik membahas evaluasi program restorasi gambut dan kolaborasi multi-pihak dalam pencegahan kebakaran lahan di Provinsi Riau.",
            ],
            [
                'email' => 'nurhayati.fkip@unri.test',
                'title' => 'Lomba Karya Tulis Ilmiah Mahasiswa (LKTIM) & Media Pembelajaran UNRI',
                'location' => 'Auditorium FKIP Universitas Riau, Kampus Bina Widya',
                'days_ahead' => 23,
                'description' => "Ajang kompetisi ilmiah mahasiswa se-Universitas Riau untuk mempresentasikan inovasi riset dan media pembelajaran berbasis teknologi.",
            ],
            [
                'email' => 'zulkarnain.fp@unri.test',
                'title' => 'Field Day & Expo Agroteknologi Lahan Basah Fakultas Pertanian UNRI',
                'location' => 'Kebun Percobaan Fakultas Pertanian Kampus Bina Widya',
                'days_ahead' => 26,
                'description' => "Pameran hasil riset pertanian lahan gambut, demonstrasi pembuatan pupuk organik, serta temu wicara antara mahasiswa FP UNRI dan kelompok tani Riau.",
            ],
            [
                'email' => 'indra.fpk@unri.test',
                'title' => 'Workshop Akuakultur Modern: Sistem Bioflok & Pemantauan Kualitas Air IoT',
                'location' => 'Laboratorium Terpadu FPK Universitas Riau',
                'days_ahead' => 29,
                'description' => "Pelatihan gabungan budidaya perairan dan sensor IoT untuk pemantauan pH, suhu, dan oksigen terlarut kolam budidaya secara real-time.",
            ],
            [
                'email' => 'maya.fk@unri.test',
                'title' => 'Seminar Kesehatan Kampus & Aksi Donor Darah Civitas UNRI',
                'location' => 'Kampus Kedokteran UNRI, Jl. Diponegoro Pekanbaru',
                'days_ahead' => 32,
                'description' => "Kegiatan edukasi pencegahan penyakit tropis di lingkungan kampus disertai bakti sosial donor darah bekerja sama dengan PMI Kota Pekanbaru.",
            ],
            [
                'email' => 'arman.fh@unri.test',
                'title' => 'Diskusi Publik UU Perlindungan Data Pribadi & Keamanan Siber Kampus',
                'location' => 'Kampus Pattimura Gobah, Fakultas Hukum UNRI',
                'days_ahead' => 35,
                'description' => "Bedah regulasi UU No. 27 Tahun 2022 dari perspektif hukum siber dan implikasinya bagi pengelola sistem informasi perguruan tinggi.",
            ],
            [
                'email' => 'fitriani.fkp@unri.test',
                'title' => 'Pelatihan Bantuan Hidup Dasar (BHD) untuk Relawan Mahasiswa UNRI',
                'location' => 'Gedung Laboratorium Keperawatan FKp UNRI',
                'days_ahead' => 38,
                'description' => "Pelatihan praktik langsung penanganan kegawatdaruratan awal bagi mahasiswa lintas fakultas sebelum pelaksanaan KKN Universitas Riau.",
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
