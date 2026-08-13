<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsenEkskulsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('absen_ekskuls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ekstrakurikuler_id');
            $table->unsignedBigInteger('siswa_id');
            $table->date('tanggal');
            $table->string('status'); // Hadir, Izin, Sakit, Alpa
            $table->text('tanda_tangan')->nullable(); // path image atau text data:image/png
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
        Schema::dropIfExists('absen_ekskuls');
    }
}
