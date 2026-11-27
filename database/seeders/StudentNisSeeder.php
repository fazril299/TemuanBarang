<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mendaftarkan seluruh 646 akun siswa berdasarkan daftar NIS dari folder Drive 2025-2026
 * langsung ke tabel `users` dengan format email `<NIS>@gmail.com` dan password `<NIS>`.
 * NIS `12511079` ditetapkan sebagai akun Admin Lost & Found.
 */
class StudentNisSeeder extends Seeder
{
    public const ADMIN_NIS = '12511079';

    public function run(): void
    {
        $jsonPath = database_path('data/nis_2025_2026.json');
        if (! file_exists($jsonPath)) {
            return;
        }

        $nisList = json_decode(file_get_contents($jsonPath), true);
        if (! is_array($nisList)) {
            return;
        }

        $now = now()->toDateTimeString();
        $cost = app()->environment('testing') ? 4 : 10;
        $existingEmails = DB::table('users')->pluck('email')->flip();
        $batch = [];

        foreach ($nisList as $nis) {
            $nis = trim((string) $nis);
            if ($nis === '') {
                continue;
            }

            $email = "{$nis}@gmail.com";
            if ($existingEmails->has($email)) {
                continue;
            }

            $isAdmin = $nis === self::ADMIN_NIS;

            $batch[] = [
                'nis' => $nis,
                'name' => $isAdmin ? "Admin {$nis}" : "Siswa {$nis}",
                'email' => $email,
                'password' => password_hash($nis, PASSWORD_BCRYPT, ['cost' => $cost]),
                'role' => $isAdmin ? 'admin' : 'user',
                'identity_label' => $isAdmin
                    ? "Admin Lost & Found • NIS {$nis}"
                    : "Siswa 2025-2026 • NIS {$nis}",
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 100) {
                DB::table('users')->insert($batch);
                $batch = [];
            }
        }

        if (! empty($batch)) {
            DB::table('users')->insert($batch);
        }
    }
}
