<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilihan_prodi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_prodi', 150);
            $table->string('jenjang', 5);
            $table->timestamps();
        });

        Schema::create('pengajuan_pendaftaran', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pilihan_prodi_id')->constrained('pilihan_prodi')->restrictOnDelete();
            $table->string('nama');
            $table->string('asal_sekolah');
            $table->string('email');
            $table->string('no_hp', 20);
            $table->string('berkas')->nullable();
            $table->string('nama_berkas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pendaftaran');
        Schema::dropIfExists('pilihan_prodi');
    }
};
