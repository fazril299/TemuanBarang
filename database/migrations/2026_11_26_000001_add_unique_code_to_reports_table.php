<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('unique_code', 36)->nullable()->unique()->after('id');
        });

        DB::table('reports')->whereNull('unique_code')->orderBy('id')->each(function ($report) {
            DB::table('reports')
                ->where('id', $report->id)
                ->update(['unique_code' => (string) Str::uuid()]);
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropUnique(['unique_code']);
            $table->dropColumn('unique_code');
        });
    }
};
