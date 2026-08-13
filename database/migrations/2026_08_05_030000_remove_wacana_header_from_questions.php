<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RemoveWacanaHeaderFromQuestions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $soalList = DB::table('soal')->where('pertanyaan', 'like', '%TEKS WACANA LITERASI%')->get();
        foreach ($soalList as $s) {
            $updatedPertanyaan = preg_replace('/<h6 class="font-weight-bold text-info mb-2">.*?<\/h6>\s*/is', '', $s->pertanyaan);
            DB::table('soal')->where('id', $s->id)->update([
                'pertanyaan' => $updatedPertanyaan
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Reversing this is not strictly necessary or easily possible without original headers
    }
}
