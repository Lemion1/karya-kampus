<?php

use App\Enums\PublicationCategory;

return [
    // FMIPA (4)
    [
        'email' => 'dosen@karyakampus.test',
        'title' => 'Modul Praktikum Laravel 13: Routing Modern, Eloquent ORM & REST API',
        'category' => PublicationCategory::ModulPraktikum,
        'views' => 412,
        'days_ago' => 2,
        'topics' => ['Laravel 13', 'Basis Data'],
        'body' => <<<'MD'
## Pendahuluan & Konteks Akademik

Modul praktikum ini disusun untuk mahasiswa Program Studi S1 Sistem Informasi Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA) Universitas Riau pada mata kuliah Pemrograman Web Lanjut. Perkembangan ekosistem PHP modern menuntut pengembang memahami arsitektur aplikasi yang ringkas, aman, dan mudah diuji secara otomatis. Laravel 13 menghadirkan penyederhanaan struktur konfigurasi melalui `bootstrap/app.php`, atribut PHP 8 untuk middleware dan policy, serta negosiasi konten modern.

## Pembahasan Utama

### 1. Konfigurasi Routing & Controller Middleware

Berbeda dari versi terdahulu yang menggunakan `app/Http/Kernel.php`, proteksi route di Laravel 13 dapat dideklarasikan langsung melalui `withMiddleware()` di `bootstrap/app.php` maupun di level controller menggunakan interface `HasMiddleware` atau PHP Attribute `#[Middleware('auth')]`. Hindari penggunaan *route closure* pada route produksi agar perintah `php artisan route:cache` dapat berjalan optimal.

```php
#[Middleware('auth', except: ['index', 'show'])]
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

### 2. Perbandingan Pola Query Data di Eloquent

Pemilihan strategi pengambilan data berpengaruh langsung terhadap performa halaman dan konsumsi memori server kampus.

| Pendekatan | Kelebihan Utama | Kapan Digunakan |
|---|---|---|
| Eloquent ORM + Eager Loading | Mencegah *N+1 query* dengan `with()` | Halaman daftar & detail CRUD |
| Query Builder (`DB::table`) | Ringan untuk agregasi `join`, `groupBy`, dan `having` | Dashboard analitik fakultas |
| `cursor()` / `lazyById()` | Hemat memori karena membaca bertahap | Ekspor streaming JSON/CSV |

### 3. Keamanan Validasi & Penyimpanan Berkas

- Pisahkan aturan validasi ke dalam kelas `FormRequest` agar controller tetap tipis.
- Simpan sampul publik di disk `public`, sedangkan modul PDF privat diletakkan pada disk `local` (`storage/app/private`) dan hanya diakses lewat **Signed URL**.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Di lingkungan Kampus Bina Widya UNRI, pola arsitektur ini diterapkan langsung pada portal repositori akademik **KaryaKampus**. Mahasiswa dapat mengunggah catatan kuliah Markdown, dosen dapat melampirkan modul praktikum PDF secara privat, dan administrator fakultas memantau distribusi karya melalui API terversi `/api/v1` serta `/api/v2` yang dilindungi Laravel Sanctum.

> **Intisari Materi:** Laravel 13 memusatkan konfigurasi routing, middleware, dan exception di `bootstrap/app.php`, sementara pemisahan `FormRequest`, `Service`, `Policy`, dan *eager loading* menjaga kode tetap bersih serta aman dari *N+1 query*.

## Referensi Singkat

1. Laravel LLC. (2026). *Laravel 13 Official Documentation: Routing, Eloquent ORM & Sanctum*. https://laravel.com/docs
2. Fowler, M. (2018). *Patterns of Enterprise Application Architecture*. Addison-Wesley.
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
## Pendahuluan & Konteks Akademik

Mata kuliah Data Mining di Program Studi S1 Sistem Informasi FMIPA Universitas Riau membahas teknik penggalian pola tersembunyi dari himpunan data berskala besar. Salah satu teknik *unsupervised learning* yang paling sering digunakan sebagai fondasi analisis eksploratif adalah algoritma **K-Means Clustering**, yaitu metode partisi data ke dalam $k$ kelompok berdasarkan kemiripan jarak antar-fitur numerik.

## Pembahasan Utama

### 1. Tahapan Algoritma K-Means

Proses pengelompokan berjalan secara iteratif hingga mencapai titik konvergensi:

- **Inisialisasi:** Menentukan jumlah klaster $k$ dan memilih $k$ titik pusat awal (*centroid*), disarankan memakai metode `k-means++` agar tidak terjebak di *local optima*.
- **Assignment:** Menghitung jarak Euclidean setiap observasi ke seluruh centroid, lalu menempatkan data ke klaster terdekat.
- **Update Centroid:** Menghitung ulang koordinat centroid sebagai nilai rata-rata seluruh anggota di masing-masing klaster.
- **Konvergensi:** Mengulang proses hingga perpindahan centroid di bawah ambang toleransi atau iterasi maksimum tercapai.

### 2. Implementasi Python & Evaluasi Silhouette Score

```python
from sklearn.preprocessing import StandardScaler
from sklearn.cluster import KMeans
from sklearn.metrics import silhouette_score

X_scaled = StandardScaler().fit_transform(X)
model = KMeans(n_clusters=3, init="k-means++", random_state=42)
labels = model.fit_predict(X_scaled)
score = silhouette_score(X_scaled, labels)
print(f"Silhouette Score: {score:.4f}")
```

### 3. Interpretasi Nilai Silhouette Score

| Rentang Skor | Kualitas Klaster | Tindakan Lanjutan |
|---|---|---|
| $0{,}71 - 1{,}00$ | Struktur klaster sangat kuat | Siap untuk interpretasi domain |
| $0{,}51 - 0{,}70$ | Struktur klaster baik / wajar | Periksa fitur dominan tiap klaster |
| $0{,}26 - 0{,}50$ | Struktur lemah / tumpang tindih | Coba ubah nilai $k$ atau normalisasi |
| $\le 0{,}25$ | Tidak terbentuk klaster jelas | Evaluasi algoritma lain (DBSCAN) |

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada riset mahasiswa FMIPA UNRI, K-Means sering dimanfaatkan untuk mengelompokkan kecamatan di Provinsi Riau berdasarkan indeks kerawanan kebakaran lahan gambut, curah hujan, dan jumlah titik panas (*hotspot*), maupun segmentasi tingkat keaktifan belajar mahasiswa di sistem e-learning kampus.

> **Intisari Materi:** Selalu lakukan standardisasi fitur sebelum menjalankan K-Means karena perbedaan satuan antar-variabel akan mendistorsi jarak Euclidean, dan gunakan *Silhouette Score* bersama *Elbow Method* untuk menentukan jumlah klaster optimal.

## Referensi Singkat

1. Han, J., Kamber, M., & Pei, J. (2022). *Data Mining: Concepts and Techniques* (4th ed.). Morgan Kaufmann.
2. Pedregosa, F., et al. (2011). *Scikit-learn: Machine Learning in Python*. JMLR.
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
## Pendahuluan & Konteks Akademik

Perancangan basis data relasional yang baik merupakan fondasi utama sistem informasi akademik yang andal. Tanpa normalisasi yang tepat, sebuah tabel berisiko mengalami duplikasi data masif serta *insertion anomaly*, *update anomaly*, dan *deletion anomaly*. Materi ini menjadi bahan inti pada perkuliahan Basis Data di FMIPA Universitas Riau.

## Pembahasan Utama

### 1. Tahapan Bentuk Normal (1NF hingga BCNF)

1. **First Normal Form (1NF):** Setiap kolom hanya menyimpan satu nilai atomik dan tidak terdapat grup atribut berulang dalam satu baris.
2. **Second Normal Form (2NF):** Memenuhi 1NF serta memastikan seluruh atribut non-kunci bergantung penuh secara fungsional pada keseluruhan *primary key* (menghilangkan *partial dependency*).
3. **Third Normal Form (3NF):** Memenuhi 2NF serta menghilangkan ketergantungan transitif (*transitive dependency*) antar-atribut non-kunci.
4. **Boyce-Codd Normal Form (BCNF):** Memastikan setiap determinan pada ketergantungan fungsional merupakan *candidate key*.

### 2. Ringkasan Anomali yang Dicegah

| Bentuk Normal | Masalah yang Diselesaikan | Contoh Penerapan di KaryaKampus |
|---|---|---|
| 1NF | Nilai majemuk dalam satu sel | Memisahkan topik ke tabel `topics` & pivot `publication_topic` |
| 2NF | Ketergantungan parsial pada kunci komposit | Atribut topik disimpan di `topics`, bukan di pivot |
| 3NF | Ketergantungan transitif non-kunci | Memisahkan `faculties` dan `study_programs` dari `profiles` |

### 3. Contoh Query Agregasi Lintas Relasi

```sql
SELECT f.code, f.name, COUNT(p.id) AS total_karya
FROM faculties f
JOIN users u ON u.faculty_id = f.id
JOIN publications p ON p.user_id = u.id
WHERE p.deleted_at IS NULL
GROUP BY f.id, f.code, f.name
ORDER BY total_karya DESC;
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada arsitektur **KaryaKampus UNRI**, pemisahan entitas `faculties` (10 fakultas) dan `study_programs` (62 prodi) dari tabel `profiles` menjamin bahwa perubahan penamaan program studi cukup dilakukan di satu baris tabel master tanpa perlu menyunting ratusan profil mahasiswa secara manual.

> **Intisari Materi:** Normalisasi hingga 3NF/BCNF menjaga integritas data dan mencegah anomali pembaruan, sementara indeks komposit seperti `['published_at', 'slug']` menjaga kecepatan query baca tetap tinggi.

## Referensi Singkat

1. Silberschatz, A., Korth, H. F., & Sudarshan, S. (2020). *Database System Concepts* (7th ed.). McGraw-Hill.
2. Elmasri, R., & Navathe, S. B. (2016). *Fundamentals of Database Systems*. Pearson.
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
## Pendahuluan & Konteks Akademik

Dalam penelitian kuantitatif di Universitas Riau—baik di Jurusan Statistika, Sistem Informasi, Ekonomi, maupun Pendidikan—kualitas data hasil survei sangat bergantung pada ketepatan instrumen kuesioner. Sebelum kuesioner disebarkan ke seluruh populasi penelitian, peneliti wajib melakukan uji coba (*pilot test*) untuk menguji validitas dan reliabilitas setiap indikator pertanyaan.

## Pembahasan Utama

### 1. Uji Validitas Pearson Product-Moment

Uji validitas bertujuan mengukur sejauh mana suatu butir pertanyaan mampu merepresentasikan konstruk yang diteliti. Setiap skor butir dikorelasikan dengan skor total konstruk menggunakan koefisien korelasi Pearson ($r_{hitung}$):

- Butir dinyatakan **valid** apabila $r_{hitung} > r_{tabel}$ pada taraf signifikansi $\alpha = 0{,}05$ (uji dua arah), atau nilai *p-value* (Sig. 2-tailed) $< 0{,}05$.
- Butir yang tidak valid harus diperbaiki redaksinya atau dikeluarkan dari model pengukuran sebelum uji reliabilitas dijalankan.

### 2. Uji Reliabilitas Cronbach's Alpha

Reliabilitas mengukur konsistensi internal responden dalam menjawab serangkaian pertanyaan pada konstruk yang sama.

| Rentang Nilai $\alpha$ | Kategori Reliabilitas | Rekomendasi Akademik |
|---|---|---|
| $\alpha \ge 0{,}80$ | Sangat Baik | Instrumen sangat konsisten |
| $0{,}70 \le \alpha < 0{,}80$ | Baik / Diterima | Layak untuk riset empiris & skripsi |
| $0{,}60 \le \alpha < 0{,}70$ | Cukup | Pertimbangkan revisi butir lemah |
| $\alpha < 0{,}60$ | Rendah | Revisi total indikator konstruk |

### 3. Contoh Perhitungan Ringkas di R / Python

```python
import pingouin as pg

# df_items berisi kolom skor butir pertanyaan Q1..Q5
alpha, ci = pg.cronbach_alpha(data=df_items)
print(f"Cronbach's Alpha: {alpha:.3f} (95% CI: {ci})")
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Mahasiswa tingkat akhir di FMIPA dan FEB UNRI umumnya menggunakan minimal 30 responden uji coba (misalnya 30 mahasiswa pengguna portal e-learning UNRI) untuk menguji instrumen *Technology Acceptance Model* (TAM) atau *DeLone & McLean IS Success Model* sebelum analisis regresi atau SEM-PLS dilakukan.

> **Intisari Materi:** Validitas memastikan ketepatan alat ukur sedangkan reliabilitas memastikan konsistensi hasil pengukuran; keduanya wajib lulus sebelum pengujian hipotesis penelitian dilakukan.

## Referensi Singkat

1. Sugiyono. (2022). *Metode Penelitian Kuantitatif, Kualitatif, dan R&D*. Alfabeta.
2. Hair, J. F., et al. (2019). *Multivariate Data Analysis* (8th ed.). Cengage Learning.
MD,
    ],

    // FT (3)
    [
        'email' => 'rahmat.ft@unri.test',
        'title' => 'Arsitektur Microservices & Docker untuk Aplikasi Web Skala Menengah',
        'category' => PublicationCategory::ModulPraktikum,
        'views' => 365,
        'days_ago' => 5,
        'topics' => ['Laravel 13', 'Jaringan Komputer'],
        'body' => <<<'MD'
## Pendahuluan & Konteks Akademik

Mahasiswa Teknik Informatika Fakultas Teknik Universitas Riau sering menghadapi kendala inkonsistensi lingkungan pengembangan saat mengerjakan proyek perangkat lunak secara berkelompok. Perbedaan versi PHP, ekstensi database, atau konfigurasi sistem operasi kerap memicu bug yang sulit direproduksi. Kontainerisasi menggunakan **Docker** menyelesaikan masalah ini dengan membungkus aplikasi beserta seluruh dependensinya ke dalam unit portabel yang seragam.

## Pembahasan Utama

### 1. Kapan Memilih Modular Monolith vs Microservices?

Sebelum memecah aplikasi menjadi puluhan layanan terpisah, tim pengembang perlu mengevaluasi ukuran tim dan kompleksitas domain bisnis.

| Aspek Arsitektur | Modular Monolith | Microservices |
|---|---|---|
| Kompleksitas Deployment | Rendah (1 pipeline CI/CD) | Tinggi (orkestrasi multi-repo/service) |
| Latensi Komunikasi | Pemanggilan fungsi in-memory | HTTP/gRPC antar-kontainer |
| Skalabilitas | Skala vertikal / replika aplikasi | Skala independen per layanan |
| Cocok untuk | Tim kampus & startup awal | Tim besar multi-skuad |

### 2. Komponen Layanan dalam Docker Compose

- **App Container:** Menjalankan PHP-FPM dengan `opcache` aktif.
- **Web Server (Nginx):** Melayani aset statis Vite dan meneruskan request dinamis ke PHP-FPM.
- **Queue Worker:** Kontainer terpisah menjalankan `php artisan queue:work` untuk memproses notifikasi dan job asinkron.

### 3. Konfigurasi Healthcheck Laravel 13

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

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada pengembangan layanan digital kampus di Fakultas Teknik UNRI, pemanfaatan endpoint `/up` bawaan Laravel 13 memungkinkan orkestrator kontainer memverifikasi kesehatan database dan aplikasi secara otomatis sebelum mengarahkan trafik pengguna.

> **Intisari Materi:** Kontainerisasi Docker menjamin keseragaman lingkungan dari laptop mahasiswa hingga server produksi, sementara pendekatan *Modular Monolith* disarankan sebelum berpindah ke microservices penuh.

## Referensi Singkat

1. Newman, S. (2021). *Building Microservices* (2nd ed.). O'Reilly Media.
2. Docker Inc. (2025). *Docker Compose Specification & Best Practices*.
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
## Pendahuluan & Konteks Akademik

Sebagian besar wilayah dataran rendah dan pesisir di Provinsi Riau—seperti Siak, Pelalawan, Bengkalis, hingga Indragiri Hilir—tersusun atas formasi tanah gambut (*peat soil*) dengan ketebalan bervariasi antara 1 hingga lebih dari 6 meter. Dalam perkuliahan Rekayasa Pondasi di Jurusan Teknik Sipil Fakultas Teknik Universitas Riau, pemahaman karakteristik geoteknik gambut menjadi kunci untuk mencegah kegagalan struktur akibat penurunan diferensial (*differential settlement*).

## Pembahasan Utama

### 1. Karakteristik Geoteknik Tanah Gambut

Tanah gambut terbentuk dari akumulasi sisa-sisa bahan organik yang mengalami dekomposisi parsial dalam kondisi jenuh air:

- **Kadar Air Alami Sangat Tinggi:** Berkisar antara 200% hingga melebihi 600%, menyebabkan rongga pori mendominasi volume tanah.
- **Daya Dukung Rendah & Kompresibilitas Besar:** Konsolidasi primer maupun sekunder berlangsung lama sehingga struktur di atasnya rentan mengalami penurunan tidak seragam.
- **Keasaman Air Tanah:** Nilai pH berkisar 3,2–4,5 bersifat agresif terhadap beton konvensional dan berpotensi mempercepat korosi baja tulangan.

### 2. Perbandingan Alternatif Sistem Pondasi

| Jenis Pondasi | Kedalaman Gambut Ideal | Keunggulan | Catatan Konstruksi |
|---|---|---|---|
| Pondasi Tapak Dangkal + Cerucuk | $< 1{,}5$ meter | Biaya ekonomis untuk bangunan 1 lantai | Perlu kontrol muka air agar cerucuk kayu tidak lapuk |
| Pondasi Rakit (*Raft*) | $1{,}5 - 3{,}0$ meter | Meratakan distribusi beban bangunan | Membutuhkan kekakuan pelat beton yang memadai |
| Tiang Pancang Mini-Pile / Spun Pile | $> 3{,}0$ meter | Menyalurkan beban langsung ke lapisan tanah keras | Wajib memperhitungkan *negative skin friction* |

### 3. Persyaratan Durabilitas Beton di Lingkungan Asam

```text
Selimut Beton Minimum (SNI 2847) : >= 50 mm untuk elemen kontak tanah agresif
Faktor Air Semen Maksimum        : <= 0.45 dengan semen tipe tahan sulfat (Type II/V)
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada pembangunan gedung bertingkat dan infrastruktur jalan akses di kawasan Kampus Bina Widya dan kabupaten sekitar Pekanbaru, pengujian sondir (*Cone Penetration Test*) wajib dilakukan untuk memetakan kedalaman lapisan tanah keras sebelum menentukan panjang tiang pancang yang ekonomis namun aman.

> **Intisari Materi:** Desain pondasi di atas tanah gambut Riau harus mengutamakan penyaluran beban ke lapisan keras atau pemerataan beban, disertai perlindungan durabilitas beton terhadap air tanah yang asam.

## Referensi Singkat

1. Badan Standardisasi Nasional. (2019). *SNI 2847:2019 Persyaratan Beton Struktural untuk Bangunan Gedung*.
2. Hardiyatmo, H. C. (2020). *Analisis dan Perancangan Fondasi I & II*. Gadjah Mada University Press.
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
## Pendahuluan & Konteks Akademik

Sebagai salah satu sentra perkebunan kelapa sawit terbesar di Indonesia, Provinsi Riau memiliki ratusan pabrik kelapa sawit (PKS) yang menghasilkan limbah cair *Palm Oil Mill Effluent* (POME) dalam volume besar. Setiap ton tandan buah segar (TBS) yang diolah menghasilkan sekitar 0,6–0,7 $\text{m}^3$ POME bersuhu tinggi ($70^\circ\text{C}-80^\circ\text{C}$) dengan kandungan *Chemical Oxygen Demand* (COD) di atas 50.000 mg/L. Pengolahan konvensional di kolam terbuka melepaskan gas metana ($\text{CH}_4$) ke atmosfer yang berkontribusi pada emisi gas rumah kaca.

## Pembahasan Utama

### 1. Prinsip Konversi Anaerobik Sistem Tertutup

Melalui teknologi *Covered Lagoon* atau *Continuous Stirred Tank Reactor* (CSTR), senyawa organik kompleks dalam POME diuraikan oleh konsorsium mikroorganisme anaerobik melalui empat tahap: hidrolisis, asidogenesis, asetogenesis, dan metanogenesis. Gas metana yang tertangkap dapat dimanfaatkan sebagai bahan bakar *gas engine* pembangkit listrik.

### 2. Parameter Operasi Kritis Reaktor

| Parameter | Rentang Optimal | Dampak Jika Menyimpang |
|---|---|---|
| Suhu Umpan | $35^\circ\text{C} - 38^\circ\text{C}$ (Mesofilik) | Aktivitas bakteri metanogenik menurun drastis |
| Derajat Keasaman (pH) | $6{,}8 - 7{,}4$ | Akumulasi asam lemak volatil menghambat metana |
| *Hydraulic Retention Time* | $20 - 30$ hari | Degradasi COD tidak tuntas |
| Kandungan $\text{H}_2\text{S}$ Biogas | $< 200$ ppm (pasca *scrubbing*) | Korosi pada silinder mesin pembangkit |

### 3. Estimasi Potensi Energi

- Setiap $1\text{ m}^3$ POME berpotensi menghasilkan sekitar $25 - 28\text{ Nm}^3$ biogas dengan kadar metana 55%–65%.
- Dengan efisiensi konversi generator 35%, satu PKS berkapasitas 45 ton TBS/jam mampu membangkitkan daya listrik sekitar 1,2–1,5 MW secara mandiri.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Peneliti Fakultas Teknik Universitas Riau aktif mengkaji integrasi *biogas upgrading* dan pemanfaatan listrik ekses PKS untuk elektrifikasi desa-desa sekitar kebun di Kabupaten Kampar, Siak, dan Rokan Hulu, sekaligus memastikan efluen akhir memenuhi baku mutu air limbah PermenLHK sebelum dialirkan ke lahan aplikasi (*land application*).

> **Intisari Materi:** Pengolahan POME menggunakan reaktor anaerobik tertutup mengubah masalah pencemaran organik berkadar COD tinggi menjadi sumber energi terbarukan berbasis biogas yang bernilai ekonomi dan ramah lingkungan.

## Referensi Singkat

1. Kementerian Lingkungan Hidup dan Kehutanan RI. *Peraturan Menteri LHK tentang Baku Mutu Air Limbah Industri Minyak Sawit*.
2. Poh, P. E., & Chong, M. F. (2009). *Development of anaerobic digestion methods for palm oil mill effluent (POME) treatment*. Bioresource Technology.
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
## Pendahuluan & Konteks Akademik

Usaha Mikro, Kecil, dan Menengah (UMKM) memegang peranan vital dalam perekonomian Kota Pekanbaru dan Provinsi Riau. Namun, kendala klasik yang sering ditemui oleh mahasiswa Akuntansi Fakultas Ekonomi dan Bisnis (FEB) Universitas Riau saat melakukan pendampingan UMKM adalah pencampuran kas pribadi pemilik dengan kas usaha serta ketiadaan evaluasi rasio keuangan berkala. Modul praktikum ini membimbing mahasiswa menyusun dan menganalisis kesehatan keuangan UMKM berbasis Standar Akuntansi Keuangan Entitas Mikro, Kecil, dan Menengah (SAK EMKM).

## Pembahasan Utama

### 1. Rasio Likuiditas (Kemampuan Membayar Kewajiban Jangka Pendek)

- **Current Ratio (Rasio Lancar):** Mengukur kecukupan aset lancar untuk melunasi utang jangka pendek. Nilai sehat umumnya berada pada kisaran $1{,}5\times$ hingga $2{,}0\times$.
- **Quick Ratio (Rasio Cepat):** Mengeluarkan komponen persediaan barang dari aset lancar agar terlihat kemampuan bayar instan dari kas dan piutang lancar.

### 2. Rasio Profitabilitas (Efektivitas Menghasilkan Laba)

| Rasio Keuangan | Rumus Ringkas | Interpretasi Manajerial |
|---|---|---|
| *Current Ratio* | $\text{Aset Lancar} / \text{Utang Lancar}$ | Mengukur keamanan likuiditas operasional |
| *Gross Profit Margin* (GPM) | $(\text{Penjualan} - \text{HPP}) / \text{Penjualan}$ | Menilai efisiensi biaya bahan baku & produksi |
| *Net Profit Margin* (NPM) | $\text{Laba Bersih} / \text{Penjualan}$ | Menunjukkan sisa margin bersih setelah beban & pajak |
| *Return on Assets* (ROA) | $\text{Laba Bersih} / \text{Total Aset}$ | Mengukur produktivitas aset usaha |

### 3. Template Evaluasi Arus Kas Sederhana

```text
Arus Kas Bersih Operasional = Kas Masuk Penjualan Tunai - (Pembelian Bahan + Gaji + Sewa + Listrik)
Catatan: Laba akuntansi tinggi tidak menjamin kas aman jika penjualan didominasi piutang macet.
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Dalam program pengabdian masyarakat mahasiswa FEB UNRI di kawasan Panam dan Marpoyan Damai, pelaku usaha kuliner dan konveksi yang mulai memisahkan rekening usaha dan menghitung GPM per produk berhasil mengidentifikasi menu dengan margin negatif serta meningkatkan efisiensi pembelian bahan baku hingga 15%.

> **Intisari Materi:** Analisis rasio likuiditas dan profitabilitas membantu pemilik UMKM mengambil keputusan berbasis data—bukan sekadar mengandalkan perkiraan saldo kas harian—sehingga usaha lebih siap mengakses pembiayaan perbankan formal.

## Referensi Singkat

1. Ikatan Akuntan Indonesia (IAI). (2018). *Standar Akuntansi Keuangan Entitas Mikro, Kecil, dan Menengah (SAK EMKM)*.
2. Kasmir. (2021). *Analisis Laporan Keuangan*. Rajawali Pers.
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
## Pendahuluan & Konteks Akademik

Perubahan perilaku konsumen di Kota Pekanbaru pasca-adopsi masif pembayaran QRIS dan aplikasi pesan-antar makanan menuntut pelaku UMKM beradaptasi dengan strategi pemasaran digital yang terintegrasi. Karya mahasiswa Program Studi S1 Manajemen FEB Universitas Riau ini merumuskan model pemasaran *omnichannel* yang terjangkau bagi pelaku usaha kuliner berskala mikro hingga menengah.

## Pembahasan Utama

### 1. Tiga Pilar Strategi Omnichannel UMKM

1. **Optimasi Pencarian Lokal (*Local SEO*):** Melengkapi profil Google Business dengan jam operasional akurat, foto produk beresolusi baik, titik koordinat tepat, dan respons ulasan pelanggan.
2. **Konten Video Pendek Autentik:** Memanfaatkan TikTok dan Instagram Reels untuk menampilkan proses produksi yang higienis, kisah pendiri usaha, serta *storytelling* cita rasa khas Melayu Riau.
3. **Retensi Pelanggan Berbasis WhatsApp Business:** Membangun katalog produk rapi, balasan cepat (*quick replies*), serta segmentasi label pelanggan untuk mengirim promo terarah tanpa mengganggu privasi.

### 2. Perbandingan Metrik Evaluasi Kampanye

| Metrik Digital | Definisi Singkat | Target Ideal UMKM |
|---|---|---|
| *Click-Through Rate* (CTR) | Persentase klik dari total tayangan iklan | $\ge 1{,}5\%$ pada konten lokal |
| *Conversion Rate* | Persentase chat/kunjungan menjadi transaksi | $\ge 10\% - 20\%$ via WhatsApp |
| *Repeat Order Rate* | Persentase pelanggan yang membeli ulang | $\ge 30\%$ dalam 60 hari |

### 3. Alur Sederhana Funnel Pemasaran

```text
Video Pendek Lokal (Awareness) -> Profil Google Maps / Katalog IG (Consideration) -> WhatsApp / QRIS (Conversion) -> Kartu Loyalitas Digital (Retention)
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Uji coba pendampingan pada beberapa gerai kuliner mahasiswa di sekitar Jalan HR. Soebrantas dan Kampus Bina Widya menunjukkan bahwa konsistensi mengunggah 3 konten edukatif/produk per minggu disertai penawaran paket hemat mahasiswa mampu meningkatkan pesanan ulang hingga 35% tanpa ketergantungan penuh pada diskon besar aplikasi pihak ketiga.

> **Intisari Materi:** Pemasaran *omnichannel* yang efektif bagi UMKM tidak harus mahal, melainkan memadukan visibilitas peta lokal, konten video autentik, dan pengelolaan pelanggan berulang secara konsisten.

## Referensi Singkat

1. Kotler, P., Kartajaya, H., & Setiawan, I. (2021). *Marketing 5.0: Technology for Humanity*. Wiley.
2. Chaffey, D., & Ellis-Chadwick, F. (2022). *Digital Marketing*. Pearson.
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
## Pendahuluan & Konteks Akademik

Struktur ekonomi daerah yang terlalu bergantung pada ekspor komoditas primer mentah sangat rentan terhadap guncangan harga internasional (*commodity price shock*). Dalam mata kuliah Ekonomi Pembangunan di FEB Universitas Riau, konsep **hilirisasi industri** dipelajari sebagai strategi transformasi struktural untuk menahan nilai tambah ekonomi agar berputar di wilayah penghasil.

## Pembahasan Utama

### 1. Efek Pengganda (*Multiplier Effect*) Industri Pengolahan

Ketika komoditas mentah diolah terlebih dahulu sebelum diekspor, muncul rantai nilai baru yang menyerap tenaga kerja terampil, mendorong tumbuhnya sektor jasa logistik, perbankan, serta meningkatkan basis penerimaan pajak daerah.

### 2. Perbandingan Model Ekonomi Ekstraktif vs Hilirisasi

| Dimensi Ekonomi | Ekspor Bahan Mentah | Hilirisasi Produk Turunan |
|---|---|---|
| Stabilitas Harga | Fluktuatif mengikuti pasar global | Lebih stabil dan bernilai jual tinggi |
| Penyerapan Tenaga Kerja | Dominan tenaga kerja kasar | Membutuhkan teknisi, analis, dan peneliti |
| Keterkaitan Sektor Lokal | Rendah (*enclave economy*) | Tinggi (mendorong UMKM pemasok & jasa) |

### 3. Prasyarat Keberhasilan Hilirisasi Regional

- **Ketersediaan Infrastruktur Energi & Pelabuhan:** Pasokan listrik industri stabil dan konektivitas pelabuhan ekspor seperti Dumai dan Kuala Enok.
- **Kemitraan Riset Perguruan Tinggi:** Pengembangan produk turunan oleokimia, bioenergi, dan pangan olahan sagu/kelapa hasil kolaborasi riset kampus.
- **Inklusi Petani & Koperasi Lokal:** Memastikan petani rakyat memperoleh bagian margin nilai tambah melalui skema kemitraan yang adil.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Provinsi Riau memiliki peluang besar tidak hanya pada hilirisasi kelapa sawit menjadi biodiesel dan produk oleokimia, tetapi juga pada komoditas sagu di Kepulauan Meranti, kelapa di Indragiri Hilir, serta industri *pulp and paper* berwawasan lingkungan.

> **Intisari Materi:** Hilirisasi yang berhasil memadukan insentif investasi, infrastruktur logistik, riset teknologi kampus, dan keterlibatan koperasi produsen lokal agar pertumbuhan PDRB berdampak langsung pada kesejahteraan masyarakat.

## Referensi Singkat

1. Todaro, M. P., & Smith, S. C. (2020). *Economic Development* (13th ed.). Pearson.
2. Badan Pusat Statistik Provinsi Riau. (2025). *Statistik Ekonomi dan PDRB Provinsi Riau*.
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
## Pendahuluan & Konteks Akademik

Kebakaran hutan dan lahan (karhutla) di Provinsi Riau secara historis berakar pada degradasi hidrologi lahan gambut akibat pembangunan kanal drainase secara masif. Pengalaman empiris menunjukkan bahwa pendekatan pemadaman dan penegakan hukum semata tidak cukup tanpa pemulihan ekosistem dan pemberdayaan ekonomi masyarakat desa. Kajian ini merangkum analisis tata kelola kolaboratif (*collaborative governance*) yang diajarkan di FISIP Universitas Riau.

## Pembahasan Utama

### 1. Pendekatan 3R dalam Restorasi Gambut

1. **Rewetting (Pembasahan Kembali):** Pembangunan sekat kanal (*canal blocking*) dan sumur bor guna menjaga tinggi muka air tanah gambut tidak turun melebihi 40 cm di bawah permukaan.
2. **Revegetation (Penanaman Kembali):** Penanaman spesies pohon endemik rawa gambut seperti jelutung, ramin, dan meranti rawa yang tahan genangan musiman.
3. **Revitalization (Revitalisasi Ekonomi):** Penguatan mata pencaharian alternatif ramah gambut—seperti budidaya ikan rawa, madu kelulut, dan pertanian paludikultur tanpa bakar.

### 2. Peran Aktor dalam Tata Kelola Kolaboratif

| Aktor Terlibat | Peran Strategis | Bentuk Sinergi |
|---|---|---|
| Pemerintah Daerah & BRGM | Regulasi, pendanaan, dan infrastruktur sekat kanal | Integrasi program ke RPJMD |
| Masyarakat Peduli Api (MPA) | Patroli dini, pemeliharaan sekat kanal, pemadaman awal | Insentif ekonomi desa |
| Perguruan Tinggi (UNRI) | Riset hidrologi, pemetaan spasial, pendampingan KKN | Transfer teknologi tepat guna |

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Melalui program KKN Tematik dan Pusat Studi Bencana serta Lahan Basah UNRI di Kabupaten Bengkalis dan Pelalawan, desa yang mengintegrasikan sekat kanal dengan budidaya ekonomi produktif mencatat penurunan signifikan kejadian titik api berulang pada musim kemarau.

> **Intisari Materi:** Keberhasilan pencegahan karhutla bertumpu pada tata kelola kolaboratif yang memadukan pemulihan hidrologi gambut (*rewetting*) dengan insentif ekonomi berkelanjutan bagi masyarakat lokal.

## Referensi Singkat

1. Ansell, C., & Gash, A. (2008). *Collaborative Governance in Theory and Practice*. JPART.
2. Badan Restorasi Gambut dan Mangrove (BRGM) RI. *Pedoman Teknis Restorasi Ekosistem Gambut*.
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
## Pendahuluan & Konteks Akademik

Perkembangan kecerdasan buatan generatif (*Generative AI*) memungkinkan pembuatan teks berita palsu, foto manipulatif, hingga tiruan suara (*deepfake*) dalam hitungan detik. Kondisi ini menuntut mahasiswa Program Studi Ilmu Komunikasi FISIP Universitas Riau memiliki ketajaman literasi media dan keterampilan verifikasi digital sebelum memproduksi maupun membagikan informasi di ruang publik.

## Pembahasan Utama

### 1. Kerangka Verifikasi Cepat SIFT

- **Stop:** Berhenti sejenak sebelum langsung menekan tombol bagikan, terutama jika konten memicu emosi marah atau panik secara instan.
- **Investigate the Source:** Periksa kredibilitas akun pengunggah, rekam jejak media penerbit, serta afiliasi redaksinya.
- **Find Better Coverage:** Cari apakah peristiwa tersebut diberitakan oleh minimal dua media arus utama atau kanal resmi institusi terkait.
- **Trace Claims, Quotes, and Media:** Lacak kutipan atau gambar hingga ke konteks aslinya menggunakan pencarian gambar terbalik (*reverse image search*).

### 2. Taksonomi Gangguan Informasi

| Istilah | Niat Pembuat | Kesalahan Fakta | Contoh di Lingkungan Kampus |
|---|---|---|---|
| **Misinformasi** | Tidak berniat menipu | Salah / keliru | Mahasiswa meneruskan info jadwal palsu karena mengira benar |
| **Disinformasi** | Sengaja menyesatkan | Salah / dimanipulasi | Akun anonim membuat pengumuman beasiswa fiktif (*phishing*) |
| **Malinformasi** | Sengaja merugikan | Berdasarkan fakta privat | Menyebarkan data pribadi mahasiswa (*doxing*) tanpa izin |

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Unit pers mahasiswa dan pengelola media sosial himpunan di lingkungan Universitas Riau menerapkan verifikasi silang dua lapis melalui situs resmi `unri.ac.id` dan siaran pers humas sebelum mengamplifikasi informasi kebijakan akademik atau bantuan pendidikan.

> **Intisari Materi:** Literasi media di era AI bukan sekadar kemampuan membaca cepat, melainkan disiplin menerapkan kerangka SIFT (*Stop, Investigate, Find, Trace*) untuk memutus rantai penyebaran informasi palsu.

## Referensi Singkat

1. Wardle, C., & Derakhshan, H. (2017). *Information Disorder: Toward an Interdisciplinary Framework*. Council of Europe.
2. Caulfield, M. (2019). *SIFT (The Four Moves) for Digital Fact-Checking*.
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
## Pendahuluan & Konteks Akademik

Transformasi digital sektor publik melalui **Sistem Pemerintahan Berbasis Elektronik (SPBE)** merupakan agenda strategis nasional sesuai Perpres No. 95 Tahun 2018. Dalam kajian Ilmu Administrasi Publik FISIP Universitas Riau, SPBE dipahami bukan sekadar pengadaan aplikasi, melainkan penyederhanaan proses bisnis pemerintahan agar layanan publik menjadi lebih cepat, transparan, dan akuntabel.

## Pembahasan Utama

### 1. Tantangan Ego Sektoral Aplikasi Daerah

Banyak pemerintah kabupaten/kota menghadapi fenomena ratusan aplikasi yang berjalan sendiri-sendiri (*silo*) antar-Organisasi Perangkat Daerah (OPD). Akibatnya, warga harus mengisi ulang data kependudukan atau perizinan yang sama berulang kali di portal berbeda.

### 2. Pilar Arsitektur SPBE Terpadu

| Domain SPBE | Fokus Utama | Indikator Keberhasilan |
|---|---|---|
| Proses Bisnis & Layanan | Integrasi layanan lintas OPD berbasis kebutuhan warga | Tersedianya portal layanan satu pintu (*Single Sign-On*) |
| Data & Informasi | Satu Data Daerah dengan standar metadata seragam | Pertukaran data otomatis via API antar-instansi |
| Keamanan Informasi | Perlindungan data pribadi & audit kerentanan berkala | Kepatuhan standar BSSN dan UU PDP |

### 3. Alur Sederhana Interoperabilitas Layanan

```text
Portal Warga (SSO) -> API Gateway Daerah -> Layanan Kependudukan / Perizinan / Pajak -> Log Audit Terpusat
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Sinergi antara analis kebijakan publik FISIP UNRI dan pengembang sistem informasi FMIPA/FT UNRI sangat penting dalam mendampingi pemerintah daerah di Riau menyusun Peta Rencana SPBE, arsitektur data, serta evaluasi indeks kepuasan masyarakat pengguna layanan digital.

> **Intisari Materi:** Keberhasilan SPBE diukur dari integrasi layanan yang memudahkan warga dan efisiensi proses bisnis birokrasi, bukan dari banyaknya jumlah aplikasi yang dibangun oleh masing-masing dinas.

## Referensi Singkat

1. Pemerintah Republik Indonesia. (2018). *Peraturan Presiden No. 95 Tahun 2018 tentang Sistem Pemerintahan Berbasis Elektronik*.
2. Cordella, A., & Tempini, N. (2015). *E-government and organizational change*. Government Information Quarterly.
MD,
    ],
];
