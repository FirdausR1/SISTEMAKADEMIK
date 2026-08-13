<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Konseling;
use App\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use PDF;

class KonselingController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        if (!$guru || $guru->is_bk != 1) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke Modul BK.');
        }

        $konseling = Konseling::with('siswa', 'guru')->orderBy('tanggal', 'desc')->get();
        $siswa = Siswa::orderBy('nama_siswa')->get();

        return view('guru.bk.konseling.index', compact('konseling', 'siswa'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'topik' => 'required|string',
            'hasil_konseling' => 'required|string',
        ]);

        $guru = Guru::where('id_card', Auth::user()->id_card)->first();

        Konseling::create([
            'siswa_id' => $request->siswa_id,
            'guru_bk_id' => $guru->id,
            'tanggal' => $request->tanggal,
            'topik' => $request->topik,
            'hasil_konseling' => $request->hasil_konseling,
        ]);

        return redirect()->route('konseling.index')->with('success', 'Catatan konseling berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $konseling = Konseling::findOrFail($id);
        $siswa = Siswa::orderBy('nama_siswa')->get();
        return view('guru.bk.konseling.edit', compact('konseling', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'topik' => 'required|string',
            'hasil_konseling' => 'required|string',
        ]);

        $konseling = Konseling::findOrFail($id);
        $konseling->update([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'topik' => $request->topik,
            'hasil_konseling' => $request->hasil_konseling,
        ]);

        return redirect()->route('konseling.index')->with('success', 'Catatan konseling berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $konseling = Konseling::findOrFail($id);
        $konseling->delete();
        return redirect()->route('konseling.index')->with('success', 'Catatan konseling berhasil dihapus!');
    }

    public function cetakPdfMasal()
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        if (!$guru || $guru->is_bk != 1) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke Modul BK.');
        }

        $konseling = Konseling::with('siswa', 'guru')->orderBy('tanggal', 'desc')->get();
        $pdf = PDF::loadView('guru.bk.konseling.cetak_pdf_masal', compact('konseling', 'guru'));
        return $pdf->stream('laporan-konseling-masal.pdf');
    }

    public function cetakPdf($id)
    {
        $id = Crypt::decrypt($id);
        $konseling = Konseling::with('siswa.kelas', 'guru')->findOrFail($id);

        $pdf = PDF::loadView('guru.bk.konseling.cetak_pdf', compact('konseling'));
        return $pdf->stream('catatan-konseling-' . $konseling->siswa->nama_siswa . '.pdf');
    }
}
