<?php

namespace App\Http\Controllers;

use App\Ekstrakurikuler;
use App\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $ekstrakurikuler = Ekstrakurikuler::with('pembina')->get();
        $guru = Guru::orderBy('nama_guru')->get();
        return view('admin.ekstrakurikuler.index', compact('ekstrakurikuler', 'guru'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_ekskul' => 'required|string|max:100',
            'guru_id' => 'nullable|exists:guru,id',
            'deskripsi' => 'nullable|string',
            'hari' => 'nullable|string',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'tempat' => 'nullable|string'
        ]);

        Ekstrakurikuler::create([
            'nama_ekskul' => $request->nama_ekskul,
            'guru_id' => $request->guru_id,
            'deskripsi' => $request->deskripsi,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat
        ]);

        return redirect()->route('ekstrakurikuler.index')->with('success', 'Data Ekstrakurikuler berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $guru = Guru::orderBy('nama_guru')->get();
        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'nama_ekskul' => 'required|string|max:100',
            'guru_id' => 'nullable|exists:guru,id',
            'deskripsi' => 'nullable|string',
            'hari' => 'nullable|string',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'tempat' => 'nullable|string'
        ]);

        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $ekstrakurikuler->update([
            'nama_ekskul' => $request->nama_ekskul,
            'guru_id' => $request->guru_id,
            'deskripsi' => $request->deskripsi,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat
        ]);

        return redirect()->route('ekstrakurikuler.index')->with('success', 'Data Ekstrakurikuler berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($id);
        $ekstrakurikuler->delete();
        return redirect()->route('ekstrakurikuler.index')->with('success', 'Data Ekstrakurikuler berhasil dihapus!');
    }
}
