<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElearningTables extends Migration
{
    public function up()
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('guru_id');
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('mapel_id');
            $table->timestamps();
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file_path')->nullable();
            $table->dateTime('due_date');
            $table->unsignedBigInteger('guru_id');
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('mapel_id');
            $table->timestamps();
        });

        Schema::create('tugas_submission', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tugas_id');
            $table->unsignedBigInteger('siswa_id');
            $table->string('file_path');
            $table->text('catatan_siswa')->nullable();
            $table->integer('nilai')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->timestamps();
            $table->unique(['tugas_id', 'siswa_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tugas_submission');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materi');
    }
}
