<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDapodikFieldsToSiswaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nisn', 20)->nullable()->after('nis');
            $table->string('agama', 30)->nullable()->after('tgl_lahir');
            $table->text('alamat')->nullable()->after('agama');
            $table->string('nama_ayah', 50)->nullable()->after('alamat');
            $table->string('nama_ibu', 50)->nullable()->after('nama_ayah');
            $table->string('pekerjaan_ayah', 50)->nullable()->after('nama_ibu');
            $table->string('pekerjaan_ibu', 50)->nullable()->after('pekerjaan_ayah');
            $table->string('no_telp_ortu', 20)->nullable()->after('pekerjaan_ibu');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn([
                'nisn', 'agama', 'alamat', 'nama_ayah', 'nama_ibu', 
                'pekerjaan_ayah', 'pekerjaan_ibu', 'no_telp_ortu'
            ]);
        });
    }
}
