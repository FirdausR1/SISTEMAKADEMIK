<?php

namespace App\Http\Controllers;

use App\Materi;
use App\Tugas;
use App\TugasSubmission;
use App\Jadwal;
use App\Siswa;
use App\Kelas;
use App\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class ElearningController extends Controller
{
    // ==========================================
    // GURU (TEACHER) ACTIONS
    // ==========================================

    public function indexMateri(Request $request)
    {
        $guru = $request->user()->guru($request->user()->id_card);
        if (!$guru) {
            return redirect()->back()->with('warning', 'Data Guru tidak ditemukan.');
        }

        $jadwal = Jadwal::where('guru_id', $guru->id)->with(['kelas', 'mapel'])->get();
        $kelas = $jadwal->pluck('kelas')->unique('id');
        $mapel = $jadwal->pluck('mapel')->unique('id');

        $materi = Materi::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.elearning.materi', compact('materi', 'kelas', 'mapel', 'guru'));
    }

    public function storeMateri(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'file_materi' => 'required|file|max:10240', // max 10MB
        ]);

        $guru = $request->user()->guru($request->user()->id_card);

        $filePath = null;
        if ($request->hasFile('file_materi')) {
            $file = $request->file('file_materi');
            $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/elearning/materi'), $fileName);
            $filePath = 'uploads/elearning/materi/' . $fileName;
        }

        Materi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'guru_id' => $guru->id,
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $guru->mapel_id,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil diupload!');
    }

    public function destroyMateri($id)
    {
        $materi = Materi::findOrFail($id);
        if ($materi->file_path && file_exists(public_path($materi->file_path))) {
            unlink(public_path($materi->file_path));
        }
        $materi->delete();
        return redirect()->back()->with('warning', 'Materi berhasil dihapus.');
    }

    public function indexTugas(Request $request)
    {
        $guru = $request->user()->guru($request->user()->id_card);
        if (!$guru) {
            return redirect()->back()->with('warning', 'Data Guru tidak ditemukan.');
        }

        $jadwal = Jadwal::where('guru_id', $guru->id)->with(['kelas', 'mapel'])->get();
        $kelas = $jadwal->pluck('kelas')->unique('id');
        $mapel = $jadwal->pluck('mapel')->unique('id');

        $tugas = Tugas::with(['kelas', 'mapel'])
            ->where('guru_id', $guru->id)
            ->withCount('submissions')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.elearning.tugas', compact('tugas', 'kelas', 'mapel', 'guru'));
    }

    public function storeTugas(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'due_date' => 'required|date_format:Y-m-d\TH:i',
            'kelas_id' => 'required|exists:kelas,id',
            'tipe_lampiran' => 'required|in:file,link',
            'file_tugas' => 'nullable|file|max:10240', // max 10MB
            'link' => 'nullable|url',
        ]);

        $guru = $request->user()->guru($request->user()->id_card);

        $filePath = null;
        $link = null;

        if ($request->tipe_lampiran == 'file') {
            if ($request->hasFile('file_tugas')) {
                $file = $request->file('file_tugas');
                $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                $file->move(public_path('uploads/elearning/tugas'), $fileName);
                $filePath = 'uploads/elearning/tugas/' . $fileName;
            }
        } elseif ($request->tipe_lampiran == 'link') {
            $link = $request->link;
        }

        Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'due_date' => date('Y-m-d H:i:s', strtotime($request->due_date)),
            'file_path' => $filePath,
            'link' => $link,
            'guru_id' => $guru->id,
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $guru->mapel_id,
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil diumumkan!');
    }

    public function destroyTugas($id)
    {
        $tugas = Tugas::findOrFail($id);
        if ($tugas->file_path && file_exists(public_path($tugas->file_path))) {
            unlink(public_path($tugas->file_path));
        }
        $tugas->submissions()->delete();
        $tugas->delete();
        return redirect()->back()->with('warning', 'Tugas berhasil dihapus.');
    }

    public function submissions($id)
    {
        $tugas = Tugas::with(['kelas', 'mapel'])->findOrFail($id);
        $students = Siswa::where('kelas_id', $tugas->kelas_id)->orderBy('nama_siswa', 'asc')->get();

        foreach ($students as $student) {
            $student->submission = TugasSubmission::where('tugas_id', $tugas->id)
                ->where('siswa_id', $student->id)
                ->first();
        }

        return view('guru.elearning.submissions', compact('tugas', 'students'));
    }

    public function gradeSubmission(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'catatan_guru' => 'nullable|string',
        ]);

        $submission = TugasSubmission::findOrFail($id);
        $submission->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
        ]);

        return redirect()->back()->with('success', 'Nilai berhasil disimpan!');
    }

    // ==========================================
    // SISWA (STUDENT) ACTIONS
    // ==========================================

    public function siswaMateri(Request $request)
    {
        $siswa = $request->user()->siswa($request->user()->no_induk);
        if (!$siswa) {
            return redirect()->back()->with('warning', 'Data Siswa tidak ditemukan.');
        }

        $materi = Materi::with(['guru', 'mapel'])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalMateri = $materi->count();
        $readCount = 0;

        foreach ($materi as $m) {
            $isRead = \App\MateriRead::where('materi_id', $m->id)->where('siswa_id', $siswa->id)->exists();
            $m->is_read = $isRead;
            if ($isRead) {
                $readCount++;
            }
        }

        $progress = $totalMateri > 0 ? round(($readCount / $totalMateri) * 100) : 0;

        return view('siswa.elearning.materi', compact('materi', 'siswa', 'progress'));
    }

    public function tandaiMateriDibaca(Request $request, $materi_id)
    {
        $siswa = $request->user()->siswa($request->user()->no_induk);
        if (!$siswa) {
            return response()->json(['success' => false, 'message' => 'Data Siswa tidak ditemukan.']);
        }

        \App\MateriRead::firstOrCreate([
            'materi_id' => $materi_id,
            'siswa_id' => $siswa->id
        ]);

        return response()->json(['success' => true]);
    }

    public function siswaTugas(Request $request)
    {
        $siswa = $request->user()->siswa($request->user()->no_induk);
        if (!$siswa) {
            return redirect()->back()->with('warning', 'Data Siswa tidak ditemukan.');
        }

        $tugas = Tugas::with(['guru', 'mapel'])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('due_date', 'asc')
            ->get();

        foreach ($tugas as $t) {
            $t->submission = TugasSubmission::where('tugas_id', $t->id)
                ->where('siswa_id', $siswa->id)
                ->first();
        }

        return view('siswa.elearning.tugas', compact('tugas', 'siswa'));
    }

    public function submitTugas(Request $request, $tugas_id)
    {
        $request->validate([
            'file_submission' => 'required|file|max:10240', // max 10MB
            'catatan_siswa' => 'nullable|string',
        ]);

        $siswa = $request->user()->siswa($request->user()->no_induk);
        $tugas = Tugas::findOrFail($tugas_id);

        if (now()->gt(\Carbon\Carbon::parse($tugas->due_date))) {
            return redirect()->back()->with('warning', 'Batas waktu pengumpulan tugas ini telah terlewati!');
        }

        $filePath = null;
        if ($request->hasFile('file_submission')) {
            $file = $request->file('file_submission');
            $fileName = time() . '_' . $siswa->no_induk . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/elearning/submissions'), $fileName);
            $filePath = 'uploads/elearning/submissions/' . $fileName;
        }

        TugasSubmission::updateOrCreate(
            ['tugas_id' => $tugas_id, 'siswa_id' => $siswa->id],
            [
                'file_path' => $filePath,
                'catatan_siswa' => $request->catatan_siswa,
            ]
        );

        return redirect()->back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
