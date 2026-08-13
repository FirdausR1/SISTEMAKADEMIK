<?php

namespace App\Http\Controllers;

use App\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasi = Prestasi::with('siswa')->orderBy('created_at', 'desc')->get();
        $siswa = \App\Siswa::orderBy('nama_siswa', 'asc')->get();
        return view('admin.prestasi.index', compact('prestasi', 'siswa'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'siswa_id' => 'required|exists:siswa,id',
            'nama_prestasi' => 'required|string',
            'tingkat' => 'required|in:Sekolah,Kabupaten,Provinsi,Nasional,Internasional',
            'juara' => 'required|string',
            'tanggal' => 'required|date',
            'penyelenggara' => 'nullable|string',
            'bukti_sertifikat' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('bukti_sertifikat')) {
            $file = $request->file('bukti_sertifikat');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/prestasi'), $filename);
            $data['bukti_sertifikat'] = 'uploads/prestasi/' . $filename;
        }

        Prestasi::create($data);

        return redirect()->route('prestasi.index')->with('success', 'Data Prestasi Siswa Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $id = \Illuminate\Support\Facades\Crypt::decrypt($id);
        $prestasi = Prestasi::findOrFail($id);
        $siswa = \App\Siswa::orderBy('nama_siswa', 'asc')->get();
        return view('admin.prestasi.edit', compact('prestasi', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'siswa_id' => 'required|exists:siswa,id',
            'nama_prestasi' => 'required|string',
            'tingkat' => 'required|in:Sekolah,Kabupaten,Provinsi,Nasional,Internasional',
            'juara' => 'required|string',
            'tanggal' => 'required|date',
            'penyelenggara' => 'nullable|string',
            'bukti_sertifikat' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $prestasi = Prestasi::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('bukti_sertifikat')) {
            $file = $request->file('bukti_sertifikat');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/prestasi'), $filename);
            $data['bukti_sertifikat'] = 'uploads/prestasi/' . $filename;
        }

        $prestasi->update($data);

        return redirect()->route('prestasi.index')->with('success', 'Data Prestasi Siswa Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();
        return redirect()->route('prestasi.index')->with('warning', 'Data Prestasi Siswa Berhasil Dihapus');
    }
}
