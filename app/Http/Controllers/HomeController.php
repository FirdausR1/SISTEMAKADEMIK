<?php

namespace App\Http\Controllers;

use App\Jadwal;
use App\Guru;
use App\Kehadiran;
use App\Kelas;
use App\Siswa;
use App\Mapel;
use App\User;
use App\Paket;
use App\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $hari = date('w');
        $jam = date('H:i');
        $pengumuman = Pengumuman::first();

        if (Auth::user()->role == 'Siswa') {
            $siswa = Siswa::where('no_induk', Auth::user()->no_induk)->first();
            
            if (!$siswa) {
                return view('home', compact('pengumuman'))->with('warning', 'Data siswa tidak ditemukan.');
            }

            // Jadwal khusus kelas siswa pada hari ini
            $jadwal = Jadwal::OrderBy('jam_mulai')
                ->where('hari_id', $hari)
                ->where('kelas_id', $siswa->kelas_id)
                ->get();
                
            // Kehadiran Stats (AbsensiSiswa table)
            // 'Hadir' = status_masuk 'Hadir' && status_pulang 'Hadir' -> wait, the columns are status_masuk & status_pulang
            $absenHadir = \App\AbsenSiswa::where('siswa_id', $siswa->id)->where('kehadiran_id', 1)->count();
            $absenIzin = \App\AbsenSiswa::where('siswa_id', $siswa->id)->whereIn('kehadiran_id', [2, 4])->count();
            $absenAlpa = \App\AbsenSiswa::where('siswa_id', $siswa->id)->where('kehadiran_id', 6)->count();
            $absenTerlambat = \App\AbsenSiswa::where('siswa_id', $siswa->id)->where('kehadiran_id', 1)->where('status_masuk', 'Terlambat')->count();
            
            $absenStats = [
                'Hadir' => $absenHadir,
                'IzinSakit' => $absenIzin,
                'Alpa' => $absenAlpa,
                'Terlambat' => $absenTerlambat
            ];

            // Progress Materi (E-Learning)
            $totalMateri = \App\Materi::where('kelas_id', $siswa->kelas_id)->count();
            $materiRead = \App\MateriRead::where('siswa_id', $siswa->id)->count();
            $progressStats = [
                'Total' => $totalMateri,
                'Read' => $materiRead,
                'Unread' => max(0, $totalMateri - $materiRead)
            ];

            // Data Grafik Nilai Ulangan / Rapot
            $ulangan = \App\Ulangan::where('siswa_id', $siswa->id)->with('mapel')->get();
            $chartLabels = [];
            $chartData = [];
            
            foreach ($ulangan as $u) {
                if($u->mapel) {
                    // Average of PTS, PAS, and others if available. Let's just use PTS and PAS average
                    $avg = ($u->pts + $u->pas) / 2;
                    $chartLabels[] = $u->mapel->nama_mapel;
                    $chartData[] = round($avg);
                }
            }

            $ekstrakurikuler = \App\Ekstrakurikuler::with('pembina')->get();
            $siswaEkskul = \App\SiswaEkskul::where('siswa_id', $siswa->id)->get();

            return view('siswa.dashboard', compact('jadwal', 'pengumuman', 'siswa', 'absenStats', 'progressStats', 'chartLabels', 'chartData', 'ekstrakurikuler', 'siswaEkskul'));
        } else {
            // Default Home for other roles
            $jadwal = Jadwal::OrderBy('jam_mulai')->OrderBy('jam_selesai')->OrderBy('kelas_id')->where('hari_id', $hari)->where('jam_mulai', '<=', $jam)->where('jam_selesai', '>=', $jam)->get();
            $kehadiran = Kehadiran::all();
            return view('home', compact('jadwal', 'pengumuman', 'kehadiran'));
        }
    }

    public function admin()
    {
        $jadwal = Jadwal::count();
        $guru = Guru::count();
        $gurulk = Guru::where('jk', 'L')->count();
        $gurupr = Guru::where('jk', 'P')->count();
        $siswa = Siswa::count();
        $siswalk = Siswa::where('jk', 'L')->count();
        $siswapr = Siswa::where('jk', 'P')->count();
        $kelas = Kelas::count();
        $mapel = Mapel::count();
        $user = User::count();
        $paket = Paket::orderBy('id')->get();
        $paketCounts = $paket->mapWithKeys(function ($p) {
            return [$p->id => Kelas::where('paket_id', $p->id)->count()];
        });
        return view('admin.index', compact(
            'jadwal',
            'guru',
            'gurulk',
            'gurupr',
            'siswalk',
            'siswapr',
            'siswa',
            'kelas',
            'mapel',
            'user',
            'paket',
            'paketCounts'
        ));
    }
}
