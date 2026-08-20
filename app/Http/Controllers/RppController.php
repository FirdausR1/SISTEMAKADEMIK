<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Sekolah;
use App\Tapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class RppController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $guru = null;
        if ($user->role == 'Guru' && $user->id_card) {
            $guru = Guru::with('mapel')->where('id_card', $user->id_card)->first();
        }

        $sekolah = Sekolah::first();
        $tapel = Tapel::where('status', 1)->first();

        return view('guru.rpp.index', compact('guru', 'sekolah', 'tapel'));
    }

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

        $geminiKey = trim(env('GEMINI_API_KEY'));
        $openaiKey = trim(env('OPENAI_API_KEY'));

        $rppContent = '';

        // Jika API Key tersedia, coba panggil AI
        if (!empty($geminiKey) || !empty($openaiKey)) {
            $promptAI = $this->buildAiPrompt($request->all(), $namaSekolah, $namaGuru, $namaKepsek);
            $rppContent = $this->callAiApi($promptAI, $geminiKey, $openaiKey);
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

    private function callAiApi(string $prompt, string $geminiKey, string $openaiKey): string
    {
        $systemPrompt = "Kamu adalah Pakar Desain Kurikulum Pendidikan Nasional Indonesia, Konsultan Pembelajaran Deep Learning, dan Senior Web & Instructional Designer. Buat dokumen RPP / Modul Ajar resmi yang sangat komprehensif, terstruktur rapi, kaya konten pedagogik, dan langsung siap dipakai oleh guru.";

        // Coba Gemini API
        if (!empty($geminiKey)) {
            try {
                $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $geminiKey;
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
                // Lanjut ke fallback
            }
        }

        // Coba OpenAI API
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
        $out .= "                    RENCANA PELAKSANAAN PEMBELAJARAN (RPP) / MODUL AJAR        \n";
        $out .= "                          KURIKULUM NASIONAL - DEEP LEARNING                    \n";
        $out .= "================================================================================\n\n";

        $out .= "I. IDENTITAS MODUL\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "Satuan Pendidikan   : " . $namaSekolah . "\n";
        $out .= "Jenjang Pendidikan  : " . $jenjang . "\n";
        $out .= "Fase / Kelas        : " . $fase . " / " . $kelas . "\n";
        $out .= "Mata Pelajaran      : " . $mapel . "\n";
        $out .= "Materi Pokok / Topik: " . $topik . "\n";
        $out .= "Semester / Tahun    : " . $semester . " / " . date('Y') . "/" . (date('Y') + 1) . "\n";
        $out .= "Alokasi Waktu       : " . $jmlPertemuan . " Pertemuan (" . $jmlPertemuan . " x " . $jamPertemuan . ")\n";
        $out .= "Penyusun / Guru     : " . $namaGuru . "\n";
        $out .= "--------------------------------------------------------------------------------\n\n";

        $out .= "A. IDENTIFIKASI & ANALISIS AWAL\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Karakteristik Peserta Didik:\n";
        $out .= "   - " . $karakteristik . "\n";
        $out .= "   - Kebutuhan Pembelajaran: Memerlukan pendekatan berdiferensiasi konten dan proses,\n";
        $out .= "     mengintegrasikan pengalaman langsung, visualisasi konseptual, dan kolaborasi aktif.\n\n";

        $out .= "2. Analisis Struktur Mata Pelajaran:\n";
        $out .= "   a. Pengetahuan Esensial (Faktual & Konseptual):\n";
        $out .= "      Memahami definisi, struktur, prinsip kerja, dan konsep fundamental mengenai " . $topik . ".\n";
        $out .= "   b. Pengetahuan Aplikatif & Prosedural:\n";
        $out .= "      Mampu menganalisis fenomena riil, mengolah data kasus, dan memecahkan permasalahan " . $topik . " dalam kehidupan sehari-hari.\n";
        $out .= "   c. Nilai & Karakter:\n";
        $out .= "      Menumbuhkan ketelitian, tanggung jawab ilmiah, integritas, dan kepedulian lingkungan.\n\n";

        $out .= "3. Dimensi Profil Lulusan yang Dikembangkan:\n";
        foreach ($profil as $p) {
            $out .= "   - " . $p . ": Diintegrasikan dalam diskusi terarah, eksplorasi mandiri, dan penyelesaian masalah.\n";
        }
        $out .= "--------------------------------------------------------------------------------\n\n";

        $out .= "B. DESAIN PEMBELAJARAN\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Capaian Pembelajaran (CP):\n";
        $out .= "   \"" . $cp . "\"\n\n";

        $out .= "2. Tujuan Pembelajaran (TP) - Terintegrasi ABCD & Taksonomi Bloom:\n";
        $out .= "   a. Melalui pengamatan fenomena dan studi kasus kontekstual, peserta didik mampu\n";
        $out .= "      mengidentifikasi konsep dasar " . $topik . " secara tepat dan sistematis (C2/C3).\n";
        $out .= "   b. Melalui kegiatan diskusi kelompok dan penyelidikan terpandu, peserta didik mampu\n";
        $out .= "      menganalisis faktor penyebab dan dampak terkait " . $topik . " dengan kritis (C4).\n";
        $out .= "   c. Melalui penugasan LKPD dan proyek kolaboratif, peserta didik mampu merancang\n";
        $out .= "      solusi inovatif serta mempresentasikannya dengan percaya diri (C5/C6).\n\n";

        $out .= "3. Praktik Pedagogis (Model & Pendekatan):\n";
        $out .= "   - Model Pembelajaran : " . $model . "\n";
        $out .= "   - Pendekatan         : Deep Learning (Mindful, Meaningful, Joyful Learning), Saintifik & Konstruktivisme\n";
        $out .= "   - Metode             : Tanya Jawab Interaktif, Diskusi Kelompok, Studi Kasus, Praktik Terbimbing, Presentasi\n\n";

        $out .= "4. Lingkungan Belajar, Sarana, & Pemanfaatan Media Digital:\n";
        $out .= "   - Lingkungan Belajar: Ruang kelas kolaboratif, laboratorium/ruang multimedia, dan lingkungan sekolah.\n";
        $out .= "   - Media & Alat      : LCD Proyektor, Laptop/Smartphone, LKPD Digital, Slide Presentasi, Papan Tulis.\n";
        $out .= "   - Sumber Belajar    : Buku Teks Kurikulum Nasional, Portal Rumah Belajar / Platform Merdeka Mengajar, Bahan Ajar Digital.\n";
        $out .= "--------------------------------------------------------------------------------\n\n";

        $out .= "C. PENGALAMAN BELAJAR (SKENARIO PEMBELAJARAN PER PERTEMUAN)\n";
        $out .= "================================================================================\n";

        for ($i = 1; $i <= $jmlPertemuan; $i++) {
            $out .= "--- PERTEMUAN KE-" . $i . " (" . $jamPertemuan . ") ---\n";
            $out .= "Topik Sub-Materi: Eksplorasi & Pendalaman " . $topik . " (Bagian " . $i . ")\n\n";

            $out .= "1. KEGIATAN PENDAHULUAN (15% Alokasi Waktu)\n";
            $out .= "   a. Orientasi & Kesadaran Penuh (Mindful):\n";
            $out .= "      - Guru menyapa siswa dengan hangat, mengajak berdoa bersama, dan memeriksa kehadiran siswa.\n";
            $out .= "      - Guru memandu teknik pernapasan / mindfulness 1 menit untuk memfokuskan atensi belajar siswa.\n";
            $out .= "   b. Apersepsi & Kaitan Nyata (Meaningful):\n";
            $out .= "      - Guru mengaitkan pembelajaran sebelumnya dengan relevansi materi " . $topik . " pada situasi terkini.\n";
            $out .= "   c. Pertanyaan Pemantik:\n";
            $out .= "      - \"Pernahkah kalian memikirkan bagaimana konsep " . $topik . " bekerja dan berpengaruh langsung dalam kehidupan kita sehari-hari?\"\n";
            $out .= "      - \"Apa tantangan terbesar yang muncul jika kita tidak memahami sistem " . $topik . " dengan benar?\"\n";
            $out .= "   d. Motivasi & Penyampaian Tujuan:\n";
            $out .= "      - Guru menyampaikan tujuan pembelajaran, alur kegiatan hari ini, dan kriteria penilaian.\n\n";

            $out .= "2. KEGIATAN INTI (70% Alokasi Waktu) - Sintaks " . $model . " & Deep Learning:\n";
            $out .= "   a. Fase 1: Orientasi Siswa pada Masalah (Memahami - Mindful Learning)\n";
            $out .= "      - Siswa mengamati tayangan visual/studi kasus kontekstual seputar " . $topik . ".\n";
            $out .= "      - Siswa mencatat poin-poin krusial dan mengajukan hipotesis awal berdasarkan pengamatan.\n";
            $out .= "   b. Fase 2: Mengorganisasi Siswa untuk Belajar (Mengaplikasi - Meaningful Learning)\n";
            $out .= "      - Siswa dibagi menjadi kelompok heterogen (4-5 siswa per kelompok).\n";
            $out .= "      - Guru membagikan LKPD Pertemuan " . $i . " dan menjelaskan langkah kerja investigasi.\n";
            $out .= "   c. Fase 3: Membimbing Penyelidikan Mandiri & Kelompok\n";
            $out .= "      - Siswa berkolaborasi mengumpulkan data, referensi literatur, dan menguji solusi permasalahan.\n";
            $out .= "      - Guru melakukan scaffolding dan observasi formatif berkelanjutan untuk membantu kelompok yang memerlukan bantuan.\n";
            $out .= "   d. Fase 4: Mengembangkan & Menyajikan Hasil Karya (Joyful Learning)\n";
            $out .= "      - Setiap kelompok merumuskan kesimpulan terstruktur pada lembar kerja / media presentasi.\n";
            $out .= "      - Perwakilan kelompok mempresentasikan temuan mereka di depan kelas dengan antusias.\n";
            $out .= "   e. Fase 5: Menganalisis & Mengevaluasi Proses Pemecahan Masalah (Merefleksi)\n";
            $out .= "      - Kelompok lain memberikan tanggapan, apresiasi, dan pertanyaan kritis.\n";
            $out .= "      - Guru memberikan penguatan konsep, meluruskan miskonsepsi, dan menyimpulkan bersama.\n\n";

            $out .= "3. KEGIATAN PENUTUP (15% Alokasi Waktu)\n";
            $out .= "   a. Rangkuman Bersama: Siswa bersama guru menyimpulkan poin-poin utama materi " . $topik . ".\n";
            $out .= "   b. Refleksi Deep Learning: Siswa mengisi lembar refleksi (3-2-1: 3 hal baru dipelajari, 2 hal menarik, 1 pertanyaan yang masih tersisa).\n";
            $out .= "   c. Tindak Lanjut: Guru menyampaikan penugasan pengayaan/remedial dan menginformasikan agenda pertemuan berikutnya.\n";
            $out .= "   d. Doa & Penutup: Pembelajaran diakhiri dengan doa syukur dan salam hangat.\n";
            $out .= "--------------------------------------------------------------------------------\n\n";
        }

        $out .= "D. RANCANGAN ASESMEN PEMBELAJARAN\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "1. Asesmen Formatif:\n";
        if (!empty($data['fmt_pretest'])) $out .= "   - Pretest Awal Pembelajaran : Mengukur kesiapan dan pengetahuan awal siswa.\n";
        if (!empty($data['fmt_kuis'])) $out .= "   - Kuis Pemahaman Cepat      : Evaluasi berkala di tengah sesi pembelajaran.\n";
        if (!empty($data['fmt_observasi'])) $out .= "   - Lembar Observasi Sikap    : Menilai keaktifan, kolaborasi, dan nalar kritis siswa.\n";
        if (!empty($data['fmt_unjuk_kerja'])) $out .= "   - Penilaian Unjuk Kerja     : Menilai keterampilan proses saat diskusi dan presentasi.\n";
        if (empty($data['fmt_pretest']) && empty($data['fmt_kuis']) && empty($data['fmt_observasi']) && empty($data['fmt_unjuk_kerja'])) {
            $out .= "   - Observasi Partisipasi & Tanya Jawab Lisan Seputar " . $topik . ".\n";
        }

        $out .= "\n2. Asesmen Sumatif:\n";
        if (!empty($data['smt_proyek'])) $out .= "   - Penilaian Proyek          : Laporan investigasi atau produk hasil karya kelompok.\n";
        if (!empty($data['smt_unjuk_kinerja'])) $out .= "   - Penilaian Unjuk Kinerja   : Praktik demonstrasi dan presentasi akhir topik.\n";
        if (!empty($data['smt_tes_tertulis'])) {
            $out .= "   - Tes Tertulis              : ";
            $details = [];
            if (!empty($data['smt_pg'])) $details[] = "Pilihan Ganda (" . $pgCount . ")";
            if (!empty($data['smt_uraian'])) $details[] = "Soal Uraian Berpikir Tingkat Tinggi (HOTS)";
            $out .= implode(" dan ", $details) . ".\n";
        }
        if (empty($data['smt_proyek']) && empty($data['smt_unjuk_kinerja']) && empty($data['smt_tes_tertulis'])) {
            $out .= "   - Evaluasi Akhir Materi Topik " . $topik . ".\n";
        }
        $out .= "--------------------------------------------------------------------------------\n\n";

        $out .= "PENGESAHAN MODUL AJAR\n";
        $out .= "Mengetahui,                                         Dibuat pada: " . $tglSekarang . "\n";
        $out .= "Kepala " . $namaSekolah . "                          Guru Mata Pelajaran " . $mapel . "\n\n\n\n";
        $out .= "( " . $namaKepsek . " )                             ( " . $namaGuru . " )\n";
        $out .= $nipKepsek . "                                      " . $nipGuru . "\n\n";

        $out .= "================================================================================\n";
        $out .= "                                  LAMPIRAN - LAMPIRAN                           \n";
        $out .= "================================================================================\n\n";

        // LAMPIRAN 1: LKPD
        $out .= "LAMPIRAN 1: LEMBAR KERJA PESERTA DIDIK (LKPD)\n";
        $out .= "--------------------------------------------------------------------------------\n";
        for ($k = 1; $k <= $jmlPertemuan; $k++) {
            $out .= "LKPD PERTEMUAN KE-" . $k . ": EKSPLORASI " . strtoupper($topik) . "\n";
            $out .= "Nama Kelompok : ___________________________    Kelas/Fase : " . $kelas . " / " . $fase . "\n";
            $out .= "Anggota       : 1. ________________________    2. ________________________\n";
            $out .= "                3. ________________________    4. ________________________\n\n";

            $out .= "A. Petunjuk Belajar:\n";
            $out .= "   1. Bacalah pengantar studi kasus di bawah ini dengan cermat bersama kelompokmu!\n";
            $out .= "   2. Diskusikan solusi berdasarkan konsep materi " . $topik . " dan catat pada tabel hasil investigasi.\n";
            $out .= "   3. Gunakan media rujukan yang tersedia untuk memvalidasi argumen kelompokmu.\n\n";

            $out .= "B. Cerita Kontekstual / Kasus Riil:\n";
            $out .= "   Dalam kehidupan sehari-hari, penerapan prinsip " . $topik . " memegang peranan krusial.\n";
            $out .= "   Sebuah tim peneliti menemukan bahwa optimalisasi sistem " . $topik . " dapat meningkatkan efisiensi\n";
            $out .= "   hingga 40%, namun masih terkendala oleh faktor adaptasi lingkungan dan pemahaman konsep dasar.\n";
            $out .= "   Tugas tim kalian adalah menganalisis fenomena tersebut dan merancang rekomendasi terukur!\n\n";

            $out .= "C. Tabel Investigasi Data & Solusi:\n";
            $out .= "+----+----------------------------------+-----------------------------+-----------------------+\n";
            $out .= "| No | Aspek Pengamatan / Masalah       | Analisis Faktor Penyebab    | Alternatif Solusi     |\n";
            $out .= "+----+----------------------------------+-----------------------------+-----------------------+\n";
            $out .= "| 01 | Identifikasi Komponen Utama " . str_pad(substr($topik, 0, 8), 8) . " | Interaksi antar variabel    | Standarisasi Prosedur |\n";
            $out .= "| 02 | Hambatan Penerapan di Lapangan   | Kurangnya media pemodelan   | Penerapan Alat Bantu  |\n";
            $out .= "| 03 | Dampak terhadap Hasil Akhir      | Efisiensi belum optimal     | Evaluasi Terjadwal    |\n";
            $out .= "+----+----------------------------------+-----------------------------+-----------------------+\n\n";

            $out .= "D. Langkah Kerja & Pertanyaan Analisis:\n";
            $out .= "   1. Uraikan bagaimana hubungan sebab-akibat antar komponen pada materi " . $topik . "!\n";
            $out .= "   2. Buatlah kesimpulan berbentuk diagram alur pemecahan masalah bersama kelompokmu!\n\n";

            $out .= "[PROMPT GAMBAR: Diagram infografis ilustrasi konsep " . $topik . " dengan alur sistemik modern, flat vector educational style, labelled diagram, high clarity]\n\n";
            $out .= "--------------------------------------------------------------------------------\n";
        }

        // LAMPIRAN 2: FORMATIF
        $out .= "\nLAMPIRAN 2: INSTRUMEN ASESMEN FORMATIF\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "A. Pertanyaan Pretest Awal (Diagnostik Non-Kognitif & Kognitif Awal):\n";
        $out .= "   1. Menurut pemahamanmu sendiri, apakah yang dimaksud dengan " . $topik . "?\n";
        $out .= "   2. Sebutkan satu contoh konkret di mana konsep " . $topik . " diaplikasikan dalam kehidupanmu!\n\n";

        $out .= "B. Kuis Formatif Pilihan Ganda Singkat:\n";
        $out .= "1. Prinsip fundamental yang mendasari konsep " . $topik . " dalam konteks pembelajaran " . $mapel . " adalah...\n";
        $out .= "   A. Keteraturan pola dan integrasi sistemik antar variabel\n";
        $out .= "   B. Proses spontan tanpa adanya keterkaitan data\n";
        $out .= "   C. Pengabaian faktor lingkungan dan sarana pendukung\n";
        $out .= "   D. Pendekatan teoritis tanpa pengujian fakta lapangan\n";
        if ($is5Opsi) $out .= "   E. Variasi bebas tanpa batasan indikator capaian\n";
        $out .= "   Kunci Jawaban: A (Keteraturan pola dan integrasi sistemik menjadi fondasi utama konsep " . $topik . ").\n\n";

        $out .= "2. Manakah langkah yang paling tepat dalam mengoptimalkan pemahaman " . $topik . "?\n";
        $out .= "   A. Menghafal definisi tanpa memahami alur penalaran\n";
        $out .= "   B. Melakukan observasi kontekstual, penyelidikan terarah, dan refleksi mendalam\n";
        $out .= "   C. Menghindari diskusi kelompok dan pemanfaatan media digital\n";
        $out .= "   D. Mengabaikan data faktual dan studi kasus riil\n";
        if ($is5Opsi) $out .= "   E. Mengandalkan intuisi semata tanpa literatur ilmiah\n";
        $out .= "   Kunci Jawaban: B (Pembelajaran mendalam / Deep Learning menuntut observasi, investigasi, dan refleksi).\n\n";

        // LAMPIRAN 3: SUMATIF
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "LAMPIRAN 3: INSTRUMEN ASESMEN SUMATIF & RUBRIK PENILAIAN\n";
        $out .= "--------------------------------------------------------------------------------\n";
        $out .= "A. Rubrik Penilaian Proyek / Unjuk Kinerja (Skala 1 - 4):\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| Kriteria Penilaian  | Deskriptor Capaian Skor                                                 |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 1. Pemahaman Konsep | Skor 4: Menguasai konsep " . str_pad(substr($topik, 0, 10), 10) . " secara komprehensif & akurat.   |\n";
        $out .= "|                     | Skor 3: Memahami sebagian besar konsep dengan sedikit kekeliruan.       |\n";
        $out .= "|                     | Skor 2: Memahami konsep dasar namun membutuhkan bimbingan teknis.       |\n";
        $out .= "|                     | Skor 1: Belum menunjukkan pemahaman yang memadai terhadap materi.       |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 2. Nalar Kritis     | Skor 4: Mampu menganalisis masalah, menyajikan bukti & solusi teruji.   |\n";
        $out .= "|    & Kreativitas    | Skor 3: Mampu memberikan alternatif solusi yang logis.                  |\n";
        $out .= "|                     | Skor 2: Solusi yang diberikan masih bersifat umum dan belum terstruktur.|\n";
        $out .= "|                     | Skor 1: Tidak mampu memberikan argumentasi kritis terhadap kasus.       |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "| 3. Kolaborasi &     | Skor 4: Sangat aktif berkontribusi, komunikatif, dan memimpin kelompok. |\n";
        $out .= "|    Komunikasi       | Skor 3: Berpartisipasi aktif dalam diskusi kelompok secara konsisten.   |\n";
        $out .= "|                     | Skor 2: Berpartisipasi jika diminta atau diingatkan guru/teman.         |\n";
        $out .= "|                     | Skor 1: Pasif dan tidak menunjukkan kerja sama dalam kelompok.          |\n";
        $out .= "+---------------------+-------------------------------------------------------------------------+\n";
        $out .= "Pedoman Nilai Akhir = (Total Skor Diperoleh / 12) x 100\n\n";

        $out .= "B. Naskah Soal Tes Tertulis Pilihan Ganda:\n";
        $out .= "1. Berdasarkan analisis karakteristik " . $topik . ", faktor utama yang menentukan keberhasilan penerapan materi dalam konteks riil adalah...\n";
        $out .= "   A. Integrasi antara pemahaman teoritis dengan kemampuan pemecahan masalah konkret\n";
        $out .= "   B. Kecepatan menyelesaikan tugas tanpa memedulikan ketepatan data\n";
        $out .= "   C. Penggunaan instrumen tunggal tanpa verifikasi silang\n";
        $out .= "   D. Pembatasan ruang eksplorasi peserta didik di dalam kelas\n";
        if ($is5Opsi) $out .= "   E. Eliminasi tahapan refleksi dan evaluasi berkala\n";
        $out .= "   Kunci: A | Pembahasan: Sintesis antara teori dan aplikasi konkret merupakan inti capaian pembelajaran.\n\n";

        $out .= "2. Ketika menghadapi kendala dalam analisis fenomena " . $topik . ", tindakan ilmiah yang paling tepat dilakukan adalah...\n";
        $out .= "   A. Mengubah hipotesis awal agar sesuai dengan asumsi pribadi\n";
        $out .= "   B. Mengumpulkan data tambahan melalui uji empiris dan studi literatur yang valid\n";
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
