<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penera_tugas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surat_tugas_id')
                ->constrained('surat_tugas')
                ->onDelete('cascade');

            $table->string('nama_penera', 100);
            $table->string('nip', 50)->nullable();
            $table->text('catatan')->nullable();

            /**
             * ===============================
             *  TABEL YANG DIPAKAI DI VIEW:
             *  realisasi_bX_n  dan  realisasi_bX_l
             * ===============================
             */
            for ($i = 1; $i <= 10; $i++) {
                $table->string("realisasi_b{$i}_n")->nullable();
                $table->string("realisasi_b{$i}_l")->nullable();
            }

            /**
             * ===============================
             *  REALISASI TANGGAL B1–B10
             * ===============================
             */
            for ($i = 1; $i <= 10; $i++) {
                $table->date("realisasi_tgl_b{$i}")->nullable();
            }

            /**
             * ===============================
             *  DATA UMUM REALISASI
             * ===============================
             */
            $table->string('realisasi_jam_orang')->nullable();
            $table->date('realisasi_mulai')->nullable();
            $table->date('realisasi_selesai')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penera_tugas');
    }
};
