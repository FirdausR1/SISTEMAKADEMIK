<?php

namespace App\Http\Controllers;

use App\IzinSiswa;
use App\Siswa;
use App\AbsenSiswa;
use App\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class IzinSiswaController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role;

        if ($role == 'Siswa') {
            $siswa = $request->user()->siswa($request->user()->no_induk);
            if (!$siswa) {
                return redirect()->back()->with('warning', 'Data siswa tidak ditemukan.');
            }
            $izin = IzinSiswa::with('siswa.kelas')->where('siswa_id', $siswa->id)->orderBy('tanggal_mulai', 'desc')->get();
            return view('siswa.izin.index', compact('izin', 'siswa'));
        } else {
            // Admin, Guru, Operator
            $izin = IzinSiswa::with('siswa.kelas')->orderBy('created_at', 'desc')->get();
            $siswa = Siswa::orderBy('nama_siswa', 'asc')->get();
            return view('admin.siswa.izin', compact('izin', 'siswa'));
        }
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_izin' => 'required|in:Izin,Sakit',
            'keterangan' => 'required|string',
        ]);

        $role = $request->user()->role;
        if ($role == 'Siswa') {
            $siswa = $request->user()->siswa($request->user()->no_induk);
            if (!$siswa) {
                return redirect()->back()->with('warning', 'Data siswa tidak ditemukan.');
            }
            $siswaId = $siswa->id;
        } else {
            $this->validate($request, [
                'siswa_id' => 'required|exists:siswa,id'
            ]);
            $siswaId = $request->siswa_id;
            $siswa = Siswa::findOrFail($siswaId);
        }

        // Default status is Pending for Siswa
        $status = ($role == 'Siswa') ? 'Pending' : 'Disetujui';
        $approvedBy = ($role == 'Siswa') ? null : $request->user()->id;

        // Create the Leave request
        $izin = IzinSiswa::create([
            'siswa_id' => $siswaId,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_izin' => $request->jenis_izin,
            'keterangan' => $request->keterangan,
            'status' => $status,
            'approved_by' => $approvedBy,
        ]);

        // Sync to AbsenSiswa table if approved
        if ($status == 'Disetujui') {
            $this->syncToAbsensi($izin);
            return redirect()->back()->with('success', 'Pengajuan izin berhasil dicatat dan disinkronkan ke absensi!');
        }

        return redirect()->back()->with('success', 'Pengajuan izin berhasil dicatat dan menunggu persetujuan!');
    }

    private function syncToAbsensi($izin)
    {
        $start = new \DateTime($izin->tanggal_mulai);
        $end = new \DateTime($izin->tanggal_selesai);
        $end->modify('+1 day');
        $interval = new \DateInterval('P1D');
        $period = new \DatePeriod($start, $interval, $end);

        $kehadiranId = ($izin->jenis_izin == 'Sakit') ? 4 : 2;

        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            AbsenSiswa::updateOrCreate(
                ['siswa_id' => $izin->siswa_id, 'tanggal' => $formattedDate],
                [
                    'kehadiran_id' => $kehadiranId,
                    'tapel_id' => $izin->siswa->tapel_id,
                ]
            );
        }
    }

    public function approve(Request $request, $id)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        $izin = IzinSiswa::with('siswa')->findOrFail($id);
        
        if ($izin->status == 'Pending') {
            $izin->update([
                'status' => 'Disetujui',
                'approved_by' => $request->user()->id
            ]);
            $this->syncToAbsensi($izin);
            return redirect()->back()->with('success', 'Izin berhasil disetujui dan disinkronkan ke data absensi.');
        }
        return redirect()->back()->with('warning', 'Status izin sudah tidak pending.');
    }

    public function reject(Request $request, $id)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        $izin = IzinSiswa::findOrFail($id);
        
        if ($izin->status == 'Pending') {
            $izin->update([
                'status' => 'Ditolak',
                'approved_by' => $request->user()->id
            ]);
            return redirect()->back()->with('success', 'Izin berhasil ditolak.');
        }
        return redirect()->back()->with('warning', 'Status izin sudah tidak pending.');
    }


    public function destroy($id)
    {
        $izin = IzinSiswa::findOrFail($id);
        
        // Remove linked AbsenSiswa records
        $start = new \DateTime($izin->tanggal_mulai);
        $end = new \DateTime($izin->tanggal_selesai);
        $end->modify('+1 day');
        $interval = new \DateInterval('P1D');
        $period = new \DatePeriod($start, $interval, $end);

        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            AbsenSiswa::where('siswa_id', $izin->siswa_id)
                ->where('tanggal', $formattedDate)
                ->delete();
        }

        $izin->delete();
        return redirect()->back()->with('warning', 'Data izin berhasil dihapus!');
    }

    public function print($id)
    {
        $id = Crypt::decrypt($id);
        $izin = IzinSiswa::with(['siswa.kelas'])->findOrFail($id);
        $sekolah = Sekolah::first();
        
        return view('admin.siswa.izin-print', compact('izin', 'sekolah'));
    }
}
