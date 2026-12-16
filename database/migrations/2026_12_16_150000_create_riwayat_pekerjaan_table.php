<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_pekerjaan')) {
            Schema::create('riwayat_pekerjaan', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('alumni_id')->index();
                $table->string('status_kerja', 50)->default('bekerja');
                $table->string('tempat_kerja', 180);
                $table->string('jabatan', 150)->nullable();
                $table->string('tahun_mulai', 20)->nullable();
                $table->string('tahun_selesai', 20)->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pekerjaan');
    }
};