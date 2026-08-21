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

        $absensi = AbsenSiswa::with(['siswa.kelas', 'kehadiran'])
            ->whereDate('tanggal', date('Y-m-d'))
            ->latest()
            ->get();

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('absensi.siswa-scan', compact('absensi', 'kelasList'));
    }

    public function getFaceDataset(Request $request)
    {
        abort_unless($this->canScan($request), 403);
        $kelasId = $request->kelas_id;
        $query = Siswa::with('kelas');
        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }
        
        $siswas = $query->get()->map(function($s) {
            $hasPhoto = !empty($s->foto) && file_exists(public_path($s->foto));
            $descriptor = null;
            if (!empty($s->face_descriptor)) {
                $decoded = json_decode($s->face_descriptor, true);
                if (is_array($decoded) && count($decoded) === 128) {
                    $descriptor = $decoded;
                }
            }

            return [
                'id' => $s->id,
                'nama' => $s->nama_siswa,
                'nis' => $s->no_induk,
                'kelas' => $s->kelas->nama_kelas ?? '-',
                'foto_url' => $s->foto ? asset($s->foto) : null,
                'has_photo' => $hasPhoto,
                'descriptor' => $descriptor,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $siswas
        ]);
    }

    public function saveFaceDescriptor(Request $request)
    {
        abort_unless($this->canScan($request), 403);
        $this->validate($request, [
            'siswa_id' => 'required|exists:siswa,id',
            'descriptor' => 'required|array|size:128',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);
        $siswa->update([
            'face_descriptor' => json_encode($request->descriptor)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Vector embedding wajah ' . $siswa->nama_siswa . ' berhasil disimpan.'
        ]);
    }

    public function simpanWajah(Request $request)
    {
        abort_unless($this->canScan($request), 403);
        $this->validate($request, ['siswa_id' => 'required|exists:siswa,id']);

        $siswa = Siswa::with(['kelas', 'tapel'])->findOrFail($request->siswa_id);
        
        $absensi = AbsenSiswa::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', date('Y-m-d'))
            ->first();

        $sekolah = \App\Sekolah::first();
        $currentTime = date('H:i:s');
        $lateThreshold = $sekolah ? $sekolah->batas_jam_masuk : '07:00:00';
        $earlyLeaveThreshold = $sekolah ? $sekolah->batas_jam_pulang : '16:00:00';
        $mode = $request->input('mode', 'auto'); // 'auto', 'masuk', 'pulang'

        if ($absensi) {
            // Siswa sudah pernah absen masuk hari ini
            if ($absensi->jam_pulang) {
                return response()->json([
                    'status' => 'already_out',
                    'message' => $siswa->nama_siswa . ' sudah menyelesaikan presensi masuk dan pulang hari ini.'
                ], 409);
            }

            // Jika scanner disetel khusus mode MASUK, jangan pernah catat pulang
            if ($mode === 'masuk') {
                return response()->json([
                    'status' => 'already_in',
                    'message' => $siswa->nama_siswa . ' sudah tercatat hadir masuk pada pukul ' . substr($absensi->jam_masuk, 0, 5) . '.'
                ], 409);
            }

            // Jika mode AUTO: Lindungi dari accidental clock-out jika baru saja absen masuk (< 30 menit)
            if ($mode === 'auto' && $absensi->jam_masuk) {
                $masukTimestamp = strtotime($absensi->tanggal . ' ' . $absensi->jam_masuk);
                $nowTimestamp = time();
                $diffMinutes = ($nowTimestamp - $masukTimestamp) / 60;

                if ($diffMinutes < 30) {
                    return response()->json([
                        'status' => 'too_soon',
                        'message' => $siswa->nama_siswa . ' sudah absen masuk (pukul ' . substr($absensi->jam_masuk, 0, 5) . '). Belum waktu absen pulang.'
                    ], 409);
                }
            }

            // Catat Absen Pulang
            $status_pulang = ($currentTime < $earlyLeaveThreshold) ? 'Cepat' : 'Sesuai';
            $absensi->update([
                'jam_pulang' => $currentTime,
                'status_pulang' => $status_pulang,
                'scanned_by' => $request->user()->id,
            ]);

            return response()->json([
                'status' => 'success',
                'type' => 'pulang',
                'message' => 'Absen PULANG Berhasil: ' . $siswa->nama_siswa,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'jam_masuk' => $absensi->jam_masuk,
                'jam_pulang' => $currentTime,
                'status_pulang' => $status_pulang,
                'siswa_id' => $siswa->id,
            ]);
        } else {
            // Siswa belum pernah absen hari ini
            if ($mode === 'pulang') {
                return response()->json([
                    'status' => 'not_in_yet',
                    'message' => $siswa->nama_siswa . ' belum melakukan absen masuk hari ini.'
                ], 409);
            }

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

            return response()->json([
                'status' => 'success',
                'type' => 'masuk',
                'message' => 'Absensi MASUK Berhasil: ' . $siswa->nama_siswa,
                'nama' => $siswa->nama_siswa,
                'kelas' => $siswa->kelas->nama_kelas ?? '-',
                'jam_masuk' => $absensi->jam_masuk,
                'jam_pulang' => '-',
                'status_masuk' => $status_masuk,
                'siswa_id' => $siswa->id,
            ]);
        }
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
        $mode = $request->input('mode', 'auto'); // 'auto', 'masuk', 'pulang'

        if ($absensi) {
            if ($absensi->jam_pulang) {
                return response()->json(['message' => $siswa->nama_siswa . ' sudah menyelesaikan presensi masuk & pulang hari ini.'], 409);
            }

            if ($mode === 'masuk') {
                return response()->json(['message' => $siswa->nama_siswa . ' sudah tercatat hadir masuk hari ini.'], 409);
            }

            if ($mode === 'auto' && $absensi->jam_masuk) {
                $masukTimestamp = strtotime($absensi->tanggal . ' ' . $absensi->jam_masuk);
                $nowTimestamp = time();
                $diffMinutes = ($nowTimestamp - $masukTimestamp) / 60;

                if ($diffMinutes < 30) {
                    return response()->json(['message' => $siswa->nama_siswa . ' sudah absen masuk. Belum waktu absen pulang.'], 409);
                }
            }

            $status_pulang = ($currentTime < $earlyLeaveThreshold) ? 'Cepat' : 'Sesuai';
            $absensi->update([
                'jam_pulang' => $currentTime,
                'status_pulang' => $status_pulang,
                'scanned_by' => $request->user()->id,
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
            if ($mode === 'pulang') {
                return response()->json(['message' => $siswa->nama_siswa . ' belum melakukan absen masuk hari ini.'], 409);
            }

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
            'message' => 'Absensi MASUK ' . $siswa->nama_siswa . ' berhasil dicatat.',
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