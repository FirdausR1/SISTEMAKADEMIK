<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimeColumnsToAbsensiSiswaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('absensi_siswa', function (Blueprint $table) {
            $table->time('jam_masuk')->nullable()->after('tanggal');
            $table->time('jam_pulang')->nullable();
            $table->enum('status_masuk', ['Tepat Waktu', 'Terlambat'])->nullable();
            $table->enum('status_pulang', ['Sesuai', 'Cepat'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('absensi_siswa', function (Blueprint $table) {
            $table->dropColumn(['jam_masuk', 'jam_pulang', 'status_masuk', 'status_pulang']);
        });
    }
}
