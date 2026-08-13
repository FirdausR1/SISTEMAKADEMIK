<?php

namespace App\Http\Controllers;

use App\Kelas;
use App\AbsenSiswa;
use App\Kehadiran;
use App\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Exports\SiswaAbsenExport;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiSiswaController extends Controller
{
    private function canScan(Request $request)
    {
        return in_array($request->user()->role, ['Admin', 'Guru', 'Operator']);
    }

    public function scanner(Request $request)
    {
        abort_unless($this->canScan($request), 403);

        $absensi = AbsenSiswa::with(['siswa', 'kehadiran'])
            ->whereDate('tanggal', date('Y-m-d'))
            ->latest()
            ->get();

        return view('absensi.siswa-scan', compact('absensi'));
    }

    public function simpan(Request $request)
    {
        abort_unless($this->canScan($request), 403);
        $this->validate($request, ['token' => 'required|string']);

        $token = trim($request->token);
        $siswaId = $this->decodeStudentToken($token);
        if (!$siswaId) {
            return response()->json(['message' => 'QR siswa tidak valid.'], 422);
        }

        $siswa = Siswa::with(['kelas', 'tapel'])->find($siswaId);
        if (!$siswa) {
            return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
        }

        $absensi = AbsenSiswa::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', date('Y-m-d'))
            ->first();

        $sekolah = \App\Sekolah::first();
        $currentTime = date('H:i:s');
        $lateThreshold = $sekolah ? $sekolah->batas_jam_masuk : '07:00:00';
        $earlyLeaveThreshold = $sekolah ? $sekolah->batas_jam_pulang : '16:00:00';

        if ($absensi) {
            // Jika sudah ada absensi, maka ini adalah scan pulang
            if ($absensi->jam_pulang) {
                return response()->json(['message' => $siswa->nama_siswa . ' sudah melakukan absen pulang hari ini.'], 409);
            }

            $status_pulang = ($currentTime < $earlyLeaveThreshold) ? 'Cepat' : 'Sesuai';
            
            $absensi->update([
                'jam_pulang' => $currentTime,
                'status_pulang' => $status_pulang,
                'scanned_by' => $request->user()->id, // Optionally update who scanned them out
            ]);

            return response()->json([
                'type' => 'pulang',
                'message' => 'Absen PULANG ' . $siswa->nama_siswa . ' berhasil dicatat.',
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas,
                'jam_masuk' => $absensi->jam_masuk,
                'jam_pulang' => $currentTime,
                'siswa_id' => $siswa->id,
            ]);
        } else {
            // Ini adalah scan pertama (masuk)
            $status_masuk = ($currentTime > $lateThreshold) ? 'Terlambat' : 'Tepat Waktu';

            $absensi = AbsenSiswa::create([
                'siswa_id' => $siswa->id,
                'tapel_id' => $siswa->tapel_id,
                'tanggal' => date('Y-m-d'),
                'kehadiran_id' => 1,
                'jam_masuk' => $currentTime,
                'status_masuk' => $status_masuk,
                'scanned_by' => $request->user()->id,
            ]);
        }

        return response()->json([
            'type' => 'masuk',
            'message' => 'Absensi ' . $siswa->nama_siswa . ' berhasil dicatat.',
            'nama' => $siswa->nama_siswa,
            'kelas' => $siswa->kelas->nama_kelas,
            'jam_masuk' => $absensi->jam_masuk,
            'jam_pulang' => '-',
            'siswa_id' => $siswa->id,
        ]);
    }

    public function qr(Request $request, $id)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        $id = Crypt::decrypt($id);
        $siswa = Siswa::with(['kelas', 'tapel'])->findOrFail($id);
        $token = $this->studentToken($siswa->id);

        return view('admin.siswa.qr', compact('siswa', 'token'));
    }

    public function cetakKartuMasal(Request $request, $id)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        $id = Crypt::decrypt($id);
        $kelas = Kelas::findOrFail($id);
        $siswaList = Siswa::with(['kelas', 'tapel'])->where('kelas_id', $id)->orderBy('nama_siswa', 'asc')->get();

        $cards = [];
        foreach ($siswaList as $siswa) {
            $cards[] = [
                'siswa' => $siswa,
                'token' => $this->studentToken($siswa->id)
            ];
        }

        return view('admin.siswa.qr-masal', compact('kelas', 'cards'));
    }

    private function studentToken($siswaId)
    {
        $signature = hash_hmac('sha256', (string) $siswaId, config('app.key'));
        return 'SISWA|' . $siswaId . '|' . $signature;
    }

    private function decodeStudentToken($token)
    {
        $parts = explode('|', $token);
        if (count($parts) === 3 && $parts[0] === 'SISWA' && ctype_digit($parts[1])) {
            $expected = hash_hmac('sha256', $parts[1], config('app.key'));
            return hash_equals($expected, $parts[2]) ? (int) $parts[1] : null;
        }

        try {
            return (int) Crypt::decrypt($token);
        } catch (\Throwable $exception) {
            return null;
        }
    }

    public function kartuPelajar(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::with(['kelas', 'tapel'])->where('no_induk', $user->no_induk)->firstOrFail();
        $token = $this->studentToken($siswa->id);

        return view('siswa.kartu', compact('siswa', 'token'));
    }

    public function rekap(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        $selectedKelas = $request->kelas_id;
        $selectedTanggal = $request->tanggal ?: date('Y-m-d');
        $selectedStatus = $request->status ?: 'all';
        
        $siswa = collect();
        
        if ($selectedKelas) {
            $siswaQuery = Siswa::with(['kelas'])->where('kelas_id', $selectedKelas);
            $absenSiswaIds = AbsenSiswa::where('tanggal', $selectedTanggal)->pluck('siswa_id')->toArray();
            
            if ($selectedStatus == 'sudah') {
                $siswaQuery->whereIn('id', $absenSiswaIds);
            } elseif ($selectedStatus == 'tidak') {
                $siswaQuery->whereNotIn('id', $absenSiswaIds);
            }
            
            $siswaList = $siswaQuery->orderBy('nama_siswa', 'asc')->get();
            
            foreach ($siswaList as $s) {
                $absen = AbsenSiswa::with('kehadiran')->where('siswa_id', $s->id)->where('tanggal', $selectedTanggal)->first();
                $s->status_absen = $absen ? ($absen->kehadiran->ket ?? 'Hadir') : 'Tidak Absen (Alpa)';
                $s->jam_masuk = $absen ? $absen->jam_masuk : '-';
                $s->jam_pulang = $absen ? $absen->jam_pulang : '-';
                $s->tanggal_rekap = $selectedTanggal;
                $siswa->push($s);
            }
        }
        
        return view('admin.siswa.rekap', compact('kelas', 'siswa', 'selectedKelas', 'selectedTanggal', 'selectedStatus'));
    }

    public function exportRekap(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['Admin', 'Guru', 'Operator']), 403);
        
        $selectedKelas = $request->kelas_id;
        $selectedTanggal = $request->tanggal ?: date('Y-m-d');
        $selectedStatus = $request->status ?: 'all';
        
        $kelasInfo = Kelas::find($selectedKelas);
        $namaKelas = $kelasInfo ? $kelasInfo->nama_kelas : 'Semua';
        
        $siswaQuery = Siswa::with(['kelas']);
        if ($selectedKelas) {
            $siswaQuery->where('kelas_id', $selectedKelas);
        }
        
        $absenSiswaIds = AbsenSiswa::where('tanggal', $selectedTanggal)->pluck('siswa_id')->toArray();
        
        if ($selectedStatus == 'sudah') {
            $siswaQuery->whereIn('id', $absenSiswaIds);
        } elseif ($selectedStatus == 'tidak') {
            $siswaQuery->whereNotIn('id', $absenSiswaIds);
        }
        
        $siswaList = $siswaQuery->orderBy('nama_siswa', 'asc')->get();
        
        $data = [];
        foreach ($siswaList as $index => $s) {
            $absen = AbsenSiswa::with('kehadiran')->where('siswa_id', $s->id)->where('tanggal', $selectedTanggal)->first();
            $status = $absen ? ($absen->kehadiran->ket ?? 'Hadir') : 'Tidak Absen (Alpa)';
            
            $data[] = [
                $index + 1,
                $s->nama_siswa,
                $s->no_induk,
                $s->kelas->nama_kelas ?? '-',
                $selectedTanggal,
                $status
            ];
        }
        
        $fileName = 'rekap_absen_' . str_replace(' ', '_', strtolower($namaKelas)) . '_' . $selectedTanggal . '.xlsx';
        return Excel::download(new SiswaAbsenExport($data), $fileName);
    }
}