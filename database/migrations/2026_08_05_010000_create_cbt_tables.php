<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCbtTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ujian', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('judul');
            $table->integer('mapel_id');
            $table->integer('kelas_id');
            $table->integer('guru_id');
            $table->enum('tipe', ['pg', 'isian', 'penugasan', 'campuran'])->default('campuran');
            $table->integer('durasi')->nullable(); // Menit
            $table->dateTime('tanggal_mulai')->nullable();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->text('instruksi')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamps();
        });

        Schema::create('soal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ujian_id');
            $table->integer('nomor_urut')->default(1);
            $table->enum('tipe', ['pilihan_ganda', 'isian', 'penugasan']);
            $table->text('pertanyaan');
            $table->string('gambar')->nullable();
            $table->integer('bobot')->default(1);
            $table->timestamps();

            $table->foreign('ujian_id')->references('id')->on('ujian')->onDelete('cascade');
        });

        Schema::create('pilihan_jawaban', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('soal_id');
            $table->string('kode', 5);
            $table->text('teks');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->foreign('soal_id')->references('id')->on('soal')->onDelete('cascade');
        });

        Schema::create('sesi_ujian', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ujian_id');
            $table->integer('siswa_id');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->enum('status', ['sedang', 'selesai'])->default('sedang');
            $table->decimal('total_nilai', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('ujian_id')->references('id')->on('ujian')->onDelete('cascade');
        });

        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('sesi_ujian_id');
            $table->unsignedBigInteger('soal_id');
            $table->unsignedBigInteger('pilihan_jawaban_id')->nullable();
            $table->text('jawaban_teks')->nullable();
            $table->string('file_jawaban')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('sesi_ujian_id')->references('id')->on('sesi_ujian')->onDelete('cascade');
            $table->foreign('soal_id')->references('id')->on('soal')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jawaban_siswa');
        Schema::dropIfExists('sesi_ujian');
        Schema::dropIfExists('pilihan_jawaban');
        Schema::dropIfExists('soal');
        Schema::dropIfExists('ujian');
    }
}
