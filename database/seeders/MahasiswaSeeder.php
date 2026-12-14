<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * @var list<array{nim: string, nama: string}>
     */
    private const DAFTAR = [
        ['nim' => '531424001', 'nama' => 'Ahmad Rizky Pratama'],
        ['nim' => '531424002', 'nama' => 'Bunga Citra Lestari'],
        ['nim' => '531424003', 'nama' => 'Dimas Arya Nugraha'],
        ['nim' => '531424004', 'nama' => 'Fitriani Salsabila'],
        ['nim' => '531424005', 'nama' => 'Hendra Wijaya Kusuma'],
        ['nim' => '531424006', 'nama' => 'Intan Permata Sari'],
        ['nim' => '531424007', 'nama' => 'Muhammad Fadel Ramadhan'],
        ['nim' => '531424008', 'nama' => 'Nabila Ayu Safitri'],
        ['nim' => '531424009', 'nama' => 'Nurhaliza Putri Maharani'],
        ['nim' => '531424010', 'nama' => 'Rafi Akbar Maulana'],
        ['nim' => '531424011', 'nama' => 'Salsabila Rahmadani'],
        ['nim' => '531424012', 'nama' => 'Tegar Prasetyo Wibowo'],
        ['nim' => '531424013', 'nama' => 'Ulfa Nur Aini'],
        ['nim' => '531424014', 'nama' => 'Vino Aditya Saputra'],
        ['nim' => '531424015', 'nama' => 'Wanda Kirana Dewi'],
        ['nim' => '531424016', 'nama' => 'Yoga Prasetya Utama'],
        ['nim' => '531424017', 'nama' => 'Zahra Amelia Putri'],
        ['nim' => '531424018', 'nama' => 'Ardi Kurniawan'],
        ['nim' => '531424019', 'nama' => 'Bella Anggraini'],
        ['nim' => '531424020', 'nama' => 'Candra Setiawan'],
        ['nim' => '531424021', 'nama' => 'Dewi Kartika Sari'],
        ['nim' => '531424022', 'nama' => 'Eko Purnomo'],
    ];

    public function run(): void
    {
        foreach (self::DAFTAR as $entri) {
            Mahasiswa::updateOrCreate(['nim' => $entri['nim']], $entri);
        }
    }
}
