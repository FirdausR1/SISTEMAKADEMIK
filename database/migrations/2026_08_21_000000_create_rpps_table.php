<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRppsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rpps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('guru_id')->nullable();
            $table->unsignedBigInteger('mapel_id')->nullable();
            $table->unsignedBigInteger('kelas_id')->nullable();
            $table->unsignedBigInteger('tapel_id')->nullable();
            $table->string('jenjang', 50)->default('SMA/MA');
            $table->string('kelas', 50)->nullable();
            $table->string('fase', 50)->nullable();
            $table->string('semester', 20)->default('Ganjil');
            $table->string('judul');
            $table->string('topik')->nullable();
            $table->string('alokasi_waktu')->nullable();
            $table->string('model_pembelajaran')->nullable();
            $table->string('tipe', 30)->default('ai_generated'); // ai_generated, manual, file_upload
            $table->longText('konten')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('status', 30)->default('Selesai');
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
        Schema::dropIfExists('rpps');
    }
}
