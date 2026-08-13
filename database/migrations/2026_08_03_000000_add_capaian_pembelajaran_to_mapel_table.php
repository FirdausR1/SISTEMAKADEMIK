<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCapaianPembelajaranToMapelTable extends Migration
{
    public function up()
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->text('capaian_pembelajaran')->nullable()->after('kelompok');
        });
    }

    public function down()
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->dropColumn('capaian_pembelajaran');
        });
    }
}
