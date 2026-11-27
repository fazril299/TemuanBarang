<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->unique()->constrained('reports')->cascadeOnDelete();
            $table->enum('action_type', ['disalurkan', 'dibuang', 'didonasikan']);
            $table->string('recipient_or_destination');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('loss_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('period_month', 7)->comment('Format YYYY-MM');
            $table->unsignedInteger('total_lost')->default(0);
            $table->unsignedInteger('total_found')->default(0);
            $table->unsignedInteger('total_unclaimed')->default(0);
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['category_id', 'room_id', 'period_month'], 'loss_analytics_unique_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loss_analytics');
        Schema::dropIfExists('disposals');
    }
};
