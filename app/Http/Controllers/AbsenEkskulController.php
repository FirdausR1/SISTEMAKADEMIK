<?php

namespace App\Http\Controllers;

use App\AbsenEkskul;
use App\Ekstrakurikuler;
use App\Guru;
use App\SiswaEkskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class AbsenEkskulController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        $ekstrakurikuler = Ekstrakurikuler::where('guru_id', $guru->id)->get();
        return view('guru.ekskul.index', compact('ekstrakurikuler', 'guru'));
    }

    public function siswa($id)
    {
        $id = Crypt::decrypt($id);
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $siswaEkskul = SiswaEkskul::where('ekstrakurikuler_id', $id)->with('siswa')->get();
        $tanggal = date('Y-m-d');
        
        $absen = AbsenEkskul::where('ekstrakurikuler_id', $id)->where('tanggal', $tanggal)->get()->keyBy('siswa_id');

        return view('guru.ekskul.absen', compact('ekstrakurikuler', 'siswaEkskul', 'absen', 'tanggal'));
    }

    public function simpan(Request $request)
    {
        $this->validate($request, [
            'ekstrakurikuler_id' => 'required',
            'siswa_id' => 'required',
            'status' => 'required',
            'ttd' => 'nullable|string',
            'tanggal' => 'required|date'
        ]);

        $ttd_path = null;
        if ($request->ttd) {
            $ttd_path = $this->saveSignature($request->ttd);
        }

        $absen = AbsenEkskul::updateOrCreate(
            [
                'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
                'siswa_id' => $request->siswa_id,
                'tanggal' => $request->tanggal,
            ],
            [
                'status' => $request->status,
                'tanda_tangan' => $ttd_path,
            ]
        );

        return response()->json(['success' => 'Berhasil menyimpan absensi!']);
    }

    private function saveSignature($signature)
    {
        if (!$signature || !preg_match('/^data:image\/png;base64,(.+)$/', $signature, $matches)) {
            return null;
        }

        $image = base64_decode($matches[1], true);
        if ($image === false) {
            return null;
        }

        $filename = 'uploads/absen_ekskul/ttd_' . uniqid() . '.png';
        if (!file_exists(public_path('uploads/absen_ekskul'))) {
            mkdir(public_path('uploads/absen_ekskul'), 0777, true);
        }
        file_put_contents(public_path($filename), $image);
        return $filename;
    }
}
