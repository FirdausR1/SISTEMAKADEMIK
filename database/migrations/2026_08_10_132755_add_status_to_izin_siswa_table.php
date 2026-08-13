<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToIzinSiswaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('izin_siswa', function (Blueprint $table) {
            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending')->after('keterangan');
            $table->unsignedBigInteger('approved_by')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('izin_siswa', function (Blueprint $table) {
            $table->dropColumn(['status', 'approved_by']);
        });
    }
}
