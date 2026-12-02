<?php

namespace App\Enums;

enum PublicationCategory: string
{
    case CatatanKuliah = 'catatan_kuliah';
    case ModulPraktikum = 'modul_praktikum';
    case JurnalRingkas = 'jurnal_ringkas';
    case KaryaMahasiswa = 'karya_mahasiswa';

    public function label(): string
    {
        return match ($this) {
            self::CatatanKuliah => 'Catatan Kuliah',
            self::ModulPraktikum => 'Modul Praktikum',
            self::JurnalRingkas => 'Ringkasan Jurnal',
            self::KaryaMahasiswa => 'Karya Mahasiswa',
        };
    }
}
