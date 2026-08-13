<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeKelompokInMapelTableAndMakePDeskripsiNullableInRapotTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE mapel MODIFY COLUMN kelompok VARCHAR(10) NOT NULL;");
        DB::statement("ALTER TABLE rapot MODIFY COLUMN p_deskripsi TEXT NULL;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE mapel MODIFY COLUMN kelompok ENUM('A', 'B', 'C') NOT NULL;");
        DB::statement("ALTER TABLE rapot MODIFY COLUMN p_deskripsi TEXT NOT NULL;");
    }
}
