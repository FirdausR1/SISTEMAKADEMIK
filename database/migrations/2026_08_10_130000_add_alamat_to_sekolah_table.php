<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAlamatToSekolahTable extends Migration
{
    public function up()
    {
        Schema::table('sekolah', function (Blueprint $table) {
            $table->text('alamat')->nullable();
        });
    }

    public function down()
    {
        Schema::table('sekolah', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }
}
