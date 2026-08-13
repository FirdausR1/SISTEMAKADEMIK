<?php

namespace App\Http\Controllers;

use App\JawabanSiswa;
use App\PilihanJawaban;
use App\SesiUjian;
use App\Siswa;
use App\Soal;
use App\Ujian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class CbtController extends Controller
{
    public function index()
    {
        $siswa = Siswa::where('no_induk', Auth::user()->no_induk)->first();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $ujian = Ujian::with(['mapel', 'guru'])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'published')
            ->orderBy('id', 'desc')
            ->get();

        $sesiMap = SesiUjian::where('siswa_id', $siswa->id)
            ->get()
            ->keyBy('ujian_id');

        return view('siswa.cbt.index', compact('siswa', 'ujian', 'sesiMap'));
    }

    public function mulai($id)
    {
        $id = Crypt::decrypt($id);
        $siswa = Siswa::where('no_induk', Auth::user()->no_induk)->first();
        $ujian = Ujian::findOrFail($id);

        $now = Carbon::now();
        if ($ujian->tanggal_mulai && $now->lt(Carbon::parse($ujian->tanggal_mulai))) {
            return redirect()->back()->with('error', 'Ujian belum dimulai.');
        }
        if ($ujian->tanggal_selesai && $now->gt(Carbon::parse($ujian->tanggal_selesai))) {
            return redirect()->back()->with('error', 'Masa pengerjaan ujian telah berakhir.');
        }

        $sesi = SesiUjian::firstOrCreate(
            [
                'ujian_id' => $ujian->id,
                'siswa_id' => $siswa->id,
            ],
            [
                'waktu_mulai' => $now,
                'status' => 'sedang',
                'jumlah_pelanggaran' => 0,
                'is_terkunci' => false,
            ]
        );

        if ($sesi->status == 'selesai') {
            return redirect()->route('ujian.hasil', Crypt::encrypt($sesi->id));
        }

        return redirect()->route('ujian.soal', Crypt::encrypt($sesi->id));
    }

    public function soal($sesi_id)
    {
        $sesi_id = Crypt::decrypt($sesi_id);
        $sesi = SesiUjian::with('ujian.mapel')->findOrFail($sesi_id);

        if ($sesi->status == 'selesai') {
            return redirect()->route('ujian.hasil', Crypt::encrypt($sesi->id));
        }

        $ujian = $sesi->ujian;
        $soalQuery = Soal::with('pilihan')->where('ujian_id', $ujian->id);

        if ($ujian->acak_soal) {
            $soalList = $soalQuery->inRandomOrder()->get();
        } else {
            $soalList = $soalQuery->orderBy('nomor_urut')->get();
        }

        if ($ujian->acak_opsi) {
            foreach ($soalList as $s) {
                if ($s->pilihan) {
                    $s->setRelation('pilihan', $s->pilihan->shuffle());
                }
            }
        }

        $jawabanMap = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->get()->keyBy('soal_id');

        // Hitung sisa waktu
        $sisaDetik = null;
        if ($ujian->durasi) {
            $waktuSelesaiTarget = Carbon::parse($sesi->waktu_mulai)->addMinutes($ujian->durasi);
            $sisaDetik = Carbon::now()->diffInSeconds($waktuSelesaiTarget, false);
            if ($sisaDetik <= 0) {
                return $this->autoSubmit($sesi);
            }
        }

        return view('siswa.cbt.soal', compact('sesi', 'ujian', 'soalList', 'jawabanMap', 'sisaDetik'));
    }

    public function simpanJawaban(Request $request)
    {
        $request->validate([
            'sesi_id' => 'required',
            'soal_id' => 'required',
        ]);

        $sesi = SesiUjian::findOrFail($request->sesi_id);
        if ($sesi->status == 'selesai') {
            return response()->json(['error' => 'Sesi ujian sudah selesai!'], 400);
        }
        if ($sesi->is_terkunci) {
            return response()->json(['error' => 'Perangkat Anda terkunci karena pelanggaran!'], 403);
        }

        $soal = Soal::findOrFail($request->soal_id);

        $pilihan_id = $request->pilihan_jawaban_id ?? null;
        $pilihan_multi = $request->pilihan_multi ?? []; // Untuk PG Kompleks
        $jawaban_teks = $request->jawaban_teks ?? null;
        $file_jawaban = null;

        if ($request->hasFile('file_jawaban')) {
            $file = $request->file('file_jawaban');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/jawaban_siswa'), $filename);
            $file_jawaban = 'uploads/jawaban_siswa/' . $filename;
        }

        $nilai = null;
        if ($soal->tipe == 'pilihan_ganda' && $pilihan_id) {
            $pilihan = PilihanJawaban::find($pilihan_id);
            if ($pilihan && $pilihan->is_correct) {
                $nilai = $soal->bobot;
            } else {
                $nilai = 0;
            }
        } elseif ($soal->tipe == 'pg_kompleks' && !empty($pilihan_multi)) {
            // Evaluasi PG Kompleks: Semua kunci harus dicentang & tidak ada kesalahan centang
            $kunciIds = PilihanJawaban::where('soal_id', $soal->id)->where('is_correct', true)->pluck('id')->toArray();
            sort($kunciIds);
            sort($pilihan_multi);

            if ($kunciIds == $pilihan_multi) {
                $nilai = $soal->bobot;
            } else {
                $nilai = 0;
            }
            $jawaban_teks = implode(',', $pilihan_multi);
        }

        $jawabanData = [
            'pilihan_jawaban_id' => $pilihan_id,
            'jawaban_teks' => $jawaban_teks,
            'nilai' => $nilai,
        ];
        if ($file_jawaban) {
            $jawabanData['file_jawaban'] = $file_jawaban;
        }

        JawabanSiswa::updateOrCreate(
            [
                'sesi_ujian_id' => $sesi->id,
                'soal_id' => $soal->id,
            ],
            $jawabanData
        );

        return response()->json(['success' => true, 'message' => 'Jawaban berhasil disimpan']);
    }

    public function catatPelanggaran(Request $request)
    {
        $request->validate([
            'sesi_id' => 'required',
        ]);

        $sesi = SesiUjian::findOrFail($request->sesi_id);
        if ($sesi->status == 'selesai') {
            return response()->json(['status' => 'selesai']);
        }

        $newCnt = $sesi->jumlah_pelanggaran + 1;
        $isLock = ($newCnt >= 3); // Terkunci jika melanggar 3x

        $sesi->update([
            'jumlah_pelanggaran' => $newCnt,
            'is_terkunci' => $isLock,
        ]);

        return response()->json([
            'success' => true,
            'jumlah_pelanggaran' => $newCnt,
            'is_terkunci' => $isLock,
            'message' => $isLock ? 'Perangkat terkunci!' : 'Pelanggaran dicatat.',
        ]);
    }

    public function selesai($sesi_id)
    {
        $sesi_id = Crypt::decrypt($sesi_id);
        $sesi = SesiUjian::findOrFail($sesi_id);
        return $this->autoSubmit($sesi);
    }

    protected function autoSubmit($sesi)
    {
        $ujian = Ujian::findOrFail($sesi->ujian_id);
        $soalList = Soal::where('ujian_id', $ujian->id)->get();

        $totalPoin = 0;
        $maxPoin = 0;
        $adaEssay = false;

        foreach ($soalList as $soal) {
            $maxPoin += $soal->bobot;
            $jawaban = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->where('soal_id', $soal->id)->first();

            if (in_array($soal->tipe, ['pilihan_ganda', 'pg_kompleks'])) {
                if ($jawaban && $jawaban->nilai !== null) {
                    $totalPoin += $jawaban->nilai;
                }
            } else {
                $adaEssay = true;
                if ($jawaban && $jawaban->nilai !== null) {
                    $totalPoin += $jawaban->nilai;
                }
            }
        }

        $finalScore = ($maxPoin > 0) ? round(($totalPoin / $maxPoin) * 100, 2) : 0;

        $sesi->update([
            'waktu_selesai' => Carbon::now(),
            'status' => 'selesai',
            'total_nilai' => $adaEssay ? null : $finalScore,
        ]);

        return redirect()->route('ujian.hasil', Crypt::encrypt($sesi->id));
    }

    public function hasil($sesi_id)
    {
        $sesi_id = Crypt::decrypt($sesi_id);
        $sesi = SesiUjian::with(['ujian.mapel', 'siswa'])->findOrFail($sesi_id);
        return view('siswa.cbt.hasil', compact('sesi'));
    }
}
