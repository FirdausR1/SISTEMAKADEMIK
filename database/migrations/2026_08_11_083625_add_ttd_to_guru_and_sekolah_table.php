<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTtdToGuruAndSekolahTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->string('ttd')->nullable()->after('foto');
        });

        Schema::table('sekolah', function (Blueprint $table) {
            $table->string('ttd')->nullable()->after('kepala_sekolah');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('ttd');
        });

        Schema::table('sekolah', function (Blueprint $table) {
            $table->dropColumn('ttd');
        });
    }
}
