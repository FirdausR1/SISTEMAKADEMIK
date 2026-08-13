<?php

namespace App\Http\Controllers;

use App\Sekolah;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolah = Sekolah::first();
        return view('admin.sekolah.index', compact('sekolah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'kepala_sekolah' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'background_login' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'alamat' => 'nullable|string',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/sekolah'), $fileName);
            $logoPath = 'uploads/sekolah/' . $fileName;
        }

        $bgPath = null;
        if ($request->hasFile('background_login')) {
            $bgFile = $request->file('background_login');
            $bgFileName = time() . '_bg_' . $bgFile->getClientOriginalName();
            $bgFile->move(public_path('uploads/sekolah'), $bgFileName);
            $bgPath = 'uploads/sekolah/' . $bgFileName;
        }

        Sekolah::create([
            'nama_sekolah' => $request->nama_sekolah,
            'kepala_sekolah' => $request->kepala_sekolah,
            'logo' => $logoPath,
            'background_login' => $bgPath,
            'npsn' => $request->npsn,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'kepala_sekolah' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'background_login' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'alamat' => 'nullable|string',
        ]);

        $sekolah = Sekolah::findOrFail($id);
        $logoPath = $sekolah->logo;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/sekolah'), $fileName);
            $logoPath = 'uploads/sekolah/' . $fileName;
        }

        $bgPath = $sekolah->background_login;

        if ($request->hasFile('background_login')) {
            $bgFile = $request->file('background_login');
            $bgFileName = time() . '_bg_' . $bgFile->getClientOriginalName();
            $bgFile->move(public_path('uploads/sekolah'), $bgFileName);
            $bgPath = 'uploads/sekolah/' . $bgFileName;
        }

        $sekolah->update([
            'nama_sekolah' => $request->nama_sekolah,
            'kepala_sekolah' => $request->kepala_sekolah,
            'logo' => $logoPath,
            'background_login' => $bgPath,
            'npsn' => $request->npsn,
            'alamat' => $request->alamat,
            'batas_jam_masuk' => $request->batas_jam_masuk ?? '07:00:00',
            'batas_jam_pulang' => $request->batas_jam_pulang ?? '16:00:00',
            'tipe_ttd_rapor' => $request->tipe_ttd_rapor ?? 'qr',
        ]);

        return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil diperbarui.');
    }
}
