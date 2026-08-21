<?php

namespace App\Http\Controllers;

use App\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::firstOrCreate(
            ['opsi' => 'pengumuman'],
            ['isi' => '<p>Selamat datang di Sistem Informasi Akademik Sekolah.</p>']
        );
        return view('admin.pengumuman', compact('pengumuman'));
    }

    public function simpan(Request $request)
    {
        $this->validate($request, [
            'isi' => 'required',
        ]);

        Pengumuman::updateOrCreate(
            [
                'opsi' => 'pengumuman'
            ],
            [
                'isi' => $request->isi,
            ]
        );

        return redirect()->back()->with('success', 'Pengumuman berhasil diperbarui!');
    }
}
