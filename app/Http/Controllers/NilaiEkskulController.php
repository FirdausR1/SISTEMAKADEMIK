<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Kelas;
use App\SiswaEkskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class NilaiEkskulController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        // Cek apakah guru ini wali kelas
        $kelas = Kelas::where('guru_id', $guru->id)->first();
        if (!$kelas) {
            return redirect()->back()->with('error', 'Anda bukan Wali Kelas.');
        }

        // Ambil data ekskul yang diikuti siswa di kelas ini
        $siswaEkskul = SiswaEkskul::with('siswa', 'ekstrakurikuler')
            ->whereHas('siswa', function($q) use ($kelas) {
                $q->where('kelas_id', $kelas->id);
            })->get();

        return view('guru.ekskul.nilai', compact('siswaEkskul', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'predikat' => 'required|in:A,B,C,D',
            'keterangan' => 'nullable|string'
        ]);

        $se = SiswaEkskul::findOrFail($id);
        $se->update([
            'predikat' => $request->predikat,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->back()->with('success', 'Nilai Ekstrakurikuler berhasil disimpan!');
    }
}
