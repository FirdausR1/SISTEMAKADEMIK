<?php

namespace App\Imports;

use App\Siswa;
use App\Kelas;
use App\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;

class SiswaImport implements ToModel
{
    protected $tapelId;

    public function __construct($tapelId)
    {
        $this->tapelId = $tapelId;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip header row
        if (!isset($row[0]) || strtolower(trim($row[0])) == 'nama' || strtolower(trim($row[0])) == 'nama siswa' || empty(trim($row[0]))) {
            return null;
        }

        $nama_siswa = trim($row[0]);
        $no_induk = trim($row[1] ?? '');
        $jk = strtoupper(trim($row[2] ?? 'L'));
        $nama_kelas = trim($row[3] ?? '');
        $email = isset($row[4]) && !empty(trim($row[4])) ? trim($row[4]) : ($no_induk . '@siswa.com');

        if (empty($no_induk)) {
            return null;
        }

        $kelas = Kelas::where('nama_kelas', $nama_kelas)->first();
        $kelas_id = $kelas ? $kelas->id : null;

        $foto = ($jk == 'P') ? 'uploads/siswa/50271431012020_female.jpg' : 'uploads/siswa/52471919042020_male.jpg';

        // Check if Siswa already exists
        $siswa = Siswa::where('no_induk', $no_induk)->first();
        if (!$siswa) {
            $siswa = Siswa::create([
                'nama_siswa' => $nama_siswa,
                'no_induk' => $no_induk,
                'nis' => $no_induk,
                'jk' => $jk,
                'foto' => $foto,
                'kelas_id' => $kelas_id,
                'tapel_id' => $this->tapelId,
            ]);
        } else {
            $siswa->update(['tapel_id' => $this->tapelId]);
        }

        // Check if User already exists
        $user = User::where('no_induk', $no_induk)->orWhere('email', $email)->first();
        if (!$user) {
            $firstName = strtolower(explode(' ', trim($nama_siswa))[0]);
            $firstNameClean = preg_replace('/[^a-z0-9]/', '', $firstName);
            $defaultPassword = $firstNameClean . $no_induk;

            User::create([
                'name' => $nama_siswa,
                'email' => $email,
                'password' => Hash::make($defaultPassword),
                'role' => 'Siswa',
                'no_induk' => $no_induk,
            ]);
        }

        return $siswa;
    }
}
