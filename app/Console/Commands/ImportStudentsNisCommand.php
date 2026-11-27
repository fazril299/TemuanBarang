<?php

namespace App\Console\Commands;

use Database\Seeders\StudentNisSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportStudentsNisCommand extends Command
{
    protected $signature = 'app:import-students-nis';

    protected $description = 'Mendaftarkan seluruh akun siswa dari dataset NIS 2025-2026 langsung ke tabel users';

    public function handle(StudentNisSeeder $seeder): int
    {
        $this->info('Memulai pendaftaran seluruh akun siswa NIS ke database...');
        $seeder->run();

        $totalStudents = DB::table('users')->whereNotNull('nis')->count();
        $this->info("Selesai! Total akun siswa ber-NIS terdaftar di database: {$totalStudents}");

        return self::SUCCESS;
    }
}
