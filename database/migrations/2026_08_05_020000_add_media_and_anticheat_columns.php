<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMediaAndAnticheatColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian', function (Blueprint $table) {
            $table->boolean('acak_soal')->default(false)->after('tipe');
            $table->boolean('acak_opsi')->default(false)->after('acak_soal');
            $table->boolean('tampil_nilai')->default(true)->after('acak_opsi');
        });

        DB::statement("ALTER TABLE soal MODIFY COLUMN tipe VARCHAR(30) NOT NULL;");

        Schema::table('soal', function (Blueprint $table) {
            $table->string('audio')->nullable()->after('gambar');
            $table->string('video')->nullable()->after('audio');
            $table->text('pembahasan')->nullable()->after('video');
        });

        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->integer('jumlah_pelanggaran')->default(0)->after('status');
            $table->boolean('is_terkunci')->default(false)->after('jumlah_pelanggaran');
            $table->integer('soal_terakhir')->default(1)->after('is_terkunci');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            $table->dropColumn(['jumlah_pelanggaran', 'is_terkunci', 'soal_terakhir']);
        });

        Schema::table('soal', function (Blueprint $table) {
            $table->dropColumn(['audio', 'video', 'pembahasan']);
        });

        Schema::table('ujian', function (Blueprint $table) {
            $table->dropColumn(['acak_soal', 'acak_opsi', 'tampil_nilai']);
        });
    }
}
