<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrestasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('siswa_id');
            $table->string('nama_prestasi');
            $table->enum('tingkat', ['Sekolah', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional']);
            $table->string('juara');
            $table->date('tanggal');
            $table->string('penyelenggara')->nullable();
            $table->string('bukti_sertifikat')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prestasi');
    }
}
