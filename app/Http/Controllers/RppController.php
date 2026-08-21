<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Kelas;
use App\Mapel;
use App\Rpp;
use App\Sekolah;
use App\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class RppController extends Controller
{
    /**
     * Tampilkan Daftar RPP / Modul Ajar Guru
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::with('mapel')->where('id_card', $user->id_card)->first();
        }

        $sekolah = Sekolah::first();
        $tapel = Tapel::where('status', 1)->first();
        $mapels = Mapel::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        $query = Rpp::with(['guru', 'mapel', 'kelas_relasi', 'tapel']);

        if ($user->role == 'Guru' && $guru) {
            $query->where('guru_id', $guru->id);
        }

        // Filter
        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $rpps = $query->orderBy('created_at', 'desc')->get();

        $totalRpp = $rpps->count();
        $aiCount = $rpps->where('tipe', 'ai_generated')->count();
        $uploadCount = $rpps->where('tipe', 'file_upload')->count();
        $manualCount = $rpps->where('tipe', 'manual')->count();

        return view('guru.rpp.index', compact(
            'rpps', 'guru', 'sekolah', 'tapel', 'mapels', 'kelas',
            'totalRpp', 'aiCount', 'uploadCount', 'manualCount'
        ));
    }

    /**
     * Halaman AI Generator RPP
     */
    public function generator(Request $request)
    {
        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::with('mapel')->where('id_card', $user->id_card)->first();
        }

        $sekolah = Sekolah::first();
        $tapel = Tapel::where('status', 1)->first();

        return view('guru.rpp.generator', compact('guru', 'sekolah', 'tapel'));
    }

    /**
     * Form Buat RPP Manual
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::with('mapel')->where('id_card', $user->id_card)->first();
        }

        $sekolah = Sekolah::first();
        $tapel = Tapel::where('status', 1)->first();
        $mapels = Mapel::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('guru.rpp.create', compact('guru', 'sekolah', 'tapel', 'mapels', 'kelas'));
    }

    /**
     * Simpan RPP ke Database (dari AI Generator atau Manual)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'topik' => 'nullable|string|max:255',
            'jenjang' => 'nullable|string|max:50',
            'kelas' => 'nullable|string|max:50',
            'fase' => 'nullable|string|max:50',
            'semester' => 'nullable|string|max:50',
            'mapel_id' => 'nullable|integer',
            'model_pembelajaran' => 'nullable|string|max:100',
            'alokasi_waktu' => 'nullable|string|max:100',
            'tipe' => 'nullable|string|max:30',
        ]);

        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::where('id_card', $user->id_card)->first();
        }

        $guruId = $guru ? $guru->id : ($request->input('guru_id') ?? null);
        $mapelId = $request->input('mapel_id');
        if (!$mapelId && $guru && $guru->mapel_id) {
            $mapelId = $guru->mapel_id;
        }

        $tapel = Tapel::where('status', 1)->first();

        $rpp = Rpp::create([
            'guru_id' => $guruId,
            'mapel_id' => $mapelId,
            'kelas_id' => $request->kelas_id,
            'tapel_id' => $tapel ? $tapel->id : null,
            'jenjang' => $request->jenjang ?? 'SMA/MA',
            'kelas' => $request->kelas ?? 'Kelas 10',
            'fase' => $request->fase ?? 'Fase E',
            'semester' => $request->semester ?? 'Ganjil',
            'judul' => $request->judul,
            'topik' => $request->topik ?? $request->judul,
            'alokasi_waktu' => $request->alokasi_waktu,
            'model_pembelajaran' => $request->model_pembelajaran,
            'tipe' => $request->tipe ?? 'ai_generated',
            'konten' => $request->konten,
            'status' => 'Selesai',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'RPP / Modul Ajar berhasil disimpan ke Akun Anda!',
                'data' => $rpp,
                'redirect' => route('rpp.show', $rpp->id)
            ]);
        }

        return redirect()->route('rpp.index')->with('success', 'RPP / Modul Ajar berhasil disimpan!');
    }

    /**
     * Upload File Dokumen RPP (PDF/DOCX)
     */
    public function uploadFile(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file_rpp' => 'required|file|mimes:pdf,doc,docx,odt,rtf|max:20480',
            'mapel_id' => 'nullable|integer',
            'kelas' => 'nullable|string|max:50',
            'semester' => 'nullable|string|max:50',
        ]);

        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::where('id_card', $user->id_card)->first();
        }

        $guruId = $guru ? $guru->id : ($request->input('guru_id') ?? null);
        $mapelId = $request->input('mapel_id');
        if (!$mapelId && $guru && $guru->mapel_id) {
            $mapelId = $guru->mapel_id;
        }

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file_rpp')) {
            $file = $request->file('file_rpp');
            $fileName = $file->getClientOriginalName();
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $fileName);
            $destPath = public_path('uploads/rpp');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $safeName);
            $filePath = 'uploads/rpp/' . $safeName;
        }

        $tapel = Tapel::where('status', 1)->first();

        Rpp::create([
            'guru_id' => $guruId,
            'mapel_id' => $mapelId,
            'kelas_id' => $request->kelas_id,
            'tapel_id' => $tapel ? $tapel->id : null,
            'jenjang' => $request->jenjang ?? 'SMA/MA',
            'kelas' => $request->kelas ?? 'Semua Kelas',
            'fase' => $request->fase ?? '-',
            'semester' => $request->semester ?? 'Ganjil',
            'judul' => $request->judul,
            'topik' => $request->topik ?? $request->judul,
            'alokasi_waktu' => $request->alokasi_waktu,
            'model_pembelajaran' => $request->model_pembelajaran ?? 'Dokumen Mandiri',
            'tipe' => 'file_upload',
            'file_path' => $filePath,
            'file_name' => $fileName,
            'status' => 'Selesai',
        ]);

        return redirect()->route('rpp.index')->with('success', 'Dokumen RPP berhasil diunggah!');
    }

    /**
     * Detail / Baca RPP
     */
    public function show($id)
    {
        $rpp = Rpp::with(['guru', 'mapel', 'kelas_relasi', 'tapel'])->findOrFail($id);
        $sekolah = Sekolah::first();

        return view('guru.rpp.show', compact('rpp', 'sekolah'));
    }

    /**
     * Edit RPP
     */
    public function edit($id)
    {
        $rpp = Rpp::findOrFail($id);
        $user = Auth::user();
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::where('id_card', $user->id_card)->first();
            if ($guru && $rpp->guru_id && $rpp->guru_id != $guru->id) {
                return redirect()->route('rpp.index')->with('warning', 'Anda tidak memiliki hak akses untuk mengedit RPP ini.');
            }
        }

        $sekolah = Sekolah::first();
        $tapel = Tapel::where('status', 1)->first();
        $mapels = Mapel::orderBy('nama_mapel', 'asc')->get();
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('guru.rpp.edit', compact('rpp', 'sekolah', 'tapel', 'mapels', 'kelas'));
    }

    /**
     * Update RPP
     */
    public function update(Request $request, $id)
    {
        $rpp = Rpp::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'topik' => 'nullable|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'semester' => 'nullable|string|max:50',
            'mapel_id' => 'nullable|integer',
            'konten' => 'nullable|string',
        ]);

        $rpp->judul = $request->judul;
        $rpp->topik = $request->topik ?? $rpp->topik;
        $rpp->kelas = $request->kelas ?? $rpp->kelas;
        $rpp->fase = $request->fase ?? $rpp->fase;
        $rpp->semester = $request->semester ?? $rpp->semester;
        if ($request->filled('mapel_id')) {
            $rpp->mapel_id = $request->mapel_id;
        }
        if ($request->has('konten')) {
            $rpp->konten = $request->konten;
        }
        $rpp->save();

        return redirect()->route('rpp.show', $rpp->id)->with('success', 'RPP / Modul Ajar berhasil diperbarui!');
    }

    /**
     * Hapus RPP
     */
    public function destroy($id)
    {
        $rpp = Rpp::findOrFail($id);
        $user = Auth::user();
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::where('id_card', $user->id_card)->first();
            if ($guru && $rpp->guru_id && $rpp->guru_id != $guru->id) {
                return redirect()->route('rpp.index')->with('warning', 'Anda tidak memiliki hak akses untuk menghapus RPP ini.');
            }
        }

        if ($rpp->file_path && file_exists(public_path($rpp->file_path))) {
            @unlink(public_path($rpp->file_path));
        }

        $rpp->delete();

        return redirect()->route('rpp.index')->with('success', 'RPP berhasil dihapus.');
    }

    /**
     * Download PDF dari RPP tersimpan
     */
    public function downloadPdf($id)
    {
        $rpp = Rpp::with(['guru', 'mapel'])->findOrFail($id);

        if ($rpp->tipe == 'file_upload' && $rpp->file_path && file_exists(public_path($rpp->file_path))) {
            return response()->download(public_path($rpp->file_path), $rpp->file_name ?? basename($rpp->file_path));
        }

        $content = $rpp->konten;
        $title = $rpp->judul;
        $sekolah = Sekolah::first();

        $pdf = PDF::loadView('guru.rpp.pdf', compact('content', 'title', 'sekolah', 'rpp'));
        $pdf->setPaper('a4', 'portrait');

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        return $pdf->download($safeTitle . '.pdf');
    }

    /**
     * Download Word dari RPP tersimpan
     */
    public function downloadWord($id)
    {
        $rpp = Rpp::with(['guru', 'mapel'])->findOrFail($id);

        if ($rpp->tipe == 'file_upload' && $rpp->file_path && file_exists(public_path($rpp->file_path))) {
            return response()->download(public_path($rpp->file_path), $rpp->file_name ?? basename($rpp->file_path));
        }

        $content = $rpp->konten;
        $title = $rpp->judul;

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        $filename = $safeTitle . '_' . date('Ymd_His') . '.doc';

        $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">';
        $html .= '<head><meta charset="utf-8"><title>' . htmlspecialchars($title) . '</title>';
        $html .= '<style>';
        $html .= 'body { font-family: "Calibri", "Arial", sans-serif; font-size: 11pt; line-height: 1.4; color: #111; margin: 20px; }';
        $html .= 'h1, h2, h3, h4 { color: #1a365d; margin-top: 14pt; margin-bottom: 4pt; }';
        $html .= 'table { border-collapse: collapse; width: 100%; margin: 10px 0; }';
        $html .= 'th, td { border: 1px solid #718096; padding: 6px 8px; text-align: left; font-size: 10pt; }';
        $html .= 'th { background-color: #edf2f7; font-weight: bold; }';
        $html .= '</style></head><body>';
        $html .= '<pre style="white-space: pre-wrap; font-family: \'Calibri\', sans-serif; font-size: 11pt;">' . htmlspecialchars($content) . '</pre>';
        $html .= '</body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * API Generator Endpoint
     */
    public function generate(Request $request)
    {
        $request->validate([
            'jenjang' => 'required|string',
            'kelas' => 'required|string',
            'fase' => 'required|string',
            'semester' => 'required|string',
            'mapel' => 'required|string',
            'cp' => 'required|string',
            'topik' => 'required|string',
            'karakteristik' => 'required|string',
            'profil' => 'required|array|min:1|max:3',
            'jml_pertemuan' => 'required|numeric|min:1',
            'jam_pertemuan' => 'required|string',
            'model' => 'required|string',
        ]);

        $sekolah = Sekolah::first();
        $namaSekolah = $sekolah ? $sekolah->nama_sekolah : 'Satuan Pendidikan';
        $namaKepsek = $sekolah ? $sekolah->kepala_sekolah : 'Kepala Sekolah';
        $nipKepsek = $sekolah && $sekolah->npsn ? 'NIP. ' . $sekolah->npsn : 'NIP. -';

        $guru = null;
        if (Auth::user()->role == 'Guru' && Auth::user()->id_card) {
            $guru = Guru::where('id_card', Auth::user()->id_card)->first();
        }
        $namaGuru = $guru ? $guru->nama_guru : Auth::user()->name;
        $nipGuru = $guru && $guru->nip ? 'NIP. ' . $guru->nip : 'NIP. -';

        // Ambil API Key Khusus RPP jika ada, atau gunakan default global
        $geminiKey = trim(env('RPP_GEMINI_API_KEY') ?: env('GEMINI_API_KEY'));
        $groqKey = trim(env('RPP_GROQ_API_KEY') ?: env('GROQ_API_KEY'));
        $openaiKey = trim(env('RPP_OPENAI_API_KEY') ?: env('OPENAI_API_KEY'));

        $rppContent = '';

        // Jika API Key tersedia, coba panggil AI
        if (!empty($geminiKey) || !empty($groqKey) || !empty($openaiKey)) {
            $promptAI = $this->buildAiPrompt($request->all(), $namaSekolah, $namaGuru, $namaKepsek);
            $rppContent = $this->callAiApi($promptAI, $geminiKey, $groqKey, $openaiKey);
        }

        // Jika AI tidak menghasilkan / API key kosong / offline, gunakan template engine cerdas kurikulum nasional
        if (empty($rppContent)) {
            $rppContent = $this->buildStandardRppDocument($request->all(), $namaSekolah, $namaGuru, $nipGuru, $namaKepsek, $nipKepsek);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'content' => $rppContent,
                'meta' => [
                    'topik' => $request->topik,
                    'mapel' => $request->mapel,
                    'kelas' => $request->kelas,
                    'jenjang' => $request->jenjang,
                    'fase' => $request->fase,
                    'semester' => $request->semester,
                    'model' => $request->model,
                    'alokasi_waktu' => $request->jml_pertemuan . ' Pertemuan x ' . $request->jam_pertemuan,
                ]
            ]
        ]);
    }

    public function exportPdf(Request $request)
    {
        $content = $request->input('content', '');
        $title = $request->input('title', 'RPP_Modul_Ajar');
        $sekolah = Sekolah::first();

        $pdf = PDF::loadView('guru.rpp.pdf', compact('content', 'title', 'sekolah'));
        $pdf->setPaper('a4', 'portrait');

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        return $pdf->stream($safeTitle . '.pdf');
    }

    public function exportWord(Request $request)
    {
        $content = $request->input('content', '');
        $title = $request->input('title', 'RPP_Modul_Ajar');

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        $filename = $safeTitle . '_' . date('Ymd_His') . '.doc';

        $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">';
        $html .= '<head><meta charset="utf-8"><title>' . htmlspecialchars($title) . '</title>';
        $html .= '<style>';
        $html .= 'body { font-family: "Calibri", "Arial", sans-serif; font-size: 11pt; line-height: 1.4; color: #111; margin: 20px; }';
        $html .= 'h1, h2, h3, h4 { color: #1a365d; margin-top: 14pt; margin-bottom: 4pt; }';
        $html .= 'table { border-collapse: collapse; width: 100%; margin: 10px 0; }';
        $html .= 'th, td { border: 1px solid #718096; padding: 6px 8px; text-align: left; font-size: 10pt; }';
        $html .= 'th { background-color: #edf2f7; font-weight: bold; }';
        $html .= '.header-box { text-align: center; border-bottom: 2px solid #2b6cb0; padding-bottom: 10px; margin-bottom: 15px; }';
        $html .= '.section-title { background-color: #ebf8ff; padding: 4px 8px; font-weight: bold; border-left: 4px solid #3182ce; margin-top: 15px; margin-bottom: 8px; }';
        $html .= '.signature-table { margin-top: 30px; border: none; }';
        $html .= '.signature-table td { border: none; padding: 10px; text-align: center; }';
        $html .= 'pre { font-family: "Courier New", monospace; font-size: 9.5pt; background: #f7fafc; padding: 8px; border: 1px dashed #cbd5e0; white-space: pre-wrap; }';
        $html .= '</style></head><body>';
        $html .= '<pre style="white-space: pre-wrap; font-family: \'Calibri\', sans-serif; font-size: 11pt;">' . htmlspecialchars($content) . '</pre>';
        $html .= '</body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function buildAiPrompt(array $data, string $namaSekolah, string $namaGuru, string $namaKepsek): string
    {
        $profilStr = implode(', ', $data['profil'] ?? []);
        $model = $data['model'] == 'Lainnya' ? ($data['model_lainnya'] ?? 'Model Pembelajaran Inovatif') : $data['model'];

        $formatif = [];
        if (!empty($data['fmt_pretest'])) $formatif[] = 'Pretest';
        if (!empty($data['fmt_kuis'])) $formatif[] = 'Kuis';
        if (!empty($data['fmt_observasi'])) $formatif[] = 'Observasi Sikap';
        if (!empty($data['fmt_unjuk_kerja'])) $formatif[] = 'Unjuk Kerja';
        $formatifStr = empty($formatif) ? 'Observasi & Pertanyaan Lisan' : implode(', ', $formatif);

        $sumatif = [];
        if (!empty($data['smt_proyek'])) $sumatif[] = 'Tugas Proyek';
        if (!empty($data['smt_unjuk_kinerja'])) $sumatif[] = 'Unjuk Kinerja';
        if (!empty($data['smt_tes_tertulis'])) {
            $sub = 'Tes Tertulis (';
            $subs = [];
            if (!empty($data['smt_pg'])) $subs[] = 'Pilihan Ganda ' . ($data['pg_count'] ?? '4 Opsi');
            if (!empty($data['smt_uraian'])) $subs[] = 'Uraian';
            $sub .= implode(', ', $subs) . ')';
            $sumatif[] = $sub;
        }
        $sumatifStr = empty($sumatif) ? 'Tes Tertulis Akhir Bab' : implode(', ', $sumatif);

        return "Buatkan dokumen RPP (Rencana Pelaksanaan Pembelajaran) / Modul Ajar Kurikulum Nasional (Deep Learning) yang SANGAT LENGKAP, PROFESIONAL, RINCI, DAN SIAP PAKAI.
Konfigurasi:
- Satuan Pendidikan: {$namaSekolah}
- Jenjang: {$data['jenjang']}
- Kelas / Fase: {$data['kelas']} / {$data['fase']}
- Semester: {$data['semester']}
- Mata Pelajaran: {$data['mapel']}
- Topik / Materi Pokok: {$data['topik']}
- Capaian Pembelajaran (CP): {$data['cp']}
- Karakteristik Peserta Didik: {$data['karakteristik']}
- Dimensi Profil Lulusan: {$profilStr}
- Alokasi Waktu: {$data['jml_pertemuan']} Pertemuan x {$data['jam_pertemuan']}
- Model Pembelajaran: {$model}
- Asesmen Formatif: {$formatifStr}
- Asesmen Sumatif: {$sumatifStr}
- Nama Guru: {$namaGuru}
- Kepala Sekolah: {$namaKepsek}

Struktur Dokumen Wajib:
1. Header Dokumen & Identitas Lengkap
2. A. IDENTIFIKASI (Karakteristik Siswa, Analisis Mapel: Pengetahuan Esensial, Aplikatif, Nilai & Karakter, Dimensi Profil Lulusan)
3. B. DESAIN PEMBELAJARAN (Tujuan Pembelajaran ABCD & Taksonomi Bloom C1-C6, Praktik Pedagogis Sintaks Model, Lingkungan Belajar, Pemanfaatan Digital)
4. C. PENGALAMAN BELAJAR LENGKAP (Rinci untuk Pertemuan 1 sampai {$data['jml_pertemuan']}, terdiri dari: Pendahuluan [Pertanyaan Pemantik, Apersepsi], Kegiatan Inti [Sintaks Model + Fase Deep Learning: Memahami, Mengaplikasi, Merefleksi], Penutup [Refleksi, Penugasan])
5. D. ASESMEN (Formatif & Sumatif)
6. Tanda Tangan Pengesahan (Kepala Sekolah & Guru Mapel)
7. LAMPIRAN 1: Lembar Kerja Peserta Didik (LKPD) Lengkap per Pertemuan (Tugas/Langkah Kerja, Studi Kasus/Cerita Kontekstual, Tabel ASCII rapi, dan tag [PROMPT GAMBAR: ...])
8. LAMPIRAN 2: Lampiran Asesmen Formatif (Pertanyaan Pretest, Kuis Pilihan Ganda beserta Kunci Jawaban & Pembahasan)
9. LAMPIRAN 3: Lampiran Asesmen Sumatif (Rubrik Penilaian Proyek skor 1-4, Soal Tes Tertulis PG {$data['pg_count']} beserta Kunci Jawaban, Soal Uraian HOTS beserta Pedoman Penskoran skor 1-4)
10. LAMPIRAN 4: Tag [ILUSTRASI: ...] Konsep Materi.

Sajikan output dalam teks terstruktur rapi, elegan, dan komprehensif.";
    }

    private function callAiApi(string $prompt, string $geminiKey, string $groqKey, string $openaiKey): string
    {
        $systemPrompt = "Kamu adalah Pakar Desain Kurikulum Pendidikan Nasional Indonesia, Konsultan Pembelajaran Deep Learning, dan Senior Web & Instructional Designer. Buat dokumen RPP / Modul Ajar resmi yang sangat komprehensif, terstruktur rapi, kaya konten pedagogik, dan langsung siap dipakai oleh guru.";

        // 1. Coba OpenAI API jika key khusus RPP diisi
        if (!empty($openaiKey)) {
            try {
                $openAiUrl = 'https://api.openai.com/v1/chat/completions';
                $openAiData = [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.4,
                ];

                $ch = curl_init($openAiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($openAiData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $openaiKey,
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 90);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode >= 200 && $httpCode < 300 && $response) {
                    $json = json_decode($response, true);
                    $result = $json['choices'][0]['message']['content'] ?? '';
                    if (!empty(trim($result))) {
                        return trim($result);
                    }
                }
            } catch (\Exception $e) {
                // Fallback ke provider berikutnya jika kuota OpenAI habis
            }
        }

        // 2. Coba Gemini API (Google gemini-3.6-flash / gemini-flash-latest)
        if (!empty($geminiKey)) {
            $geminiModels = ['gemini-3.6-flash', 'gemini-flash-latest', 'gemini-2.5-flash', 'gemini-pro-latest'];
            foreach ($geminiModels as $gModel) {
                try {
                    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$gModel}:generateContent?key=" . $geminiKey;
                    $payload = [
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    ['text' => $systemPrompt . "\n\n" . $prompt]
                                ]
                            ]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.4,
                            'maxOutputTokens' => 8192,
                        ]
                    ];

                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 90);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode >= 200 && $httpCode < 300 && $response) {
                        $json = json_decode($response, true);
                        $result = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                        if (!empty(trim($result))) {
                            return trim($result);
                        }
                    }
                } catch (\Exception $e) {
                    // Try next Gemini model
                }
            }
        }

        // 3. Coba Groq API (Llama 3.3 70B / DeepSeek)
        if (!empty($groqKey)) {
            try {
                $groqUrl = 'https://api.groq.com/openai/v1/chat/completions';
                $groqData = [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.4,
                    'max_tokens' => 8000,
                ];

                $ch = curl_init($groqUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($groqData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $groqKey,
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 90);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode >= 200 && $httpCode < 300 && $response) {
                    $json = json_decode($response, true);
                    $result = $json['choices'][0]['message']['content'] ?? '';
                    if (!empty(trim($result))) {
                        return trim($result);
                    }
                }
            } catch (\Exception $e) {
                // Fallback
            }
        }

        return '';
    }

    public function buildStandardRppDocument(array $data, string $namaSekolah, string $namaGuru, string $nipGuru, string $namaKepsek, string $nipKepsek): string
    {
        $jenjang = $data['jenjang'] ?? 'SMA/MA';
        $kelas = $data['kelas'] ?? 'Kelas 10';
        $fase = $data['fase'] ?? 'Fase E';
        $semester = $data['semester'] ?? 'Semester 1';
        $mapel = $data['mapel'] ?? 'Mata Pelajaran';
        $cp = $data['cp'] ?? 'Peserta didik mampu memahami dan menerapkan konsep materi secara kontekstual.';
        $topik = $data['topik'] ?? 'Materi Pokok Pembelajaran';
        $karakteristik = $data['karakteristik'] ?? 'Peserta didik memiliki gaya belajar bervariasi (visual, auditori, kinestetik) dan antusias terhadap pembelajaran kontekstual.';
        $profil = $data['profil'] ?? ['Penalaran kritis', 'Kreativitas', 'Kolaborasi'];
        $profilStr = implode(', ', $profil);
        $jmlPertemuan = (int)($data['jml_pertemuan'] ?? 2);
        $jamPertemuan = $data['jam_pertemuan'] ?? '2 JP (2 x 45 Menit)';
        $model = $data['model'] == 'Lainnya' ? ($data['model_lainnya'] ?? 'Model Pembelajaran Inovatif') : ($data['model'] ?? 'Problem Based Learning');
        $pgCount = $data['pg_count'] ?? '4 Opsi (A,B,C,D)';
        $is5Opsi = strpos($pgCount, '5 Opsi') !== false;

        $tglSekarang = date('d') . ' ' . $this->getNamaBulan((int)date('m')) . ' ' . date('Y');

        $out = "";
        $out .= "================================================================================\n";
        $out .= "             RENCANA PELAKSANAAN PEMBELAJARAN (RPP) / MODUL AJAR                \n";
        $out .= "                        KURIKULUM NASIONAL - DEEP LEARNING                     \n";
        $out .= "================================================================================\n\n";

        $out .= "IDENTITAS MODUL:\n";
        $out .= "Satuan Pendidikan   : " . $namaSekolah . "\n";
        $out .= "Jenjang / Fase      : " . $jenjang . " / " . $fase . " (" . $kelas . ")\n";
        $out .= "Mata Pelajaran      : " . $mapel . "\n";
        $out .= "Semester / TP       : " . $semester . " / " . date('Y') . "/" . (date('Y') + 1) . "\n";
        $out .= "Materi Pokok / Topik: " . $topik . "\n";
        $out .= "Alokasi Waktu       : " . $jmlPertemuan . " Pertemuan x " . $jamPertemuan . "\n";
        $out .= "Model Pembelajaran  : " . $model . "\n";
        $out .= "Penyusun / Guru     : " . $namaGuru . "\n\n";

        // BAGIAN A: IDENTIFIKASI
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "A. IDENTIFIKASI KEBUTUHAN & PROFIL BELAJAR\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Karakteristik Peserta Didik:\n";
        $out .= "   " . $karakteristik . "\n\n";
        $out .= "2. Analisis Struktur Keilmuan Mata Pelajaran:\n";
        $out .= "   a. Pengetahuan Esensial : Prinsip dasar dan konsep kunci " . $topik . " yang relevan.\n";
        $out .= "   b. Pengetahuan Aplikatif: Kemampuan memecahkan masalah kontekstual berbasis " . $topik . ".\n";
        $out .= "   c. Nilai & Karakter     : Mengembangkan etika berpikir saintifik, kejujuran, dan kemandirian.\n\n";
        $out .= "3. Dimensi Profil Lulusan yang Dikembangkan:\n";
        $out .= "   " . $profilStr . "\n\n";

        // BAGIAN B: DESAIN PEMBELAJARAN
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "B. DESAIN PEMBELAJARAN (DEEP LEARNING)\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Capaian Pembelajaran (CP):\n";
        $out .= "   \"" . $cp . "\"\n\n";
        $out .= "2. Tujuan Pembelajaran (ABCD Criteria):\n";
        $out .= "   a. Melalui eksplorasi materi dan diskusi (Condition), peserta didik (Audience) mampu\n";
        $out .= "      menganalisis prinsip utama " . $topik . " (Behavior) dengan tepat dan mendalam (Degree) [C4].\n";
        $out .= "   b. Melalui kegiatan penyelidikan berbasis " . $model . " (Condition), peserta didik (Audience)\n";
        $out .= "      dapat merancang solusi inovatif terhadap permasalahan nyata (Behavior) secara terstruktur (Degree) [C6].\n";
        $out .= "   c. Melalui presentasi dan refleksi terbimbing (Condition), peserta didik (Audience)\n";
        $out .= "      mampu merefleksikan proses belajar serta menginternalisasi dimensi " . $profilStr . " (Behavior) dengan baik [Afektif].\n\n";
        $out .= "3. Praktik Pedagogis (Sintaks " . $model . "):\n";
        $out .= "   - Fase 1: Orientasi masalah kontekstual & pembentukan pertanyaan pemantik.\n";
        $out .= "   - Fase 2: Pengorganisasian kelompok belajar dan investigasi mandiri/kolaboratif.\n";
        $out .= "   - Fase 3: Pengembangan karya / solusi dan penyajian hasil eksplorasi.\n";
        $out .= "   - Fase 4: Analisis, evaluasi proses penyelesaian masalah, dan refleksi mendalam.\n\n";
        $out .= "4. Lingkungan Belajar & Pemanfaatan Digital:\n";
        $out .= "   - Ruang kelas interaktif dan kolaboratif dengan akses bahan ajar digital / LMS.\n";
        $out .= "   - Pemanfaatan media multimedia interaktif, LKPD digital, dan perangkat asesmen real-time.\n\n";

        // BAGIAN C: PENGALAMAN BELAJAR
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "C. PENGALAMAN BELAJAR (SKENARIO PEMBELAJARAN)\n";
        $out .= "--------------------------------------------------------------------------------\n";

        for ($p = 1; $p <= $jmlPertemuan; $p++) {
            $out .= "### PERTEMUAN KE-" . $p . " (" . $jamPertemuan . ")\n";
            $out .= "1. Kegiatan Pendahuluan (15 Menit):\n";
            $out .= "   - Guru membuka pembelajaran dengan salam, doa bersama, dan presensi.\n";
            $out .= "   - Apersepsi: Guru mengaitkan materi pertemuan sebelumnya dengan tantangan nyata seputar " . $topik . ".\n";
            $out .= "   - Pertanyaan Pemantik: \"Bagaimana konsep " . $topik . " dapat membantu kita memecahkan masalah di sekitar kita?\"\n";
            $out .= "   - Penyampaian tujuan pembelajaran, alur kegiatan, dan aspek asesmen.\n\n";
            $out .= "2. Kegiatan Inti (" . $model . " + Tahapan Deep Learning) (60 Menit):\n";
            $out .= "   - Tahap Memahami (Meaningful Learning):\n";
            $out .= "     * Peserta didik mengamati fenomena / studi kasus kontekstual terkait " . $topik . ".\n";
            $out .= "     * Guru memfasilitasi tanya jawab interaktif untuk menstimulasi nalar kritis.\n";
            $out .= "   - Tahap Mengaplikasi (Mindful Learning):\n";
            $out .= "     * Peserta didik berkolaborasi dalam kelompok kecil menyelesaikan tugas pada LKPD Pertemuan " . $p . ".\n";
            $out .= "     * Guru melakukan scaffolding dan observasi formatif berkelanjutan.\n";
            $out .= "   - Tahap Merefleksi & Menyajikan (Joyful Learning):\n";
            $out .= "     * Perwakilan kelompok mempresentasikan hasil investigasi atau solusi yang dibuat.\n";
            $out .= "     * Kelompok lain memberikan tanggapan, apresiasi, dan umpan balik konstruktif.\n\n";
            $out .= "3. Kegiatan Penutup (15 Menit):\n";
            $out .= "   - Guru bersama peserta didik merangkum poin-poin esensial pembelajaran hari ini.\n";
            $out .= "   - Refleksi 3-2-1: (3 Hal yang dipahami, 2 Hal yang menarik, 1 Pertanyaan lanjutan).\n";
            $out .= "   - Guru memberikan umpan balik penguatan dan menyampaikan topik pertemuan berikutnya.\n";
            $out .= "   - Pembelajaran ditutup dengan doa dan salam.\n\n";
        }

        // BAGIAN D: ASESMEN
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "D. RANCANGAN ASESMEN PEMBELAJARAN\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Asesmen Formatif (Untuk Peningkatan Proses Belajar):\n";
        $out .= "   - Awal Pembelajaran : Pertanyaan pemantik dan tes diagnostik singkat pengetahuan prasyarat.\n";
        $out .= "   - Proses Pembelajaran: Observasi keterlibatan diskusi, lembar kerja kelompok (LKPD), kuis berkala.\n\n";
        $out .= "2. Asesmen Sumatif (Untuk Mengukur Ketercapaian Kompetensi):\n";
        $out .= "   - Tes Tertulis : Soal pilihan ganda (" . $pgCount . ") dan soal uraian berbasis HOTS.\n";
        $out .= "   - Penilaian Unjuk Kinerja / Proyek: Portofolio laporan hasil penyelidikan kelompok.\n\n";

        // TANDA TANGAN PENGESAHAN
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "PENGESAHAN DOKUMEN PERANGKAT AJAR\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "Mengetahui,                                       Dibuat di  : " . ($sekolah ? $sekolah->kabupaten ?? 'Sekolah' : 'Sekolah') . "\n";
        $out .= "Kepala " . $namaSekolah . "                        Pada Tanggal: " . $tglSekarang . "\n";
        $out .= "                                                  Guru Mata Pelajaran,\n\n\n\n";
        $out .= "( " . $namaKepsek . " )                             ( " . $namaGuru . " )\n";
        $out .= $nipKepsek . "                                      " . $nipGuru . "\n\n";

        // LAMPIRAN 1: LKPD
        $out .= "================================================================================\n";
        $out .= "LAMPIRAN 1: LEMBAR KERJA PESERTA DIDIK (LKPD)\n";
        $out .= "================================================================================\n";
        for ($p = 1; $p <= min($jmlPertemuan, 3); $p++) {
            $out .= "### LKPD PERTEMUAN " . $p . ": Eksplorasi Konsep " . $topik . "\n";
            $out .= "Nama Kelompok : ...................................\n";
            $out .= "Anggota       : 1. ....................  2. ....................\n";
            $out .= "                3. ....................  4. ....................\n";
            $out .= "Kelas / Fase  : " . $kelas . " / " . $fase . "\n\n";
            $out .= "A. Stimulus & Kasus Kontekstual:\n";
            $out .= "   Cermati skenario permasalahan di bawah ini mengenai penerapan " . $topik . ":\n";
            $out .= "   [Studi Kasus: Dalam situasi nyata, sering dijumpai tantangan implementasi sistem yang tidak efisien.\n";
            $out .= "    Dibutuhkan pendekatan berbasis saintifik untuk menganalisis variabel penyebab serta merumuskan strategi inovatif.]\n\n";
            $out .= "B. Langkah Kerja & Penyelidikan:\n";
            $out .= "   1. Identifikasikan minimal 3 akar masalah dari kasus di atas!\n";
            $out .= "   2. Hubungkan fenomena tersebut dengan konsep utama " . $topik . "!\n";
            $out .= "   3. Rancanglah alternatif solusi menggunakan pendekatan " . $model . "!\n\n";
            $out .= "C. Tabel Lembar Kerja Analisis:\n";
            $out .= "+-------------------+--------------------------------+------------------------------------------+\n";
            $out .= "| No | Aspek Analisis | Temuan / Fakta Data           | Gagasan Solusi Rekomendasi               |\n";
            $out .= "+----+----------------+--------------------------------+------------------------------------------+\n";
            $out .= "| 1. | Identifikasi   |                                |                                          |\n";
            $out .= "| 2. | Analisis Sebab |                                |                                          |\n";
            $out .= "| 3. | Rekomendasi    |                                |                                          |\n";
            $out .= "+----+----------------+--------------------------------+------------------------------------------+\n";
            $out .= "[PROMPT GAMBAR: Diagram alur kerja investigasi peserta didik menyelesaikan tugas LKPD " . $topik . "]\n\n";
        }

        // LAMPIRAN 2: ASESMEN FORMATIF
        $out .= "================================================================================\n";
        $out .= "LAMPIRAN 2: INSTRUMEN ASESMEN FORMATIF\n";
        $out .= "================================================================================\n";
        $out .= "A. Lembar Observasi Sikap & Profil Lulusan (" . $profilStr . "):\n";
        $out .= "+----+-------------------------+--------------------+---------------+---------------------------+\n";
        $out .= "| No | Nama Peserta Didik      | Bernalar Kritis    | Gotong Royong | Kemandirian Belajar       |\n";
        $out .= "+----+-------------------------+--------------------+---------------+---------------------------+\n";
        $out .= "| 1. |                         | [  ] SB [  ] B [  ] C| [ ] SB [ ] B  | [  ] SB [  ] B [  ] C     |\n";
        $out .= "| 2. |                         | [  ] SB [  ] B [  ] C| [ ] SB [ ] B  | [  ] SB [  ] B [  ] C     |\n";
        $out .= "+----+-------------------------+--------------------+---------------+---------------------------+\n\n";

        // LAMPIRAN 3: ASESMEN SUMATIF
        $out .= "================================================================================\n";
        $out .= "LAMPIRAN 3: INSTRUMEN ASESMEN SUMATIF (KISI-KISI, SOAL & RUBRIK)\n";
        $out .= "================================================================================\n";
        $out .= "A. Rubrik Penilaian Proyek / Kinerja Kelompok:\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| Kriteria Penilaian  | Deskripsi Capaian Kinerja (Skor 1 - 4)                                  |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 1. Pemahaman Konsep | Skor 4: Penguasaan sangat mendalam, akurat, dan tanpa miskonsepsi.     |\n";
        $out .= "|                     | Skor 3: Penguasaan konsep baik dengan sedikit kekeliruan minor.         |\n";
        $out .= "|                     | Skor 2: Penguasaan konsep cukup, terdapat beberapa miskonsepsi dasar.   |\n";
        $out .= "|                     | Skor 1: Belum menunjukkan pemahaman konsep yang memadai.               |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 2. Kreativitas &    | Skor 4: Solusi sangat orisinal, aplikatif, dan berdampak nyata.        |\n";
        $out .= "|    Inovasi Solusi   | Skor 3: Solusi inovatif dan dapat diterapkan secara logis.             |\n";
        $out .= "|                     | Skor 2: Solusi standar dan meniru contoh yang sudah ada.              |\n";
        $out .= "|                     | Skor 1: Gagasan solusi belum terstruktur atau tidak relevan.           |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 3. Kolaborasi &     | Skor 4: Sangat aktif, komunikatif, dan memimpin kerja kelompok.         |\n";
        $out .= "|    Komunikasi       | Skor 3: Berpartisipasi aktif dalam pembagian tugas kelompok.            |\n";
        $out .= "|                     | Skor 2: Berpartisipasi hanya jika diminta atau diarahkan guru.          |\n";
        $out .= "|                     | Skor 1: Pasif dan kurang bekerja sama dalam kelompok.                   |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "Pedoman Nilai Akhir = (Total Skor Diperoleh / 12) x 100\n\n";

        $out .= "B. Naskah Soal Tes Tertulis Pilihan Ganda:\n";
        $out .= "1. Berdasarkan prinsip " . $topik . ", faktor utama yang menentukan keberhasilan solusi dalam konteks nyata adalah...\n";
        $out .= "   A. Sintesis antara konsep teoritis dan kemampuan eksekusi pemecahan masalah\n";
        $out .= "   B. Kecepatan tanpa memedulikan akurasi data\n";
        $out .= "   C. Penggunaan satu sudut pandang tanpa uji silang fakta\n";
        $out .= "   D. Pembatasan ruang kreasi dan penyelidikan mandiri\n";
        if ($is5Opsi) $out .= "   E. Eliminasi tahap verifikasi dan evaluasi\n";
        $out .= "   Kunci: A | Pembahasan: Integrasi teori dan praktik merupakan esensi pembelajaran mendalam.\n\n";

        $out .= "2. Pada proses investigasi masalah " . $topik . ", langkah paling kritis yang harus dilakukan saat menemukan anomali data adalah...\n";
        $out .= "   A. Mengubah data agar sesuai dengan hipotesis awal\n";
        $out .= "   B. Menguji ulang hipotesis dengan pengumpulan bukti tambahan dan triangulasi fakta\n";
        $out .= "   C. Menghentikan investigasi dan menyimpulkan secara sepihak\n";
        $out .= "   D. Mengabaikan anomali data yang tidak sesuai dengan teori\n";
        if ($is5Opsi) $out .= "   E. Menyerahkan seluruh analisis kepada kelompok lain tanpa verifikasi\n";
        $out .= "   Kunci: B | Pembahasan: Pendekatan saintifik menuntut verifikasi data empiris berkelanjutan.\n\n";

        $out .= "C. Soal Uraian Berpikir Tingkat Tinggi (HOTS):\n";
        $out .= "Soal 1: Analisislah sebuah studi kasus nyata di lingkungan sekitarmu yang berkaitan dengan " . $topik . "!\n";
        $out .= "        Jelaskan tantangan yang dihadapi serta rancanglah solusi inovatif berbasis pendekatan " . $model . "!\n";
        $out .= "Pedoman Penskoran Uraian (Skor Maksimal 10):\n";
        $out .= "- Ketepatan identifikasi kasus & relevansi data: Skor 1 - 3\n";
        $out .= "- Kedalaman analisis sebab-akibat & nalar kritis: Skor 1 - 4\n";
        $out .= "- Orisinalitas & kelayakan solusi yang dirancang: Skor 1 - 3\n\n";

        // LAMPIRAN 4: ILUSTRASI
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "LAMPIRAN 4: ILUSTRASI & MEDIA VISUAL PEMBELAJARAN\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "[ILUSTRASI: Peta Konsep Visual Materi " . $topik . " - Menghubungkan Capaian Pembelajaran, Aktivitas Eksplorasi LKPD, dan Penerapan Solusi Nyata di Masyarakat]\n";
        $out .= "================================================================================\n";
        $out .= "                              -- AKHIR DOKUMEN MODUL AJAR --                    \n";
        $out .= "================================================================================\n";

        return $out;
    }

    private function getNamaBulan(int $bulan): string
    {
        $nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $nama[$bulan] ?? 'Januari';
    }
}
