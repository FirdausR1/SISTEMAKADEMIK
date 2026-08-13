<?php

namespace App\Imports;

use App\Guru;
use App\Mapel;
use App\User;
use App\Nilai;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;

class GuruImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip header row
        if (!isset($row[0]) || strtolower(trim($row[0])) == 'nama' || strtolower(trim($row[0])) == 'nama guru' || empty(trim($row[0]))) {
            return null;
        }

        $nama_guru = trim($row[0]);
        $nip = trim($row[1] ?? '');
        $jk = strtoupper(trim($row[2] ?? 'L'));
        $nama_mapel = trim($row[3] ?? '');

        $mapel = Mapel::where('nama_mapel', $nama_mapel)->first();
        $mapel_id = $mapel ? $mapel->id : null;

        $max = Guru::max('id_card');
        $kodeNum = ($max ? intval($max) : 0) + 1;
        $id_card = sprintf("%05d", $kodeNum);

        $email = isset($row[4]) && !empty(trim($row[4])) ? trim($row[4]) : (($nip ?: $id_card) . '@guru.com');
        $foto = ($jk == 'P') ? 'uploads/guru/23171022042020_female.jpg' : 'uploads/guru/35251431012020_male.jpg';

        $guru = Guru::where('nip', $nip)->whereNotNull('nip')->first();
        if (!$guru) {
            $guru = Guru::create([
                'id_card' => $id_card,
                'nama_guru' => $nama_guru,
                'nip' => $nip,
                'jk' => $jk,
                'foto' => $foto,
                'mapel_id' => $mapel_id,
                'kode' => substr(strtoupper(str_replace(' ', '', $nama_guru)), 0, 3),
            ]);
        } else {
            $id_card = $guru->id_card;
        }

        $user = User::where('id_card', $id_card)->orWhere('email', $email)->first();
        if (!$user) {
            User::create([
                'name' => $nama_guru,
                'email' => $email,
                'password' => Hash::make($nip ?: $id_card),
                'role' => 'Guru',
                'id_card' => $id_card,
            ]);
        }

        Nilai::firstOrCreate(['guru_id' => $guru->id]);

        return $guru;
    }
}
