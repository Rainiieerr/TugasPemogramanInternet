<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('judul', 150);
            $table->string('kategori', 50);
            $table->string('gedung', 100);
            $table->string('ruangan', 100);
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('diterima'); // diterima | diproses | selesai
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
