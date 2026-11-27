<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Room;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Seluruh 646 Akun NIS 2025-2026; NIS 12511079 sebagai Admin Tunggal)
        $this->call(StudentNisSeeder::class);

        // 2. Data Master Kategori Barang (Counter mulai dari 0)
        $categories = [
            ['name' => 'Botol Minum & Tumbler', 'description' => 'Corkcicle, Hydro Flask, Tupperware, kotak makan'],
            ['name' => 'Pakaian & Jaket', 'description' => 'Hoodie, jaket almamater, rompi, seragam olahraga'],
            ['name' => 'Alat Tulis & Buku', 'description' => 'Buku catatan, kalkulator scientific, tempat pensil'],
            ['name' => 'Elektronik & Aksesoris', 'description' => 'Jam tangan, TWS earphone, charger laptop, flashdisk'],
            ['name' => 'Dompet & Kartu Pelajar', 'description' => 'Dompet lipat, ID Card siswa, kartu e-money'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'lost_count' => 0,
                'found_count' => 0,
            ]);
        }

        // 3. Data Master Ruangan & Fasilitas Asli SMK Wikrama Kota Bogor (Counter mulai dari 0)
        $rooms = [
            ['Lapangan Utama / Area Olahraga', 'Area Terbuka Kampus'],
            ['Lab PPLG (Lab Komputer)', 'Gedung Utama'],
            ['Lab TJKT (Jaringan & Telekomunikasi)', 'Gedung Utama'],
            ['Lab Security Operation Center (SOC)', 'Lab Keamanan Siber TJKT'],
            ['Lab DKV (Desain Komunikasi Visual)', 'Area Lab Kreatif'],
            ['Ruang E-Commerce & Live Streaming', 'Area Pemasaran (PMN)'],
            ['Sentra Bisnis Wikrama (SBW)', 'Unit Produksi & Kuliner'],
            ['In Situ Hotel & Laundry Wikrama', 'Area Perhotelan (HTL)'],
            ['Ruang Mini Movie / Cinema', 'Area Multimedia'],
            ['Ruang Kelas Umum (Lt. 1–4)', 'Gedung Utama SMK Wikrama'],
            ['Perpustakaan Digital (Digital Library)', 'Gedung Utama'],
            ['Kantin Sehat Wikrama', 'Area Kantin Sekolah'],
            ['Masjid / Musholla Sekolah', 'Area Ibadah & Wudhu'],
            ['Ruang BK & Kesiswaan', 'Area Administrasi'],
            ['Ruang UKS', 'Area Kesehatan Sekolah'],
            ['Area Parkir & Pos Satpam', 'Gerbang Jl. Raya Wangun'],
        ];

        foreach ($rooms as [$roomName, $area]) {
            Room::create([
                'name' => $roomName,
                'description' => $area,
                'lost_count' => 0,
                'found_count' => 0,
            ]);
        }
    }
}
