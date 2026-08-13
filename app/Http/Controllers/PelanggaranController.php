<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Pelanggaran;
use App\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Sekolah;
use PDF;

class PelanggaranController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        // Cek apakah guru adalah BK
        if (!$guru || $guru->is_bk != 1) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke Modul BK.');
        }

        $pelanggaran = Pelanggaran::with('siswa', 'guru')->orderBy('tanggal', 'desc')->get();
        $siswa = Siswa::orderBy('nama_siswa')->get();

        return view('guru.bk.pelanggaran.index', compact('pelanggaran', 'siswa'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'jenis_pelanggaran' => 'required|string',
            'kategori' => 'required|in:Ringan,Sedang,Berat',
            'poin' => 'required|integer',
            'tindak_lanjut' => 'nullable|string',
            'status_penyelesaian' => 'required|in:Belum Selesai,Selesai',
        ]);

        $guru = Guru::where('id_card', Auth::user()->id_card)->first();

        Pelanggaran::create([
            'siswa_id' => $request->siswa_id,
            'dilaporkan_oleh' => $guru->id,
            'tanggal' => $request->tanggal,
            'jenis_pelanggaran' => $request->jenis_pelanggaran,
            'kategori' => $request->kategori,
            'poin' => $request->poin,
            'tindak_lanjut' => $request->tindak_lanjut,
            'status_penyelesaian' => $request->status_penyelesaian,
        ]);

        return redirect()->route('pelanggaran.index')->with('success', 'Data pelanggaran berhasil dicatat!');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $pelanggaran = Pelanggaran::findOrFail($id);
        $siswa = Siswa::orderBy('nama_siswa')->get();
        return view('guru.bk.pelanggaran.edit', compact('pelanggaran', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'jenis_pelanggaran' => 'required|string',
            'poin' => 'required|integer',
            'tindak_lanjut' => 'nullable|string',
            'kategori' => 'required|in:Ringan,Sedang,Berat',
            'status_penyelesaian' => 'required|in:Belum Selesai,Selesai',
        ]);

        $pelanggaran = Pelanggaran::findOrFail($id);
        $pelanggaran->update([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'jenis_pelanggaran' => $request->jenis_pelanggaran,
            'poin' => $request->poin,
            'tindak_lanjut' => $request->tindak_lanjut,
            'kategori' => $request->kategori,
            'status_penyelesaian' => $request->status_penyelesaian,
        ]);

        return redirect()->route('pelanggaran.index')->with('success', 'Data pelanggaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelanggaran = Pelanggaran::findOrFail($id);
        $pelanggaran->delete();
        return redirect()->route('pelanggaran.index')->with('success', 'Data pelanggaran berhasil dihapus!');
    }

    public function markAsDone($id)
    {
        $id = Crypt::decrypt($id);
        $pelanggaran = Pelanggaran::findOrFail($id);
        $pelanggaran->update(['status_penyelesaian' => 'Selesai']);
        
        return redirect()->back()->with('success', 'Status sanksi berhasil ditandai selesai!');
    }

    public function cetakSp($id)
    {
        $id = Crypt::decrypt($id);
        $pelanggaran = Pelanggaran::with('siswa.kelas', 'guru')->findOrFail($id);
        $sekolah = Sekolah::first();

        return view('guru.bk.pelanggaran.sp_pdf', compact('pelanggaran', 'sekolah'));
    }
}
