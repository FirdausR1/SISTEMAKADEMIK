<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensiSiswaTable extends Migration
{
    public function up()
    {
        Schema::create('absensi_siswa', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('tapel_id')->nullable();
            $table->date('tanggal');
            $table->unsignedBigInteger('kehadiran_id')->default(1);
            $table->unsignedBigInteger('scanned_by')->nullable();
            $table->timestamps();
            $table->unique(['siswa_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('absensi_siswa');
    }
}