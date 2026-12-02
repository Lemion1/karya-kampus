<?php

use App\Enums\PublicationCategory;

return [
    // FKIP (2)
    [
        'email' => 'nurhayati.fkip@unri.test',
        'title' => 'Media Pembelajaran Matematika Interaktif Berbasis Gamifikasi untuk Siswa SMA',
        'category' => PublicationCategory::KaryaMahasiswa,
        'views' => 256,
        'days_ago' => 9,
        'topics' => ['Pendidikan Digital', 'UI/UX Design', 'Metodologi Penelitian'],
        'body' => <<<'MD'
## Pendahuluan & Konteks Akademik

Materi aljabar, fungsi kuadrat, dan trigonometri sering dianggap abstrak oleh siswa sekolah menengah atas. Penelitian pengembangan (*Research and Development*) di Fakultas Keguruan dan Ilmu Pendidikan (FKIP) Universitas Riau merancang media pembelajaran interaktif berbasis web dengan pendekatan **gamifikasi** untuk meningkatkan keterlibatan aktif dan ketuntasan belajar siswa.

## Pembahasan Utama

### 1. Prinsip Desain Instruksional & Gamifikasi

Gamifikasi tidak sekadar menambahkan lencana (*badge*) pada kuis, melainkan merancang alur tantangan bertahap yang selaras dengan tujuan pembelajaran (*learning outcomes*):

- **Scaffolding Bertahap:** Soal dimulai dari pemahaman konsep visual grafik sebelum melangkah ke soal pemecahan masalah kontekstual.
- **Umpan Balik Diagnostik Seketika:** Ketika siswa keliru memasukkan koefisien persamaan, sistem menyoroti langkah substitusi yang salah disertai petunjuk perbaikan.
- **Visualisasi Dinamis:** Penggeser (*slider*) parameter $a, b, c$ pada fungsi $f(x) = ax^2 + bx + c$ langsung mengubah bentuk parabola secara *real-time*.

### 2. Perbandingan Model Evaluasi Media Edukasi

| Aspek Penilaian | Metode Konvensional | Media Gamifikasi Interaktif |
|---|---|---|
| Kecepatan Umpan Balik | Menunggu koreksi guru (1–3 hari) | Seketika (*instant feedback*) |
| Visualisasi Grafik | Statis di papan tulis | Interaktif responsif di gawai siswa |
| Retensi Motivasi Belajar | Cenderung menurun pada latihan soal | Meningkat melalui sistem level & progres |

### 3. Alur Validasi Produk Model ADDIE

```text
Analysis (Kebutuhan Siswa) -> Design (Storyboard & UI) -> Development (Web App) -> Implementation (Uji Kelas) -> Evaluation (Pre-test & Post-test)
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Uji coba terbatas oleh mahasiswa Pendidikan Matematika FKIP UNRI pada beberapa SMA mitra di Pekanbaru menunjukkan peningkatan rata-rata nilai *post-test* dan ketuntasan belajar hingga 24% dibanding kelompok kontrol yang menggunakan modul cetak konvensional.

> **Intisari Materi:** Integrasi visualisasi konsep matematika dengan umpan balik diagnostik dan elemen gamifikasi mampu menjembatani pemahaman abstrak siswa sekaligus menumbuhkan kemandirian belajar.

## Referensi Singkat

1. Branch, R. M. (2009). *Instructional Design: The ADDIE Approach*. Springer.
2. Deterding, S., et al. (2011). *From game design elements to gamefulness: defining "gamification"*. MindTrek.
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
## Pendahuluan & Konteks Akademik

Kemampuan menulis artikel ilmiah berbahasa Inggris merupakan kompetensi kunci bagi mahasiswa FKIP dan seluruh fakultas di Universitas Riau menjelang penyusunan skripsi maupun publikasi jurnal terakreditasi. Salah satu tantangan terbesar penulis pemula adalah menghindari tingginya indeks kemiripan teks (*similarity index*) tanpa mengubah makna ilmiah dari sumber rujukan.

## Pembahasan Utama

### 1. Membedakan Parafrase Akademik vs Patchwriting

*Patchwriting* terjadi ketika penulis hanya mengganti beberapa kata dengan sinonim sambil mempertahankan struktur kalimat asli. Praktik ini tetap terdeteksi sebagai plagiarisme tidak disengaja. Parafrase yang benar menuntut pemahaman utuh atas gagasan sumber, lalu menuliskannya kembali dengan struktur sintaksis baru.

### 2. Teknik Praktis Parafrase Ilmiah

1. **Ubah Suara Kalimat (Active ↔ Passive):** Ubah fokus subjek penelitian sesuai penekanan argumen paragraf.
2. **Nominalisasi (*Nominalization*):** Ubah frasa kata kerja menjadi frasa kata benda agar terdengar lebih formal (*academic register*).
3. **Variasikan *Reporting Verbs*:** Gunakan kata kerja pelaporan yang presisi sesuai sikap penulis terhadap rujukan.

| *Reporting Verb* | Nuansa Akademik | Contoh Penggunaan |
|---|---|---|
| `demonstrates` / `reveals` | Menyajikan temuan empiris kuat | *Smith (2024) reveals that...* |
| `argues` / `contends` | Menyampaikan posisi argumen | *Rahman (2023) argues that...* |
| `suggests` / `indicates` | Kesimpulan bersifat indikatif/hati-hati | *The data indicates a positive trend...* |

### 3. Daftar Periksa Koherensi Abstrak

```text
[1] Background/Gap (1-2 kalimat) -> [2] Objective -> [3] Method -> [4] Key Findings -> [5] Implication
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Dalam klinik penulisan ilmiah mahasiswa FKIP UNRI, penerapan teknik baca–tutup sumber–tulis ulang–verifikasi sitasi terbukti mampu menurunkan skor kemiripan naskah mahasiswa dari di atas 35% menjadi di bawah 12% sebelum diajukan ke jurnal nasional maupun prosiding seminar internasional.

> **Intisari Materi:** Parafrase akademik yang beretika berfokus pada rekonstruksi gagasan dengan struktur kalimat sendiri, pemilihan *reporting verbs* yang tepat, serta pencantuman sitasi konsisten (APA/IEEE).

## Referensi Singkat

1. Bailey, S. (2018). *Academic Writing: A Handbook for International Students* (5th ed.). Routledge.
2. Swales, J. M., & Feak, C. B. (2012). *Academic Writing for Graduate Students*. University of Michigan Press.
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
## Pendahuluan & Konteks Akademik

Provinsi Riau memiliki hamparan lahan gambut tropika terluas di Pulau Sumatera. Secara alami, tanah gambut memiliki tingkat kemasaman tinggi (pH 3,2–4,5), kejenuhan basa rendah, serta defisiensi unsur hara mikro esensial seperti tembaga (Cu), seng (Zn), dan boron (B). Materi kuliah Agroteknologi Fakultas Pertanian Universitas Riau ini membahas strategi pengelolaan kesuburan lahan gambut **tanpa pembakaran** untuk mendukung budidaya hortikultura berkelanjutan.

## Pembahasan Utama

### 1. Mengapa Pembukaan Lahan Tanpa Bakar (PLTB) Wajib Diterapkan?

Meskipun pembakaran serasah sempat dianggap cara instan menaikkan pH permukaan tanah lewat abu, praktik ini merusak lapisan gambut produktif, melepaskan emisi karbon masif, dan memicu bencana kabut asap lintas batas.

### 2. Paket Teknologi Ameliorasi & Tata Air

| Komponen Teknologi | Tujuan Agronomis | Rekomendasi Aplikasi |
|---|---|---|
| Tata Air Mikro (*Water Management*) | Mencegah *irreversible drying* dan genangan | Pertahankan muka air tanah 40–60 cm |
| Pemberian Amelioran (Dolomit / Abu Sekam) | Meningkatkan pH tanah & suplai Ca, Mg | Target pH 5,5–6,0 sesuai komoditas |
| Pemupukan Berimbang + Hara Mikro | Mengatasi kahat N, P, K, Cu, Zn, B | Kombinasi kompos matang dan pupuk majemuk |

### 3. Prinsip Pengolahan Lahan Ringan

- Gunakan sistem guludan atau bedengan untuk tanaman cabai, nanas, dan sayuran daun agar zona perakaran memiliki aerasi baik.
- Terapkan mulsa organik dari sisa gulma yang dicacah untuk menjaga kelembapan tanah dan menekan erosi permukaan.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Di kebun percobaan Fakultas Pertanian UNRI dan wilayah sentra hortikultura seperti Rimbo Panjang (Kampar), budidaya nanas moris dan cabai merah di lahan gambut dengan kombinasi dolomit terukur serta pupuk organik cair menghasilkan panen stabil sekaligus menjaga kelestarian ekosistem rawa gambut.

> **Intisari Materi:** Produktivitas pertanian di lahan gambut Riau dapat dicapai secara berkelanjutan tanpa membakar lahan melalui pengendalian tata air mikro, aplikasi bahan amelioran, dan pemupukan hara mikro yang tepat.

## Referensi Singkat

1. Noor, M. (2010). *Lahan Gambut: Pengembangan, Konservasi, dan Perubahan Iklim*. Gadjah Mada University Press.
2. Balai Penelitian Tanah. *Panduan Pengelolaan Lahan Gambut Berkelanjutan*. Kementerian Pertanian RI.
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
## Pendahuluan & Konteks Akademik

Kabupaten Kepulauan Meranti di Provinsi Riau dikenal sebagai salah satu sentra produksi sagu (*Metroxylon sagu*) terbesar di Indonesia sekaligus komoditas pangan lokal yang sangat adaptif terhadap ekosistem rawa gambut. Meskipun potensi produksinya tinggi, mayoritas pengrajin masih menjual pati sagu basah atau tepung curah dengan margin keuntungan terbatas. Ringkasan kajian Agribisnis Fakultas Pertanian UNRI ini menganalisis struktur rantai pasok dan peningkatan nilai tambah (*value added*) menggunakan metode Hayami.

## Pembahasan Utama

### 1. Struktur Rantai Pasok Sagu Rakyat

Alur distribusi tradisional umumnya melibatkan empat pelaku utama: petani pemilik kebun rumbia, penebang/pengolah kilang sagu skala kecil, pedagang pengumpul antar-pulau, dan industri pangan di luar daerah. Panjangnya rantai perantara menyebabkan transmisi harga di tingkat petani sering tertahan.

### 2. Perbandingan Nilai Tambah Produk Turunan (Metode Hayami)

| Produk Sagu | Margin Keuntungan Relatif | Tantangan Utama Produksi |
|---|---|---|
| Pati Sagu Basah (Curah) | Rendah (basis komoditas) | Cepat mengalami fermentasi/asam jika tidak segera dikeringkan |
| Tepung Sagu Kering Higienis | Menengah (+20%–30%) | Membutuhkan mesin pengering mekanis saat musim hujan |
| Mie Sagu Instan & Beras Analog | Tinggi (+45%–60%) | Standarisasi kemasan, izin PIRT/BPOM, & distribusi ritel |

### 3. Strategi Penguatan Kelembagaan Agribisnis

- **Sentralisasi Pengeringan di Koperasi Tani:** Mengatasi ketergantungan pada penjemuran matahari guna menjaga warna putih cerah dan kadar air standar SNI.
- **Kemitraan Pemasaran Digital:** Memperluas pasar produk mie sagu dan kue bangkit sagu ke segmen ritel modern dan *e-commerce* nasional.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Kolaborasi riset antara Program Studi Agribisnis dan Teknologi Hasil Pertanian Fakultas Pertanian UNRI mendorong inovasi diversifikasi pangan berbasis sagu Meranti sebagai bagian dari ketahanan pangan daerah sekaligus peningkatan pendapatan rumah tangga petani pesisir Riau.

> **Intisari Materi:** Transformasi dari penjualan pati basah ke produk olahan siap konsumsi (mie sagu dan tepung higienis) memberikan lonjakan nilai tambah signifikan apabila didukung pengeringan mekanis dan penguatan koperasi petani.

## Referensi Singkat

1. Hayami, Y., et al. (1987). *Agricultural Marketing and Processing in Upland Java*. CGPRT Centre.
2. Bintoro, M. H., et al. (2018). *Sagu: Pangan Sehat Ramah Lingkungan*. IPB Press.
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
## Pendahuluan & Konteks Akademik

Ikan patin (*Pangasius* sp.) merupakan komoditas perikanan air tawar unggulan di Provinsi Riau, khususnya di sepanjang Daerah Aliran Sungai Kampar dan Siak. Dalam budidaya intensif, biaya pakan komersial mendominasi 60%–70% total biaya operasional, sementara sisa pakan dan feses ikan menghasilkan amonia ($\text{NH}_3$) yang beracun. Modul praktikum Fakultas Perikanan dan Kelautan (FPK) Universitas Riau ini membahas penerapan **teknologi bioflok** untuk mengolah limbah nitrogen menjadi pakan alami berprotein tinggi.

## Pembahasan Utama

### 1. Mekanisme Kerja Sistem Bioflok

Dengan menambahkan sumber karbon organik (seperti molase/tetes tebu) ke dalam air kolam beraerasi kuat, bakteri heterotrof akan mengasimilasi limbah amonia anorganik menjadi biomassa sel mikroba (*flok*) yang mengandung protein 25%–40% dan dapat dikonsumsi kembali oleh ikan patin.

### 2. Standar Pemantauan Kualitas Air Harian

| Parameter Air | Nilai Target Optimal | Alat Ukur Praktikum |
|---|---|---|
| Oksigen Terlarut (DO) | $\ge 4{,}0$ mg/L (aerasi 24 jam) | DO Meter Digital |
| Rasio Karbon : Nitrogen (C/N) | $12:1$ hingga $15:1$ | Perhitungan dosis molase |
| Derajat Keasaman (pH) | $6{,}5 - 8{,}0$ | pH Meter / Kertas Lakmus |
| Volume Flok | $10 - 25$ mL/L | Kerucut Imhoff (*Imhoff Cone*) |

### 3. Rumus Evaluasi Kinerja Budidaya

```text
FCR (Feed Conversion Ratio) = Total Pakan yang Diberikan (kg) / Pertambahan Bobot Total Ikan (kg)
Target Bioflok: Menekan FCR dari 1.5 - 1.6 menjadi 1.1 - 1.25 dengan Survival Rate >= 90%.
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada kolam percobaan FPK UNRI dan kelompok pembudidaya patin di Kabupaten Kampar, penggunaan sistem bioflok dalam kolam terpal bundar terbukti menghemat penggunaan air hingga 80% (minim pergantian air) sekaligus menurunkan *Feed Conversion Ratio* sehingga margin keuntungan pembudidaya meningkat signifikan.

> **Intisari Materi:** Kunci keberhasilan sistem bioflok terletak pada menjaga suplai oksigen terlarut dan rasio C/N yang seimbang agar bakteri heterotrof terus aktif mengubah limbah amonia menjadi flok nutrisi yang aman bagi ikan.

## Referensi Singkat

1. Avnimelech, Y. (2015). *Biofloc Technology: A Practical Guide Book* (3rd ed.). World Aquaculture Society.
2. Crab, R., et al. (2012). *Biofloc technology in aquaculture: Beneficial effects and future challenges*. Aquaculture.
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
## Pendahuluan & Konteks Akademik

Ekosistem hutan mangrove di pesisir timur Provinsi Riau—meliputi Dumai, Bengkalis, Kepulauan Meranti, dan Indragiri Hilir—berperan krusial sebagai pelindung alami garis pantai dari abrasi, penyerap karbon biru (*blue carbon*), serta daerah asuhan (*nursery ground*) bagi udang dan kepiting bakau. Karya mahasiswa Jurusan Ilmu Kelautan FPK Universitas Riau ini memanfaatkan penginderaan jauh citra satelit **Sentinel-2** untuk memetakan perubahan tutupan mangrove secara cepat dan berbiaya efisien.

## Pembahasan Utama

### 1. Alur Pengolahan Data Penginderaan Jauh

1. **Akuisisi & Pra-pemrosesan:** Mengunduh citra Sentinel-2 Level-2A (terkoreksi atmosfer) dengan tutupan awan $< 10\%$ pada kondisi pasang surut terendah.
2. **Perhitungan Indeks Spektral:** Mengombinasikan kanal spektral *Near-Infrared* (B8), *Red* (B4), dan *Green* (B3) untuk memisahkan vegetasi mangrove dari badan air maupun daratan terbuka.
3. **Klasifikasi Terbimbing (*Supervised Classification*):** Menggunakan algoritma *Random Forest* berdasarkan sampel titik pelatihan (*training area*).
4. **Uji Akurasi (*Confusion Matrix*):** Menghitung *Overall Accuracy* dan koefisien Kappa terhadap titik survei lapangan GPS.

### 2. Indeks Vegetasi yang Digunakan

| Indeks | Formula Spektral (Sentinel-2) | Fungsi Pemisahan |
|---|---|---|
| **NDVI** | $(B8 - B4) / (B8 + B4)$ | Mengidentifikasi tingkat kerapatan tajuk vegetasi |
| **MNDWI** | $(B3 - B11) / (B3 + B11)$ | Memisahkan badan air laut/sungai dari daratan pesisir |
| **CMRI** | $\text{NDVI} - \text{NDWI}$ | Mempertajam batas ekosistem mangrove di zona pasang surut |

### 3. Cuplikan Perhitungan Indeks di Google Earth Engine

```javascript
var ndvi = image.normalizedDifference(['B8', 'B4']).rename('NDVI');
var mndwi = image.normalizedDifference(['B3', 'B11']).rename('MNDWI');
var mangroveMask = ndvi.gt(0.35).and(mndwi.lt(0.0));
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Hasil pemetaan spasial mahasiswa Ilmu Kelautan FPK UNRI di kawasan pesisir Dumai dan Pulau Bengkalis membantu mengidentifikasi zona abrasi kritis yang memerlukan penanaman kembali *Rhizophora* sp. serta pemecah gelombang alami berbasis masyarakat.

> **Intisari Materi:** Integrasi citra satelit Sentinel-2 dengan indeks vegetasi NDVI/MNDWI dan validasi lapangan GPS memungkinkan pemantauan berkala luas hutan mangrove pesisir Riau secara akurat dan hemat biaya.

## Referensi Singkat

1. Jensen, J. R. (2016). *Introductory Digital Image Processing: A Remote Sensing Perspective*. Pearson.
2. Kauffman, J. B., & Donato, D. C. (2012). *Protocols for the measurement, monitoring and reporting of structure, biomass and carbon stocks in mangrove forests*. CIFOR.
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
## Pendahuluan & Konteks Akademik

Sebagai daerah beriklim tropis dengan pola curah hujan tinggi yang berselang dengan cuaca panas, Kota Pekanbaru memiliki tingkat kerentanan endemis terhadap **Demam Berdarah Dengue (DBD)** yang ditularkan oleh nyamuk *Aedes aegypti*. Lingkungan kampus, asrama mahasiswa, dan kawasan rumah kos di sekitar Panam memerlukan surveilans vektor yang konsisten. Catatan kuliah Kesehatan Masyarakat Fakultas Kedokteran (FK) Universitas Riau ini mengulas strategi pencegahan berbasis **Pemberantasan Sarang Nyamuk (PSN) 3M Plus**.

## Pembahasan Utama

### 1. Mengapa PSN 3M Plus Lebih Efektif dari Fogging?

Pengasapan (*fogging*) hanya membunuh nyamuk dewasa yang sedang terbang dan berisiko memicu resistensi insektisida apabila dilakukan berlebihan, sementara jentik dan telur nyamuk di penampungan air tetap menetas beberapa hari kemudian. Memutus siklus hidup nyamuk pada fase akuatik (telur dan larva) adalah langkah paling efektif.

### 2. Komponen Praktis Gerakan 3M Plus

| Langkah | Tindakan Spesifik | Target Lokasi di Kampus/Kos |
|---|---|---|
| **Menguras** | Menyikat dinding wadah untuk melepas telur nyamuk | Bak mandi, penampungan dispenser, tatakan pot |
| **Menutup** | Menutup rapat seluruh tempat penyimpanan air bersih | Toren air, ember penampungan, gentong |
| **Mendaur Ulang** | Mengelola/membuang barang bekas penampung hujan | Botol plastik, kaleng, ban bekas di halaman |
| **Plus** | Kelambu, lotion anti-nyamuk, ikan pemakan jentik, larvasida | Kolam taman fakultas & kamar kos |

### 3. Pengenalan Dini Tanda Bahaya (*Warning Signs*) DBD

- Demam tinggi mendadak 2–7 hari disertai nyeri kepala hebat, nyeri belakang mata (*retro-orbital*), serta nyeri otot/sendi.
- Tanda bahaya fase kritis (hari ke-3 hingga ke-5): nyeri perut hebat, muntah terus-menerus, perdarahan mukosa (gusi/mimisan), dan rasa lemas ekstrem—segera rujuk ke fasilitas kesehatan.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Melalui gerakan **Satu Rumah/Kamar Kos Satu Jumantik** yang diinisiasi mahasiswa FK UNRI bersama puskesmas sekitar Kecamatan Binawidya, pemeriksaan rutin penampungan air dispenser dan talang air gedung perkuliahan terbukti menekan angka bebas jentik (ABJ) di atas target nasional 95%.

> **Intisari Materi:** Pencegahan DBD yang berkelanjutan bertumpu pada kedisiplinan PSN 3M Plus setiap minggu untuk memusnahkan tempat perindukan *Aedes aegypti*, disertai kewaspadaan terhadap tanda bahaya fase kritis demam.

## Referensi Singkat

1. Kementerian Kesehatan RI. (2023). *Pedoman Pencegahan dan Pengendalian Demam Berdarah Dengue di Indonesia*.
2. World Health Organization (WHO). *Dengue: Guidelines for Diagnosis, Treatment, Prevention and Control*.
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
## Pendahuluan & Konteks Akademik

Lebih dari 60% penyakit menular pada manusia dan sekitar 75% penyakit infeksi baru (*emerging infectious diseases*) bersumber dari hewan (*zoonosis*). Perubahan tata guna lahan, interaksi manusia dengan satwa liar di perbatasan hutan, serta kepadatan peternakan meningkatkan risiko limpahan patogen (*spillover*). Ringkasan jurnal Fakultas Kedokteran Universitas Riau ini mengulas kerangka **One Health** sebagai pendekatan kolaboratif lintas disiplin ilmu.

## Pembahasan Utama

### 1. Tiga Sektor Terpadu dalam Konsep One Health

Pendekatan *One Health* memandang bahwa kesehatan manusia (*human health*), kesehatan hewan (*animal health*), dan kesehatan lingkungan/ekosistem (*environmental health*) saling bergantung satu sama lain dan tidak dapat ditangani secara sektoral terpisah.

### 2. Pilar Aksi Pengendalian Zoonosis & Resistensi Antimikroba

| Pilar Strategis | Fokus Intervensi | Contoh Kolaborasi Lintas Profesi |
|---|---|---|
| **Surveilans Terpadu** | Berbagi data kasus dini antar-sektor | Dokter, dokter hewan, & epidemiolog lapangan |
| **Pengendalian AMR** | Pembatasan antibiotik irasional di klinik & ternak | Farmasi klinis, medis, & peternakan |
| **Keamanan Pangan** | Higiene rantai pasok produk asal hewan | Dinas kesehatan, karantina, & masyarakat |

### 3. Siklus Deteksi & Respons Dini

```text
Pemantauan Kesehatan Satwa & Ternak -> Deteksi Dini Laboratorium Terpadu -> Respons Medis & Karantina Cepat -> Edukasi Komunitas
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Sebagai provinsi dengan bentang hutan tropis, lahan basah, serta koridor satwa liar yang luas, mahasiswa Kedokteran dan Kedokteran Hewan UNRI memiliki peluang riset strategis dalam surveilans penyakit tular vektor maupun edukasi higiene peternakan rakyat guna mencegah penularan zoonosis di wilayah pedesaan Riau.

> **Intisari Materi:** *One Health* menyatukan keahlian medis manusia, kedokteran hewan, dan ilmu lingkungan dalam satu sistem surveilans dan pencegahan terpadu untuk mendeteksi serta mengendalikan ancaman wabah zoonosis sejak di hulu.

## Referensi Singkat

1. WHO, FAO, WOAH, & UNEP. (2022). *One Health Joint Plan of Action (2022–2026)*.
2. Mackenzie, J. S., & Jeggo, M. (2019). *The One Health Approach—Why Is It So Important?* Tropical Medicine and Infectious Disease.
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
## Pendahuluan & Konteks Akademik

Disahkannya **Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP)** membawa konsekuensi hukum langsung bagi seluruh penyelenggara sistem elektronik, termasuk perguruan tinggi dan portal akademik mahasiswa. Catatan kuliah Hukum Siber Fakultas Hukum Universitas Riau ini membedah kewajiban hukum pengelola sistem informasi dalam memproses data civitas akademika secara sah dan aman.

## Pembahasan Utama

### 1. Klasifikasi Data Pribadi dalam UU PDP

- **Data Pribadi Bersifat Umum:** Nama lengkap, jenis kelamin, kewarganegaraan, agama, serta data yang dikombinasikan untuk mengidentifikasi seseorang (email kampus, nomor telepon).
- **Data Pribadi Bersifat Spesifik:** Data kesehatan, biometrik, genetika, catatan kejahatan, data anak, serta data keuangan pribadi yang menuntut standar keamanan lebih ketat.

### 2. Kewajiban Pengendali Data & Penerapan Teknisnya

| Prinsip UU PDP | Makna Hukum | Implementasi Teknis di Aplikasi Web |
|---|---|---|
| **Minimalisasi Data** | Kumpulkan hanya data yang relevan dengan tujuan | Hanya meminta `name`, `email`, `phone`, `faculty` yang diperlukan |
| **Keamanan Pemrosesan** | Lindungi dari akses tidak sah & kebocoran | Proteksi file privat via `Signed URL` & kontrol akses *Policy/RBAC* |
| **Pembatasan Retensi** | Hapus data yang habis masa manfaatnya | Penjadwalan *pruning* log aktivitas (`logs:prune --days=30`) |
| **Hak Subjek Data** | Hak mengakses, memperbaiki, & menarik persetujuan | Fitur edit profil mandiri & penghapusan konten |

### 3. Sanksi Administratif & Pidana Ringkas

Pengendali data yang lalai menjaga kerahasiaan data pribadi dapat dikenai sanksi administratif berupa peringatan tertulis, penghentian sementara pemrosesan, hingga denda administratif paling tinggi 2% dari pendapatan tahunan, serta sanksi pidana bagi penyalahgunaan data secara melawan hukum.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada pengembangan aplikasi berbasis kampus di Universitas Riau seperti **KaryaKampus**, kolaborasi antara perspektif hukum (FH) dan rekayasa perangkat lunak (FMIPA/FT) diwujudkan melalui pemisahan penyimpanan dokumen privat di disk `local`, penyediaan halaman Kebijakan Privasi (`/privacy`), serta pencatatan log teraudit yang dibersihkan berkala.

> **Intisari Materi:** Kepatuhan terhadap UU PDP menuntut pengelola platform kampus menerapkan prinsip *privacy by design*—meminimalkan pengumpulan data, mengenkripsi akses dokumen privat, dan menjamin hak kontrol pengguna atas datanya.

## Referensi Singkat

1. Republik Indonesia. (2022). *Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi*.
2. Rosadi, S. D. (2023). *Pembahasan UU Pelindungan Data Pribadi (UU PDP)*. Sinar Grafika.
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
## Pendahuluan & Konteks Akademik

Daerah Aliran Sungai (DAS) utama di Riau seperti Sungai Siak, Sungai Kampar, dan Sungai Indragiri menghadapi tekanan pencemaran limbah domestik maupun industri. Dalam sistem hukum lingkungan Indonesia (UU No. 32 Tahun 2009 tentang PPLH sebagaimana diubah dalam UU Cipta Kerja), **penegakan hukum administrasi** diposisikan sebagai instrumen utama (*primum remedium*) sebelum menempuh jalur pidana (*ultimum remedium*).

## Pembahasan Utama

### 1. Jenis Sanksi Administratif Lingkungan

1. **Teguran Tertulis:** Diberikan atas pelanggaran administratif ringan yang tidak langsung menimbulkan kerusakan ekologis serius.
2. **Paksaan Pemerintah (*Bestuursdwang*):** Perintah tegas menghentikan pelanggaran, menutup saluran pembuangan ilegal, atau mewajibkan pemulihan mutu air dalam tenggat tertentu.
3. **Denda Administratif:** Pengenaan beban finansial atas keterlambatan pelaksanaan paksaan pemerintah atau pelanggaran baku mutu.
4. **Pembekuan hingga Pencabutan Perizinan Berusaha:** Langkah akhir apabila pelaku usaha tetap membandel.

### 2. Perbandingan Jalur Penegakan Hukum Lingkungan

| Jalur Hukum | Tujuan Utama | Kecepatan Pemulihan Sungai |
|---|---|---|
| **Hukum Administrasi** | Menghentikan pencemaran & mewajibkan pemulihan segera | Cepat (tanpa menunggu putusan pengadilan pidana) |
| **Hukum Perdata** | Ganti rugi masyarakat terdampak & biaya pemulihan | Menengah (gugatan perwakilan kelompok/*class action*) |
| **Hukum Pidana** | Efek jera & penghukuman pelaku pelanggaran berat | Lambat (*ultimum remedium*) |

### 3. Asas Kunci dalam Pertimbangan Hukum

- **Polluter Pays Principle:** Pihak pencemar wajib menanggung seluruh biaya pencegahan dan pemulihan kerusakan lingkungan.
- **Precautionary Principle:** Ketidakpastian ilmiah mutlak tidak boleh dijadikan alasan menunda tindakan pencegahan kerusakan lingkungan serius.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Kajian mahasiswa Fakultas Hukum UNRI menyoroti bahwa efektivitas sanksi administratif di wilayah DAS Siak sangat bergantung pada konsistensi pengawasan berkala oleh Pejabat Pengawas Lingkungan Hidup Daerah (PPLHD) serta keterbukaan hasil uji laboratorium baku mutu air limbah kepada publik.

> **Intisari Materi:** Sanksi administratif—terutama paksaan pemerintah—merupakan instrumen hukum paling responsif untuk segera menghentikan pencemaran sungai dan memaksa pelaku usaha memulihkan kualitas lingkungan.

## Referensi Singkat

1. Republik Indonesia. (2009). *Undang-Undang Nomor 32 Tahun 2009 tentang Perlindungan dan Pengelolaan Lingkungan Hidup*.
2. Wibisana, A. G. (2017). *Penegakan Hukum Lingkungan Melalui Pertanggungjawaban Perdata & Administrasi*. Badan Penerbit FH UI.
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
## Pendahuluan & Konteks Akademik

Hipertensi kerap disebut sebagai *silent killer* karena sering berlangsung tanpa gejala khas namun menjadi faktor risiko utama stroke, penyakit jantung koroner, dan gagal ginjal pada kelompok lanjut usia (lansia). Modul praktikum Keperawatan Komunitas Fakultas Keperawatan (FKp) Universitas Riau ini disusun sebagai panduan mahasiswa profesi dan S1 saat melaksanakan praktik lapangan di posyandu lansia binaan.

## Pembahasan Utama

### 1. Prosedur Pengkajian Tekanan Darah Terstandar

Untuk memperoleh hasil pengukuran yang akurat dan menghindari *false positive*:

- Pastikan lansia duduk tenang bersandar dengan kaki menapak lantai minimal 5 menit sebelum pengukuran, tidak merokok atau minum kopi 30 menit sebelumnya.
- Letakkan manset dengan ukuran sesuai lingkar lengan pada posisi sejajar jantung.
- Lakukan pengukuran ulang selang 1–2 menit apabila hasil awal $\ge 140/90\text{ mmHg}$.

### 2. Intervensi Keperawatan Komunitas (Pendekatan Non-Farmakologis & Kepatuhan)

| Intervensi Keperawatan | Target Perilaku | Indikator Evaluasi (4 Minggu) |
|---|---|---|
| **Edukasi Diet DASH** | Mengurangi garam $< 5\text{ g/hari}$ (1 sdt), perbanyak sayur & buah | Lansia mampu menyebutkan makanan tinggi natrium yang dihindari |
| **Senam Hipertensi Lansia** | Aktivitas fisik ringan–sedang 30 menit, 3x/minggu | Kehadiran rutin di kegiatan posyandu lansia |
| **Pemantauan Minum Obat** | Tidak menghentikan obat antihipertensi tanpa izin dokter | Skor kepatuhan minum obat meningkat |

### 3. Format Ringkas Diagnosa Keperawatan Komunitas (SDKI)

```text
Diagnosa: Pemeliharaan Kesehatan Tidak Efektif berhubungan dengan ketidakmampuan mengatasi masalah (kurangnya pemahaman kontrol hipertensi).
Luaran (SLKI): Perilaku menjaga kesehatan meningkat, rata-rata TD sistolik/diastolik terkendali.
```

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Kegiatan praktik keperawatan komunitas mahasiswa FKp UNRI di wilayah kerja Puskesmas Simpang Baru, Pekanbaru menunjukkan bahwa pelibatan anggota keluarga sebagai pengawas minum obat (*family caregiver*) berpadu dengan senam lansia mingguan mampu menurunkan tekanan darah sistolik peserta rata-rata 10–15 mmHg dalam satu bulan pendampingan.

> **Intisari Materi:** Pengendalian hipertensi pada lansia di komunitas membutuhkan kombinasi pengukuran tekanan darah terstandar, edukasi diet rendah natrium (DASH), aktivitas fisik teratur, serta dukungan keluarga agar kepatuhan terapi tetap terjaga.

## Referensi Singkat

1. Persatuan Perawat Nasional Indonesia (PPNI). (2018). *Standar Diagnosis, Intervensi, dan Luaran Keperawatan Indonesia (SDKI, SIKI, SLKI)*.
2. Kemenkes RI. *Pedoman Pengelolaan Hipertensi pada Layanan Kesehatan Primer*.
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
## Pendahuluan & Konteks Akademik

Dalam praktik keperawatan klinis di rumah sakit, interaksi antara perawat dan pasien bukan sekadar percakapan sosial biasa, melainkan **komunikasi terapeutik** yang direncanakan secara sadar untuk membangun rasa aman, menurunkan kecemasan, dan mendukung proses pemulihan pasien. Materi ini merupakan bagian fundamental dari mata kuliah Komunikasi dalam Keperawatan di Fakultas Keperawatan Universitas Riau.

## Pembahasan Utama

### 1. Sikap Non-Verbal Terapeutik (Akronim SOLER)

- **S (*Sit squarely*):** Posisikan tubuh menghadap pasien untuk menunjukkan perhatian penuh.
- **O (*Open posture*):** Pertahankan postur terbuka (tidak menyilangkan tangan/kaki secara defensif).
- **L (*Lean toward*):** Condongkan tubuh sedikit ke arah pasien sebagai tanda empati dan ketertarikan mendengar.
- **E (*Eye contact*):** Jaga kontak mata yang wajar dan hangat sesuai norma budaya pasien.
- **R (*Relax*):** Bersikap tenang dan tidak terburu-buru agar pasien merasa nyaman bercerita.

### 2. Empat Fase Komunikasi Terapeutik

| Fase Komunikasi | Tujuan Klinis Utama | Contoh Kalimat Terapeutik |
|---|---|---|
| **1. Pra-interaksi** | Mengevaluasi kesiapan diri & membaca rekam medis | *(Persiapan internal perawat sebelum menemui pasien)* |
| **2. Orientasi** | Memperkenalkan diri, membina *trust*, & kontrak waktu | *"Selamat pagi Pak, saya Ns. Lia. Saya akan memeriksa kondisi Bapak sekitar 10 menit."* |
| **3. Kerja** | Menggali keluhan & memberi edukasi/tindakan | *"Bisa Bapak ceritakan di bagian mana nyeri terasa paling berat?"* |
| **4. Terminasi** | Evaluasi respons pasien & rencana tindak lanjut | *"Setelah kompres hangat tadi, bagaimana perasaan Bapak sekarang?"* |

### 3. Hambatan yang Harus Dihindari

Hindari memberikan jaminan palsu (*"Pasti besok langsung sembuh total"*), menghakimi pilihan pasien, atau memotong pembicaraan saat pasien sedang mengekspresikan ketakutannya terhadap prosedur medis.

## Studi Kasus / Penerapan di Lingkungan UNRI & Riau

Pada latihan *Objective Structured Clinical Examination* (OSCE) di Laboratorium Keperawatan FKp UNRI dan praktik klinik di RSUD Arifin Achmad Pekanbaru, penerapan teknik refleksi perasaan dan pertanyaan terbuka terbukti membantu pasien rawat inap lebih kooperatif dalam menjalani terapi keperawatan.

> **Intisari Materi:** Komunikasi terapeutik memadukan sikap empatik non-verbal (SOLER) dan tahapan terstruktur (Pra-interaksi, Orientasi, Kerja, Terminasi) untuk menjadikan hubungan perawat–pasien sebagai bagian dari terapi pemulihan.

## Referensi Singkat

1. Stuart, G. W. (2013). *Principles and Practice of Psychiatric Nursing* (10th ed.). Elsevier.
2. Potter, P. A., & Perry, A. G. (2021). *Fundamentals of Nursing* (10th ed.). Elsevier.
MD,
    ],
];
