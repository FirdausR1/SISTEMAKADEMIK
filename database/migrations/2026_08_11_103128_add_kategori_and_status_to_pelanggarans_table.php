<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKategoriAndStatusToPelanggaransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->enum('kategori', ['Ringan', 'Sedang', 'Berat'])->default('Ringan')->after('jenis_pelanggaran');
            $table->enum('status_penyelesaian', ['Belum Selesai', 'Selesai'])->default('Belum Selesai')->after('tindak_lanjut');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'status_penyelesaian']);
        });
    }
}
