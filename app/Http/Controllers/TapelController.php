<?php

namespace App\Http\Controllers;

use App\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class TapelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tapel = Tapel::orderBy('tahun_pelajaran', 'desc')->orderBy('semester', 'desc')->get();
        return view('admin.tapel.index', compact('tapel'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'tahun_pelajaran' => 'required',
            'semester' => 'required'
        ]);

        Tapel::create([
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'semester' => $request->semester,
            'status' => 0
        ]);

        return redirect()->back()->with('success', 'Tahun Akademik berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'tahun_pelajaran' => 'required',
            'semester' => 'required'
        ]);

        $tapel = Tapel::findOrFail($id);
        $tapel->update([
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'semester' => $request->semester,
        ]);

        return redirect()->back()->with('success', 'Tahun Akademik berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tapel = Tapel::findOrFail($id);
        if ($tapel->status == 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus Tahun Akademik yang sedang aktif!');
        }
        $tapel->delete();
        return redirect()->back()->with('success', 'Tahun Akademik berhasil dihapus!');
    }

    public function setAktif($id)
    {
        $tapel = Tapel::findOrFail($id);
        
        // Nonaktifkan semua tapel
        Tapel::where('status', 1)->update(['status' => 0]);
        
        // Aktifkan yang dipilih
        $tapel->status = 1;
        $tapel->save();

        return redirect()->back()->with('success', 'Tahun Akademik ' . $tapel->tahun_pelajaran . ' - ' . $tapel->semester . ' berhasil diaktifkan!');
    }

    public function trash()
    {
        $tapel = Tapel::onlyTrashed()->get();
        return view('admin.tapel.trash', compact('tapel'));
    }

    public function restore($id)
    {
        $id = decrypt($id);
        $tapel = Tapel::withTrashed()->findOrFail($id);
        $tapel->restore();
        return redirect()->back()->with('success', 'Data Tahun Akademik berhasil direstore! (Silakan cek di daftar Tahun Akademik)');
    }

    public function kill($id)
    {
        $tapel = Tapel::withTrashed()->findOrFail($id);
        $tapel->forceDelete();
        return redirect()->back()->with('success', 'Data Tahun Akademik berhasil dihapus secara permanen!');
    }
}

