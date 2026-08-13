<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMateriReadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materi_read', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('materi_id');
            $table->unsignedBigInteger('siswa_id');
            $table->timestamp('read_at')->useCurrent();
            $table->timestamps();

            $table->unique(['materi_id', 'siswa_id']);
            
            $table->foreign('materi_id')->references('id')->on('materi')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('materi_read');
    }
}
