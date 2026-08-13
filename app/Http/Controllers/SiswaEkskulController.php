<?php

namespace App\Http\Controllers;

use App\Siswa;
use App\Tapel;
use App\SiswaEkskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaEkskulController extends Controller
{
    public function store(Request $request)
    {
        $this->validate($request, [
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id'
        ]);

        $siswa = Siswa::where('no_induk', Auth::user()->no_induk)->first();
        $tapel = Tapel::where('status', 1)->first();

        SiswaEkskul::create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
            'tapel_id' => $tapel ? $tapel->id : 1, // Fallback if tapel not active
        ]);

        return redirect()->back()->with('success', 'Berhasil mendaftar ekstrakurikuler!');
    }

    public function destroy($id)
    {
        $se = SiswaEkskul::findOrFail($id);
        
        // Ensure student can only delete their own registration
        $siswa = Siswa::where('no_induk', Auth::user()->no_induk)->first();
        if ($se->siswa_id == $siswa->id) {
            $se->delete();
            return redirect()->back()->with('success', 'Berhasil membatalkan ekstrakurikuler.');
        }

        return redirect()->back()->with('error', 'Akses ditolak.');
    }
}
