<?php

namespace App\Http\Controllers;

use App\Guru;
use App\Jadwal;
use App\JawabanSiswa;
use App\Kelas;
use App\Mapel;
use App\PilihanJawaban;
use App\Rpp;
use App\SesiUjian;
use App\Siswa;
use App\Soal;
use App\Ujian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class UjianController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role == 'Guru') {
            $guru = Guru::where('id_card', $user->id_card)->first();
            if ($guru) {
                $ujian = Ujian::where('guru_id', $guru->id)->orderBy('id', 'desc')->get();
            } else {
                $ujian = collect();
            }
        } else {
            $ujian = Ujian::orderBy('id', 'desc')->get();
        }
        return view('guru.cbt.index', compact('ujian'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role == 'Guru') {
            $guru = Guru::where('id_card', $user->id_card)->first();
            $guru_id = $guru ? $guru->id : null;
            $jadwal = Jadwal::where('guru_id', $guru_id)->get();
            $kelas_ids = $jadwal->pluck('kelas_id')->unique();
            $mapel_ids = $jadwal->pluck('mapel_id')->unique();
            $kelas = Kelas::whereIn('id', $kelas_ids)->orderBy('nama_kelas')->get();
            $mapel = Mapel::whereIn('id', $mapel_ids)->orderBy('nama_mapel')->get();
        } else {
            $kelas = Kelas::orderBy('nama_kelas')->get();
            $mapel = Mapel::orderBy('nama_mapel')->get();
        }
        return view('guru.cbt.create', compact('kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mapel_id' => 'required|exists:mapel,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tipe' => 'required|in:pilihan_ganda,essay,campuran',
            'durasi' => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $guru_id = null;
        if ($user->role == 'Guru') {
            $guru = Guru::where('id_card', $user->id_card)->first();
            $guru_id = $guru ? $guru->id : null;
        }

        $ujian = Ujian::create([
            'judul' => $request->judul,
            'mapel_id' => $request->mapel_id,
            'kelas_id' => $request->kelas_id,
            'guru_id' => $guru_id,
            'tipe' => $request->tipe,
            'acak_soal' => $request->has('acak_soal'),
            'acak_opsi' => $request->has('acak_opsi'),
            'tampil_nilai' => $request->has('tampil_nilai'),
            'durasi' => $request->durasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'instruksi' => $request->instruksi,
            'status' => 'draft',
        ]);

        return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('success', 'Ujian berhasil dibuat! Silakan tambahkan soal.');
    }

    public function show($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['soal.pilihan', 'kelas', 'mapel'])->findOrFail($id);

        // Ambil daftar RPP yang relevan untuk guru ini atau mapel ini
        $guruId = null;
        if (Auth::user()->role == 'Guru') {
            $guru = Guru::where('id_card', Auth::user()->id_card)->first();
            $guruId = $guru ? $guru->id : null;
        }

        $rppQuery = Rpp::with(['mapel']);
        if ($guruId) {
            $rppQuery->where(function($q) use ($guruId, $ujian) {
                $q->where('guru_id', $guruId)
                  ->orWhere('mapel_id', $ujian->mapel_id);
            });
        } elseif ($ujian->mapel_id) {
            $rppQuery->where('mapel_id', $ujian->mapel_id);
        }
        $rpps = $rppQuery->orderBy('created_at', 'desc')->get();

        return view('guru.cbt.show', compact('ujian', 'rpps'));
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapel = Mapel::orderBy('nama_mapel')->get();
        return view('guru.cbt.edit', compact('ujian', 'kelas', 'mapel'));
    }

    public function update(Request $request, $id)
    {
        $ujian = Ujian::findOrFail($id);
        $ujian->update([
            'judul' => $request->judul,
            'mapel_id' => $request->mapel_id,
            'kelas_id' => $request->kelas_id,
            'tipe' => $request->tipe,
            'acak_soal' => $request->has('acak_soal'),
            'acak_opsi' => $request->has('acak_opsi'),
            'tampil_nilai' => $request->has('tampil_nilai'),
            'durasi' => $request->durasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'instruksi' => $request->instruksi,
        ]);

        return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ujian = Ujian::findOrFail($id);
        $ujian->delete();
        return redirect()->route('cbt.index')->with('success', 'Ujian berhasil dihapus.');
    }

    public function downloadTemplateSoal()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SoalTemplateExport, 'template_import_soal.xlsx');
    }

    public function importSoal(Request $request, $id)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls'
        ]);

        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\SoalImport($ujian), $request->file('file_excel'));
            return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('success', 'Soal berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('error', 'Gagal mengimport soal: ' . $e->getMessage());
        }
    }

    public function addSoal($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);
        return view('guru.cbt.soal-form', compact('ujian'));
    }

    public function storeSoal(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required',
            'tipe' => 'required',
        ]);

        $lastNo = Soal::where('ujian_id', $ujian->id)->max('nomor_urut') ?? 0;

        // Handle Gambar
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_img_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal'), $filename);
            $gambarPath = 'uploads/soal/' . $filename;
        }

        // Handle Audio MP3
        $audioPath = null;
        if ($request->hasFile('audio')) {
            $file = $request->file('audio');
            $filename = time() . '_audio_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal/audio'), $filename);
            $audioPath = 'uploads/soal/audio/' . $filename;
        }

        // Handle Video (File / URL YouTube)
        $videoPath = $request->video_url ?? null;
        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $filename = time() . '_video_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal/video'), $filename);
            $videoPath = 'uploads/soal/video/' . $filename;
        }

        $soal = Soal::create([
            'ujian_id' => $ujian->id,
            'nomor_urut' => $lastNo + 1,
            'tipe' => $request->tipe,
            'pertanyaan' => $request->pertanyaan,
            'gambar' => $gambarPath,
            'audio' => $audioPath,
            'video' => $videoPath,
            'pembahasan' => $request->pembahasan,
            'bobot' => $request->bobot ?? 1,
        ]);

        // Simpan Opsi Pilihan Ganda (Biasa / Kompleks)
        if (in_array($request->tipe, ['pilihan_ganda', 'pg_kompleks']) && is_array($request->pilihan)) {
            $kunciSingle = $request->kunci_jawaban ?? 'A';
            $kunciMulti = $request->kunci_jawaban_multi ?? []; // Array untuk PG Kompleks

            foreach ($request->pilihan as $kode => $teks) {
                if (!empty($teks)) {
                    $isCorrect = false;
                    if ($request->tipe == 'pilihan_ganda') {
                        $isCorrect = ($kode == $kunciSingle);
                    } else {
                        $isCorrect = in_array($kode, $kunciMulti);
                    }

                    PilihanJawaban::create([
                        'soal_id' => $soal->id,
                        'kode' => $kode,
                        'teks' => $teks,
                        'is_correct' => $isCorrect,
                    ]);
                }
            }
        }

        return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('success', 'Soal berhasil ditambahkan.');
    }

    public function editSoal($ujian_id, $soal_id)
    {
        $ujian_id = Crypt::decrypt($ujian_id);
        $soal_id = Crypt::decrypt($soal_id);
        $ujian = Ujian::findOrFail($ujian_id);
        $soal = Soal::with('pilihan')->findOrFail($soal_id);
        return view('guru.cbt.soal-edit', compact('ujian', 'soal'));
    }

    public function updateSoal(Request $request, $id)
    {
        $soal = Soal::findOrFail($id);
        $ujian_id = $soal->ujian_id;

        $gambarPath = $soal->gambar;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_img_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal'), $filename);
            $gambarPath = 'uploads/soal/' . $filename;
        }

        $audioPath = $soal->audio;
        if ($request->hasFile('audio')) {
            $file = $request->file('audio');
            $filename = time() . '_audio_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal/audio'), $filename);
            $audioPath = 'uploads/soal/audio/' . $filename;
        }

        $videoPath = $request->video_url ?? $soal->video;
        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $filename = time() . '_video_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/soal/video'), $filename);
            $videoPath = 'uploads/soal/video/' . $filename;
        }

        $soal->update([
            'pertanyaan' => $request->pertanyaan,
            'gambar' => $gambarPath,
            'audio' => $audioPath,
            'video' => $videoPath,
            'pembahasan' => $request->pembahasan,
            'bobot' => $request->bobot ?? 1,
        ]);

        if (in_array($soal->tipe, ['pilihan_ganda', 'pg_kompleks']) && is_array($request->pilihan)) {
            PilihanJawaban::where('soal_id', $soal->id)->delete();
            $kunciSingle = $request->kunci_jawaban ?? 'A';
            $kunciMulti = $request->kunci_jawaban_multi ?? [];

            foreach ($request->pilihan as $kode => $teks) {
                if (!empty($teks)) {
                    $isCorrect = false;
                    if ($soal->tipe == 'pilihan_ganda') {
                        $isCorrect = ($kode == $kunciSingle);
                    } else {
                        $isCorrect = in_array($kode, $kunciMulti);
                    }

                    PilihanJawaban::create([
                        'soal_id' => $soal->id,
                        'kode' => $kode,
                        'teks' => $teks,
                        'is_correct' => $isCorrect,
                    ]);
                }
            }
        }

        return redirect()->route('cbt.show', Crypt::encrypt($ujian_id))->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroySoal($id)
    {
        $soal = Soal::findOrFail($id);
        $ujian_id = $soal->ujian_id;
        $soal->delete();
        return redirect()->route('cbt.show', Crypt::encrypt($ujian_id))->with('success', 'Soal berhasil dihapus.');
    }

    public function ajaxGenerateImage(Request $request, $id)
    {
        $soal = Soal::findOrFail($id);
        $prompt = $request->prompt ?? 'perkebunan teh dataran tinggi terasering';
        
        $dir = public_path('uploads/soal');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        $filename = 'ai_img_' . $soal->id . '_' . time() . '.jpg';
        $filePath = $dir . '/' . $filename;
        
        $encodedPrompt = urlencode($prompt . ", educational flat vector illustration, highly detailed, clean lines");
        $imageUrl = "https://image.pollinations.ai/prompt/{$encodedPrompt}?width=800&height=400&nologo=true";
        
        $ch = curl_init($imageUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $imageData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200 && $imageData) {
            file_put_contents($filePath, $imageData);
            $webPath = 'uploads/soal/' . $filename;
            $soal->update(['gambar' => $webPath]);
            
            return response()->json([
                'status' => 'success',
                'image_url' => asset($webPath),
                'message' => 'Gambar AI berhasil digenerate!'
            ]);
        }
        
        // Fallback jika gagal
        $filename = 'ai_img_' . $soal->id . '_' . time() . '.svg';
        $filePath = $dir . '/' . $filename;
        $promptClean = htmlspecialchars($prompt);
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="650" height="300" viewBox="0 0 650 300"><rect width="650" height="300" rx="14" fill="#4f46e5"/><text x="145" y="85" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#ffffff">AI GENERATED EDUCATIONAL GRAPHIC (FALLBACK)</text></svg>';
        file_put_contents($filePath, $svg);
        
        $webPath = 'uploads/soal/' . $filename;
        $soal->update(['gambar' => $webPath]);
        
        return response()->json([
            'status' => 'success',
            'image_url' => asset($webPath),
            'message' => 'Gambar AI (Fallback) berhasil digenerate!'
        ]);
    }

    public function generateAI(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with('mapel')->findOrFail($id);

        $mapelNama = $request->nama_mapel_custom ?: ($ujian->mapel ? $ujian->mapel->nama_mapel : 'Umum');
        $materiDetail = trim($request->materi_detail ?? '');
        $topikInput = trim($request->topik ?? '');

        if (!empty($topikInput)) {
            $topik = $topikInput;
        } elseif (!empty($materiDetail)) {
            $topik = substr($materiDetail, 0, 60);
        } else {
            $topik = $mapelNama;
        }

        $fase = $request->fase ?? 'Fase C';
        $tingkatKelas = $request->tingkat_kelas ?? 'Kelas 5';

        // Read uploaded reference file content if provided
        $fileTextContent = '';
        if ($request->hasFile('file_referensi') && $request->file('file_referensi')->isValid()) {
            $file = $request->file('file_referensi');
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['txt', 'csv', 'md', 'html'])) {
                $fileTextContent = file_get_contents($file->getRealPath());
            } else {
                $fileTextContent = "Materi tambahan dari file " . $file->getClientOriginalName();
            }
        }

        $tipe = $request->tipe_soal ?? 'pilihan_ganda';
        $jumlahOpsi = intval($request->jumlah_opsi ?? 4);

        // Hitung total dari distribusi kesulitan
        $jMudah = $request->has('dist_mudah') ? intval($request->jumlah_mudah ?? 1) : 0;
        $jSedang = $request->has('dist_sedang') ? intval($request->jumlah_sedang ?? 2) : 0;
        $jSulit = $request->has('dist_sulit') ? intval($request->jumlah_sulit ?? 2) : 0;
        $totalItems = $jMudah + $jSedang + $jSulit;
        if ($totalItems <= 0) $totalItems = 4;

        // Array tingkat kesulitan per soal
        $distribulasi = [];
        for ($m = 0; $m < $jMudah; $m++) $distribulasi[] = 'Mudah';
        for ($s = 0; $s < $jSedang; $s++) $distribulasi[] = 'Sedang';
        for ($h = 0; $h < $jSulit; $h++) $distribulasi[] = 'Sulit (HOTS)';
        if (count($distribulasi) < $totalItems) {
            for ($k = count($distribulasi); $k < $totalItems; $k++) $distribulasi[] = 'Sedang';
        }

        $levels = $request->level_kognitif ?? ['C3', 'C4'];
        $gayaVisual = $request->gaya_visual ?? 'Ilustrasi Edukasi';

        $isGenGambarChecked = $request->has('gen_gambar') || $tipe == 'visual_ai';
        $jumlahGambarAllowed = intval($request->jumlah_gambar ?? 2);

        $withWacana = $request->has('gen_wacana');
        $withAudio = $request->has('gen_audio') || $tipe == 'listening_en';

        // Integrasi Sinkronisasi RPP / Modul Ajar
        $rppId = $request->rpp_id;
        $rppContext = '';
        $rppNama = '';
        if (!empty($rppId)) {
            $rpp = Rpp::find($rppId);
            if ($rpp) {
                $rppNama = $rpp->judul;
                $rppContext = "\n--- DOKUMEN RPP / MODUL AJAR RUJUKAN RESMI GURU ---\n" .
                    "Judul RPP: {$rpp->judul}\n" .
                    "Topik / Materi Pokok: {$rpp->topik}\n" .
                    "Jenjang/Kelas/Fase: {$rpp->jenjang} / {$rpp->kelas} / {$rpp->fase}\n" .
                    "Model Pembelajaran: {$rpp->model_pembelajaran}\n";
                if (!empty($rpp->konten)) {
                    $rppSnippet = substr(trim(strip_tags($rpp->konten)), 0, 2500);
                    $rppContext .= "Ringkasan Muatan Materi, CP & Asesmen RPP:\n{$rppSnippet}\n";
                }
            }
        }

        $levelsStr = is_array($levels) ? implode(', ', $levels) : $levels;
        $distStr = implode(', ', $distribulasi);

        // Build comprehensive Prompt for CBT Questions
        $systemPrompt = "Buatlah {$totalItems} butir soal ujian {$mapelNama} tingkat {$tingkatKelas} ({$fase}) untuk topik \"{$topik}\" yang selaras dengan Kurikulum Nasional / Merdeka.
Konfigurasi:
- Mata Pelajaran: {$mapelNama}
- Topik / Materi Pokok: {$topik}
- Detail Materi: {$materiDetail}
- Tingkat / Fase: {$tingkatKelas} / {$fase}
- Tipe Soal: {$tipe}
- Jumlah Opsi: {$jumlahOpsi}
- Distribusi Kesulitan per Soal: {$distStr}
- Target Level Kognitif: {$levelsStr}
{$rppContext}

Format JSON Wajib:
Kembalikan HANYA JSON array valid tanpa pembuka/penutup markdown ```json.
Setiap elemen array berisi objek:
- \"q\": Teks lengkap pertanyaan soal
- \"a\": Teks pilihan jawaban A
- \"b\": Teks pilihan jawaban B
- \"c\": Teks pilihan jawaban C
- \"d\": Teks pilihan jawaban D
" . ($jumlahOpsi >= 5 ? "- \"e\": Teks pilihan jawaban E\n" : "") . "
- \"k\": Huruf kunci jawaban benar ('A'/'B'/'C'/'D'" . ($jumlahOpsi >= 5 ? "/'E'" : "") . ")
- \"p\": Pembahasan mendalam & kunci jawaban
- \"t\": Tingkat kesulitan ('Mudah'/'Sedang'/'Sulit (HOTS)')
- \"img\": Deskripsi visual singkat jika butuh ilustrasi (atau string kosong)";

        $geminiKey = trim(env('RPP_GEMINI_API_KEY') ?: env('GEMINI_API_KEY'));
        $openaiKey = trim(env('RPP_OPENAI_API_KEY') ?: env('OPENAI_API_KEY'));
        $groqKey = trim(env('RPP_GROQ_API_KEY') ?: env('GROQ_API_KEY'));

        $soalList = [];
        $providerUsed = '';
        $lastError = '';

        // 1. Coba OpenAI jika tersedia
        if (!empty($openaiKey)) {
            try {
                $openAiUrl = 'https://api.openai.com/v1/chat/completions';
                $openAiData = [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Anda adalah AI pembuat soal asesmen kurikulum nasional yang presisi dan selalu mengembalikan JSON array murni tanpa markdown.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $systemPrompt
                        ]
                    ],
                    'temperature' => 0.4
                ];

                $ch = curl_init($openAiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($openAiData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $openaiKey
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 60);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode >= 200 && $httpCode < 300 && $response) {
                    $responseData = json_decode($response, true);
                    $reply = $responseData['choices'][0]['message']['content'] ?? "[]";
                    $reply = preg_replace('/```json/i', '', $reply);
                    $reply = preg_replace('/```/', '', $reply);
                    $parsed = json_decode(trim($reply), true);
                    if (is_array($parsed) && count($parsed) > 0) {
                        $soalList = $parsed;
                        $providerUsed = 'OpenAI (GPT-4o Mini)';
                    }
                }
            } catch (\Exception $e) {
                // Fallback ke Gemini
            }
        }

        // 2. Coba Gemini API (Google multi-model fallback)
        if ((!is_array($soalList) || count($soalList) == 0) && !empty($geminiKey)) {
            $geminiModels = ['gemini-3.6-flash', 'gemini-flash-latest', 'gemini-2.5-flash', 'gemini-pro-latest'];
            foreach ($geminiModels as $gModel) {
                try {
                    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$gModel}:generateContent?key=" . $geminiKey;
                    $data = [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $systemPrompt]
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
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/json'
                    ]);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode >= 200 && $httpCode < 300 && $response) {
                        $responseData = json_decode($response, true);
                        $reply = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? "[]";
                        $reply = preg_replace('/```json/i', '', $reply);
                        $reply = preg_replace('/```/', '', $reply);
                        $parsed = json_decode(trim($reply), true);
                        if (is_array($parsed) && count($parsed) > 0) {
                            $soalList = $parsed;
                            $providerUsed = 'Gemini AI (' . $gModel . ')';
                            break;
                        }
                    } else {
                        $lastError = 'Gemini ' . $gModel . ' HTTP ' . $httpCode;
                    }
                } catch (\Exception $e) {
                    // Try next model
                }
            }
        }

        // 3. Coba Groq API jika ada
        if ((!is_array($soalList) || count($soalList) == 0) && !empty($groqKey)) {
            try {
                $groqUrl = 'https://api.groq.com/openai/v1/chat/completions';
                $groqData = [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        ['role' => 'system', 'content' => 'Anda adalah AI pembuat soal kurikulum nasional yang selalu mengembalikan JSON array murni tanpa markdown.'],
                        ['role' => 'user', 'content' => $systemPrompt]
                    ],
                    'temperature' => 0.4,
                    'max_tokens' => 8000
                ];

                $ch = curl_init($groqUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($groqData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $groqKey
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 60);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode >= 200 && $httpCode < 300 && $response) {
                    $responseData = json_decode($response, true);
                    $reply = $responseData['choices'][0]['message']['content'] ?? "[]";
                    $reply = preg_replace('/```json/i', '', $reply);
                    $reply = preg_replace('/```/', '', $reply);
                    $parsed = json_decode(trim($reply), true);
                    if (is_array($parsed) && count($parsed) > 0) {
                        $soalList = $parsed;
                        $providerUsed = 'Groq AI (Llama 3.3)';
                    }
                }
            } catch (\Exception $e) {
                // Fallback
            }
        }

        // 4. Fallback jika semua API eksternal offline / limit: gunakan template engine cerdas
        if (!is_array($soalList) || count($soalList) == 0) {
            $soalList = [];
            for ($idx = 0; $idx < $totalItems; $idx++) {
                $lvl = $levels[$idx % count($levels)] ?? 'C3';
                $diff = $distribulasi[$idx] ?? 'Sedang';
                $built = $this->buildAiQuestionContent($topik, $mapelNama, $idx + 1, $lvl, $diff, $jumlahOpsi, $materiDetail, $fileTextContent, $fase, $tingkatKelas);
                $soalList[] = [
                    'q' => $built['pertanyaan'],
                    'a' => $built['opsi']['A'] ?? 'Opsi A',
                    'b' => $built['opsi']['B'] ?? 'Opsi B',
                    'c' => $built['opsi']['C'] ?? 'Opsi C',
                    'd' => $built['opsi']['D'] ?? 'Opsi D',
                    'e' => $built['opsi']['E'] ?? 'Opsi E',
                    'k' => $built['kunci'] ?? 'A',
                    'p' => $built['pembahasan'] ?? 'Pembahasan materi terkait.',
                    't' => $diff,
                    'img' => $built['prompt_gambar'] ?? ''
                ];
            }
            $providerUsed = 'Kurikulum Nasional Engine (Fallback)';
        }

        $lastNo = Soal::where('ujian_id', $ujian->id)->max('nomor_urut') ?? 0;

        foreach ($soalList as $idx => $item) {
            $i = $idx + 1;
            $noUrut = $lastNo + $i;
            
            $tingkatKesulitan = $item['t'] ?? 'Sedang';
            $levelKognitif = $levels[($i - 1) % count($levels)] ?? 'C3';
            
            $badgeHeader = '<span class="badge badge-primary mr-1" style="font-size: 11px; padding: 4px 8px;"><i class="fas fa-brain mr-1"></i> Level ' . $levelKognitif . '</span> <span class="badge badge-info mr-2" style="font-size: 11px; padding: 4px 8px;"><i class="fas fa-chart-line mr-1"></i> ' . $tingkatKesulitan . '</span>';
            
            $withGambarForThisSoal = $isGenGambarChecked && ($i <= $jumlahGambarAllowed);
            $promptAttr = '';
            if ($withGambarForThisSoal && !empty($item['img'])) {
                $promptAttr = 'data-gen-gambar="1" data-prompt="' . htmlspecialchars($item['img']) . '"';
            }

            $pertanyaan = '<div class="mb-2" ' . $promptAttr . '>' . $badgeHeader . '</div><div class="mt-2" style="font-size: 15px;">' . ($item['q'] ?? 'Pertanyaan tidak valid') . '</div>';

            $soal = Soal::create([
                'ujian_id' => $ujian->id,
                'nomor_urut' => $noUrut,
                'tipe' => $tipe,
                'pertanyaan' => $pertanyaan,
                'pembahasan' => "Pembahasan/Kunci Jawaban: " . ($item['p'] ?? '-'),
                'bobot' => ($tingkatKesulitan == 'Sulit (HOTS)' || $tingkatKesulitan == 'Sulit' ? 3 : 1),
            ]);

            if ($tipe == 'pilihan_ganda' || $tipe == 'pg_kompleks') {
                $opsiMap = ['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd'];
                if ($jumlahOpsi >= 5) {
                    $opsiMap['E'] = 'e';
                }

                $kunci = strtoupper($item['k'] ?? 'A');
                foreach ($opsiMap as $kode => $keyJSON) {
                    if (isset($item[$keyJSON])) {
                        PilihanJawaban::create([
                            'soal_id' => $soal->id,
                            'kode' => $kode,
                            'teks' => $item[$keyJSON],
                            'is_correct' => ($kode == $kunci),
                        ]);
                    }
                }
            }
        }

        return redirect()->route('cbt.show', Crypt::encrypt($ujian->id))->with('success', "Berhasil merancang " . count($soalList) . " soal menggunakan Kecerdasan Buatan {$providerUsed} (Mata Pelajaran: {$mapelNama}).");
    }

    private function buildAiQuestionContent($topik, $mapel, $index, $levelKognitif, $tingkatKesulitan, $jumlahOpsi, $materiDetail = '', $fileText = '', $fase = '', $kelas = '')
    {
        $topikClean = htmlspecialchars($topik);
        $topikLower = strtolower($topik);
        $mapelLower = strtolower($mapel);

        $refContent = !empty($fileText) ? $fileText : $materiDetail;
        $contextQuote = '';
        if (!empty($refContent)) {
            $cleanText = trim(preg_replace('/\s+/', ' ', strip_tags($refContent)));
            if (strlen($cleanText) > 15) {
                $contextQuote = ' (Konteks Teks: "' . htmlspecialchars(substr($cleanText, 0, 85)) . '...")';
            }
        }

        $defaultPrompt = strtolower($mapel . " " . $topikClean);
        $defaultRef = "Pusat Asesmen Pendidikan Kemendikbudristek";

        if (strpos($topikLower, 'puisi') !== false || strpos($topikLower, 'sajak') !== false || strpos($topikLower, 'syair') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis analisis unsur intrinsik puisi citraan rima " . $topikClean;

            // Ambil penggalan pertama teks wacana untuk dijadikan referensi soal
            $larikContoh = '';
            $teksAcuan = 'teks puisi di atas';
            if (!empty($refContent)) {
                $bersih = trim(preg_replace('/\s+/', ' ', strip_tags($refContent)));
                // Ambil kalimat/larik pertama (sampai tanda baca atau 80 karakter)
                preg_match('/^(.{20,80}?[.,;!?\-–])/u', $bersih, $m);
                $larikContoh = !empty($m[1]) ? htmlspecialchars(trim($m[1])) : htmlspecialchars(substr($bersih, 0, 80));
                $teksAcuan = 'teks wacana / puisi di atas';
            }

            if (!empty($refContent)) {
                // Mode wacana: soal merujuk ke teks yang diberikan
                $questions = [
                    1 => [
                        'p' => "Berdasarkan {$teksAcuan}, citraan apa yang paling dominan pada larik atau bagian berikut: <em>\"{$larikContoh}\"</em>?",
                        'a' => "Citraan pendengaran (melibatkan gambaran suara)",
                        'b' => "Citraan penglihatan (melibatkan gambaran visual)",
                        'c' => "Citraan perabaan (melibatkan rasa/sentuhan)",
                        'd' => "Citraan penciuman (melibatkan bau/aroma)",
                        'e' => "Citraan gerak (melibatkan aktivitas fisik)",
                        'k' => "Identifikasi citraan dengan mencari kata yang membangkitkan indra tertentu dalam teks."
                    ],
                    2 => [
                        'p' => "Dari {$teksAcuan}, manakah pernyataan yang paling tepat mengenai penggunaan <strong>diksi (pilihan kata)</strong> oleh pengarang?",
                        'a' => "Pengarang memilih kata-kata yang bermakna konotatif untuk memperkuat nuansa dan suasana",
                        'b' => "Pengarang menggunakan kata-kata denotatif harfiah agar mudah dipahami",
                        'c' => "Pengarang tidak mempertimbangkan pilihan kata dalam karya ini",
                        'd' => "Diksi yang digunakan hanya bersifat informatif tanpa nilai estetis",
                        'e' => "Semua kata dalam teks bermakna lugas dan tidak kiasan",
                        'k' => "Diksi puisi/prosa biasanya dipilih cermat untuk menciptakan efek estetis dan konotatif."
                    ],
                    3 => [
                        'p' => "Pesan moral (amanat) yang dapat diambil dari {$teksAcuan} adalah...",
                        'a' => "Teks mengajarkan nilai kehidupan yang dapat dijadikan pelajaran bagi pembaca",
                        'b' => "Teks hanya berisi hiburan tanpa pesan yang berarti",
                        'c' => "Amanat teks bertentangan dengan nilai sosial masyarakat",
                        'd' => "Teks tidak memiliki pesan moral yang tersirat",
                        'e' => "Amanat hanya bisa dipahami oleh penulis, bukan pembaca",
                        'k' => "Amanat adalah pesan atau pelajaran moral yang tersirat dalam karya sastra."
                    ],
                    4 => [
                        'p' => "Suasana atau mood yang paling tepat menggambarkan keseluruhan isi {$teksAcuan} adalah...",
                        'a' => "Melankolis / haru (mengandung kesedihan atau kerinduan yang mendalam)",
                        'b' => "Gembira dan optimistis (bersemangat dan penuh harapan)",
                        'c' => "Marah dan penuh amarah (emosi negatif yang meluap-luap)",
                        'd' => "Netral tanpa nuansa emosional apapun",
                        'e' => "Lucu dan menggelikan (memuat unsur humor dominan)",
                        'k' => "Suasana teks diidentifikasi dari pilihan kata, imaji, dan nada keseluruhan teks."
                    ],
                    5 => [
                        'p' => "Gagasan pokok / tema sentral yang menjadi inti dari {$teksAcuan} berkaitan dengan...",
                        'a' => "Kehidupan manusia, alam, atau relasi sosial yang diangkat pengarang",
                        'b' => "Penjelasan ilmiah mengenai fenomena alam secara faktual",
                        'c' => "Petunjuk cara membuat atau melakukan sesuatu",
                        'd' => "Data dan statistik tanpa interpretasi sastra",
                        'e' => "Iklan dan promosi produk tertentu",
                        'k' => "Tema adalah gagasan sentral yang menjiwai seluruh isi karya sastra."
                    ],
                    6 => [
                        'p' => "Majas yang dapat ditemukan dalam penggalan {$teksAcuan}: <em>\"{$larikContoh}\"</em> adalah...",
                        'a' => "Personifikasi (benda/alam diberi sifat manusia)",
                        'b' => "Hiperbola (pernyataan berlebihan melebihi kenyataan)",
                        'c' => "Metafora (perbandingan langsung tanpa kata pembanding)",
                        'd' => "Simile/Perumpamaan (perbandingan dengan kata 'seperti/bagaikan')",
                        'e' => "Ironi (sindiran dengan menyatakan hal yang sebaliknya)",
                        'k' => "Identifikasi majas dari cara pengarang mengungkapkan gagasan dalam larik/kalimat tersebut."
                    ]
                ];
            } else {
                // Mode standalone: soal dengan contoh kalimat mandiri
                $questions = [
                    1 => [
                        'p' => "Perhatikan larik berikut: <em>'Nyanyian burung memecah sunyi pagi.'</em> Citraan yang paling dominan pada larik tersebut adalah...",
                        'a' => "Citraan pendengaran",
                        'b' => "Citraan perabaan",
                        'c' => "Citraan penglihatan",
                        'd' => "Citraan penciuman",
                        'e' => "Citraan gerak",
                        'k' => "Citraan pendengaran karena melibatkan gambaran suara (nyanyian burung)."
                    ],
                    2 => [
                        'p' => "Unsur intrinsik puisi yang berkaitan dengan penggunaan kata-kata indah dan pemilihan diksi untuk memperindah bunyi larik dinamakan...",
                        'a' => "Rima / Persajakan",
                        'b' => "Tema",
                        'c' => "Amanat",
                        'd' => "Imaji",
                        'e' => "Suasana",
                        'k' => "Rima adalah pengulangan bunyi yang merdu di akhir atau awal larik untuk keindahan puisi."
                    ],
                    3 => [
                        'p' => "Makna yang tersembunyi dan harus ditafsirkan lebih dalam dari sebuah puisi disebut makna...",
                        'a' => "Konotatif / Kias",
                        'b' => "Denotatif / Harfiah",
                        'c' => "Leksikal",
                        'd' => "Gramatikal",
                        'e' => "Kontekstual",
                        'k' => "Makna konotatif adalah makna kias/kiasan yang tidak bisa diartikan secara harafiah."
                    ],
                    4 => [
                        'p' => "Pesan moral atau pelajaran yang ingin disampaikan penyair kepada pembaca melalui puisinya disebut...",
                        'a' => "Amanat",
                        'b' => "Tema",
                        'c' => "Rima",
                        'd' => "Citraan",
                        'e' => "Diksi",
                        'k' => "Amanat adalah pesan, nasihat, atau pelajaran moral yang tersirat maupun tersurat dalam puisi."
                    ],
                    5 => [
                        'p' => "Kumpulan larik-larik puisi yang membentuk satu kesatuan pikiran dan dipisahkan oleh jarak kosong disebut...",
                        'a' => "Bait",
                        'b' => "Larik",
                        'c' => "Rima",
                        'd' => "Sajak",
                        'e' => "Stanza",
                        'k' => "Bait adalah kumpulan beberapa larik yang membentuk satu unit kesatuan makna dalam puisi."
                    ],
                    6 => [
                        'p' => "Larik puisi <em>'O, betapa kecilnya aku di hadapan-Mu'</em> mengandung majas...",
                        'a' => "Litotes",
                        'b' => "Hiperbola",
                        'c' => "Personifikasi",
                        'd' => "Metafora",
                        'e' => "Ironi",
                        'k' => "Litotes: mengungkapkan diri secara merendah untuk menyatakan kerendahan hati."
                    ]
                ];
            }
        } elseif (strpos($topikLower, 'cerpen') !== false || strpos($topikLower, 'cerita pendek') !== false || strpos($topikLower, 'prosa') !== false || strpos($topikLower, 'novel') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis unsur intrinsik cerpen dan prosa " . $topikClean;

            $kutipanCerpen = '';
            if (!empty($refContent)) {
                $bersih = trim(preg_replace('/\s+/', ' ', strip_tags($refContent)));
                preg_match('/^(.{20,100}?[.,;!?\-–])/u', $bersih, $m);
                $kutipanCerpen = !empty($m[1]) ? htmlspecialchars(trim($m[1])) : htmlspecialchars(substr($bersih, 0, 100));
            }

            if (!empty($refContent)) {
                $questions = [
                    1 => [
                        'p' => "Berdasarkan kutipan teks di atas: <em>\"{$kutipanCerpen}\"</em> — tokoh utama dalam cerita tersebut dapat dikategorikan sebagai tokoh...",
                        'a' => "Protagonis (tokoh yang membela kebenaran dan menjadi pusat cerita)",
                        'b' => "Antagonis (tokoh yang menentang atau menghalangi protagonis)",
                        'c' => "Tritagonis (tokoh penengah/pendukung)",
                        'd' => "Figuran (tokoh latar belakang tanpa peran utama)",
                        'e' => "Deuteragonis (tokoh pendamping protagonis)",
                        'k' => "Tokoh protagonis biasanya digambarkan memiliki watak positif dan menjadi pusat konflik cerita."
                    ],
                    2 => [
                        'p' => "Berdasarkan teks di atas, bagian yang paling tepat menggambarkan <strong>latar (setting)</strong> cerita adalah...",
                        'a' => "Keterangan tempat, waktu, dan suasana yang tersirat dari deskripsi dalam teks",
                        'b' => "Dialog antar tokoh yang mendominasi cerita",
                        'c' => "Peristiwa klimaks yang menjadi puncak ketegangan",
                        'd' => "Amanat yang tersirat di bagian akhir teks",
                        'e' => "Sudut pandang penulis dalam menceritakan peristiwa",
                        'k' => "Latar/setting meliputi waktu, tempat, dan kondisi sosial yang digambarkan dalam cerita."
                    ],
                    3 => [
                        'p' => "Konflik yang terdapat dalam teks cerita di atas termasuk jenis konflik...",
                        'a' => "Konflik batin / internal (pergolakan dalam diri tokoh)",
                        'b' => "Konflik fisik / eksternal (pertentangan dengan tokoh lain atau alam)",
                        'c' => "Konflik sosial (pertentangan nilai-nilai masyarakat)",
                        'd' => "Tidak ada konflik dalam teks ini",
                        'e' => "Konflik ideologis (pertentangan pandangan hidup)",
                        'k' => "Identifikasi konflik dari tekanan emosional atau pertentangan yang dialami tokoh dalam cerita."
                    ],
                    4 => [
                        'p' => "Sudut pandang yang digunakan pengarang dalam teks cerita di atas adalah...",
                        'a' => "Sudut pandang orang ketiga (pengarang serba tahu, menggunakan 'ia/dia/mereka')",
                        'b' => "Sudut pandang orang pertama (tokoh 'aku' sebagai pelaku utama)",
                        'c' => "Sudut pandang orang kedua (menggunakan 'kamu/Anda')",
                        'd' => "Sudut pandang campuran (bergantian antara orang pertama dan ketiga)",
                        'e' => "Sudut pandang objektif (hanya melaporkan tindakan tanpa pikiran tokoh)",
                        'k' => "Sudut pandang dikenali dari kata ganti yang digunakan pengarang dalam menceritakan kisah."
                    ]
                ];
            } else {
                $questions = [
                    1 => [
                        'p' => "Tokoh dalam cerita pendek yang selalu digambarkan baik, jujur, dan membela kebenaran disebut tokoh...",
                        'a' => "Protagonis",
                        'b' => "Antagonis",
                        'c' => "Tritagonis",
                        'd' => "Figuran",
                        'e' => "Sentral",
                        'k' => "Protagonis adalah tokoh utama yang memiliki watak baik sebagai pusat cerita."
                    ],
                    2 => [
                        'p' => "Bagian alur cerita yang menceritakan puncak ketegangan atau konflik utama yang paling menegangkan dinamakan...",
                        'a' => "Klimaks",
                        'b' => "Eksposisi",
                        'c' => "Komplikasi",
                        'd' => "Resolusi",
                        'e' => "Denouement",
                        'k' => "Klimaks adalah puncak ketegangan/konflik tertinggi dalam alur cerita."
                    ],
                    3 => [
                        'p' => "Latar tempat, waktu, dan suasana dalam sebuah cerita pendek termasuk unsur intrinsik yang disebut...",
                        'a' => "Setting / Latar",
                        'b' => "Alur",
                        'c' => "Amanat",
                        'd' => "Sudut Pandang",
                        'e' => "Konflik",
                        'k' => "Setting/Latar meliputi keterangan tempat, waktu, dan kondisi sosial/suasana dalam cerita."
                    ]
                ];
            }
        } elseif (strpos($topikLower, 'prosedur') !== false || strpos($topikLower, 'langkah') !== false || strpos($topikLower, 'cara membuat') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis struktur teks prosedur langkah-langkah " . $topikClean;
            $questions = [
                1 => [
                    'p' => "Bagian dari teks prosedur yang berisi pernyataan tujuan dan alasan mengapa suatu kegiatan dilakukan disebut...",
                    'a' => "Tujuan / Introduksi",
                    'b' => "Langkah-Langkah",
                    'c' => "Penutup",
                    'd' => "Bahan dan Alat",
                    'e' => "Simpulan",
                    'k' => "Bagian tujuan berisi pernyataan mengapa prosedur tersebut perlu dilakukan."
                ],
                2 => [
                    'p' => "Ciri khas kalimat dalam teks prosedur yang memberi perintah atau instruksi kepada pembaca adalah kalimat...",
                    'a' => "Imperatif (kalimat perintah)",
                    'b' => "Interogatif (kalimat tanya)",
                    'c' => "Deklaratif (kalimat pernyataan)",
                    'd' => "Eksklamatif (kalimat seru)",
                    'e' => "Kondisional (kalimat syarat)",
                    'k' => "Teks prosedur didominasi kalimat imperatif/perintah untuk mengarahkan pembaca."
                ]
            ];
        } elseif (strpos($topikLower, 'persuasi') !== false || strpos($topikLower, 'iklan') !== false || strpos($topikLower, 'slogan') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis teks persuasi dan kaidah iklan slogan " . $topikClean;
            $questions = [
                1 => [
                    'p' => "Teks persuasi adalah teks yang bertujuan utama untuk...",
                    'a' => "Memengaruhi dan mengajak pembaca untuk melakukan sesuatu",
                    'b' => "Menyampaikan informasi secara objektif tanpa opini",
                    'c' => "Menghibur pembaca melalui cerita yang menarik",
                    'd' => "Menjelaskan langkah-langkah suatu kegiatan secara runtut",
                    'e' => "Menggambarkan tempat dan suasana secara detail",
                    'k' => "Teks persuasi bersifat meyakinkan dan mengajak pembaca untuk mengikuti pandangan penulis."
                ],
                2 => [
                    'p' => "Kalimat dalam teks persuasi/iklan yang bertujuan membujuk dengan memberikan bukti dan fakta untuk meyakinkan pembaca disebut kalimat...",
                    'a' => "Kalimat Persuasif berbasis Fakta",
                    'b' => "Kalimat Deskriptif",
                    'c' => "Kalimat Naratif",
                    'd' => "Kalimat Retoris",
                    'e' => "Kalimat Eksklamatif",
                    'k' => "Kalimat persuasif berbasis fakta meyakinkan dengan data/bukti nyata."
                ]
            ];
        } elseif (strpos($topikLower, 'eksposisi') !== false || strpos($topikLower, 'argumentasi') !== false || strpos($topikLower, 'diskusi') !== false || strpos($topikLower, 'negosiasi') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis teks eksposisi argumentasi negosiasi " . $topikClean;
            $questions = [
                1 => [
                    'p' => "Struktur teks eksposisi yang berisi pendapat/posisi penulis terhadap suatu isu disebut...",
                    'a' => "Tesis",
                    'b' => "Argumentasi",
                    'c' => "Penegasan Ulang",
                    'd' => "Deskripsi",
                    'e' => "Orientasi",
                    'k' => "Tesis merupakan pernyataan pendapat/posisi penulis yang menjadi inti gagasan eksposisi."
                ],
                2 => [
                    'p' => "Bagian teks eksposisi yang berisi bukti, data, dan alasan untuk mendukung tesis disebut...",
                    'a' => "Argumentasi",
                    'b' => "Tesis",
                    'c' => "Penegasan Ulang",
                    'd' => "Orientasi",
                    'e' => "Komplikasi",
                    'k' => "Argumentasi berisi fakta, data, dan alasan logis yang mendukung tesis penulis."
                ]
            ];
        } elseif (strpos($topikLower, 'anekdot') !== false || strpos($topikLower, 'humor') !== false || strpos($topikLower, 'sindiran') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis teks anekdot struktur humor dan sindiran " . $topikClean;
            $questions = [
                1 => [
                    'p' => "Teks anekdot adalah teks yang bersifat lucu/humoris dan bertujuan utama untuk...",
                    'a' => "Menyindir kondisi sosial/tokoh tertentu secara terselubung",
                    'b' => "Menghibur semata tanpa pesan moral",
                    'c' => "Menjelaskan fenomena alam secara ilmiah",
                    'd' => "Memberi petunjuk teknis suatu kegiatan",
                    'e' => "Menceritakan biografi tokoh inspiratif",
                    'k' => "Anekdot menyampaikan kritik/sindiran melalui cerita lucu atau humor."
                ],
                2 => [
                    'p' => "Bagian teks anekdot yang berisi inti cerita lucu yang menjadi puncak dari sindiran disebut...",
                    'a' => "Punchline / Krisis",
                    'b' => "Orientasi",
                    'c' => "Reaksi",
                    'd' => "Koda",
                    'e' => "Abstraksi",
                    'k' => "Krisis/Punchline adalah bagian paling lucu/mengejutkan yang menjadi inti sindiran anekdot."
                ]
            ];
        } elseif (strpos($topikLower, 'drama') !== false || strpos($topikLower, 'sandiwara') !== false || strpos($topikLower, 'teater') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis unsur drama dan seni teater " . $topikClean;
            $questions = [
                1 => [
                    'p' => "Percakapan antar tokoh dalam naskah drama yang menjadi inti jalannya cerita disebut...",
                    'a' => "Dialog",
                    'b' => "Prolog",
                    'c' => "Epilog",
                    'd' => "Monolog",
                    'e' => "Narasi",
                    'k' => "Dialog adalah percakapan dua arah antar tokoh yang menggerakkan alur drama."
                ],
                2 => [
                    'p' => "Keterangan tentang situasi, waktu, tempat, atau ekspresi tokoh yang ditulis dalam tanda kurung pada naskah drama disebut...",
                    'a' => "Petunjuk Laku / Stage Direction",
                    'b' => "Dialog",
                    'c' => "Prolog",
                    'd' => "Babak",
                    'e' => "Adegan",
                    'k' => "Petunjuk laku/stage direction memberi arahan kepada aktor tentang tindakan yang harus dilakukan."
                ]
            ];
        } elseif (strpos($topikLower, 'majas') !== false || strpos($topikLower, 'gaya bahasa') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";
            $promptUse = "infografis analisis majas dan gaya bahasa " . $topikClean . " no " . $index;

            $questions = [

                1 => [
                    'p' => "Perhatikan kalimat berikut: <em>'Angin malam membisikkan rahasia kegelapan di telinganya.'</em> Majas apakah yang dominan pada kalimat tersebut?",
                    'a' => "Personifikasi",
                    'b' => "Hiperbola",
                    'c' => "Metafora",
                    'd' => "Simile",
                    'e' => "Litotes",
                    'k' => "Personifikasi memberikan sifat manusia (membisikkan) kepada benda mati (angin)."
                ],
                2 => [
                    'p' => "Kalimat di bawah ini yang menggunakan majas <strong>hiperbola</strong> (pengungkapan berlebihan yang melampaui kenyataan) adalah...",
                    'a' => "Suaranya yang lantang menggelegar membelah angkasa.",
                    'b' => "Hampirilah gubuk reot kami yang sederhana ini.",
                    'c' => "Perpustakaan sekolah merupakan gudang ilmu pengetahuan.",
                    'd' => "Wajahnya tampak pucat bagaikan bulan kesiangan.",
                    'e' => "Beliau adalah bunga desa di kampung kami.",
                    'k' => "Hiperbola menyatakan sesuatu secara berlebihan (menggelegar membelah angkasa)."
                ],
                3 => [
                    'p' => "Kalimat <em>'Dewi malam menyinari desa yang sunyi itu'</em> menggunakan majas...",
                    'a' => "Metafora",
                    'b' => "Personifikasi",
                    'c' => "Litotes",
                    'd' => "Ironi",
                    'e' => "Sarkasme",
                    'k' => "Metafora membandingkan dua hal secara langsung tanpa kata pembanding ('Dewi malam' = bulan)."
                ],
                4 => [
                    'p' => "Kalimat <em>'Terimalah hadiah yang tidak seberapa dan ala kadarnya ini dari kami'</em> menggunakan majas...",
                    'a' => "Litotes",
                    'b' => "Hiperbola",
                    'c' => "Personifikasi",
                    'd' => "Ironi",
                    'e' => "Metafora",
                    'k' => "Litotes menggunakan ungkapan merendahkan diri untuk memperhalus makna."
                ],
                5 => [
                    'p' => "Manakah kalimat berikut yang mengandung majas <strong>simile / perumpamaan</strong> (menggunakan kata pembanding 'seperti/bagaikan')?",
                    'a' => "Semangatnya membara bagaikan api yang tak kunjung padam.",
                    'b' => "Pena menari-nari di atas kertas putih.",
                    'c' => "Raja siang telah terbit di ufuk timur.",
                    'd' => "Bagus sekali tulisanmu sampai tidak bisa dibaca.",
                    'e' => "Pikirannya buntu seperti tembok beton.",
                    'k' => "Simile membandingkan dua hal secara eksplisit menggunakan kata 'bagaikan/seperti'."
                ],
                6 => [
                    'p' => "Kalimat <em>'Bersih sekali kamarmu, sampai pakaian kotor berserakan di mana-mana'</em> menggunakan majas...",
                    'a' => "Ironi",
                    'b' => "Litotes",
                    'c' => "Metafora",
                    'd' => "Hiperbola",
                    'e' => "Personifikasi",
                    'k' => "Ironi adalah sindiran halus dengan menyatakan hal yang sebaliknya."
                ]
            ];
        } elseif (strpos($topikLower, 'observasi') !== false || strpos($topikLower, 'laporan') !== false) {
            $defaultRef = "Pusat Asesmen Pendidikan Kemendikbudristek";
            $promptUse = "infografis teks laporan hasil observasi " . $topikClean . " no " . $index;

            $questions = [
                1 => [
                    'p' => "Dalam struktur Teks Laporan Hasil Observasi <strong>{$topikClean}</strong>, bagian awal yang berisi definisi umum, klasifikasi, dan latar belakang objek disebut...",
                    'a' => "Pernyataan Umum / Klasifikasi",
                    'b' => "Deskripsi Bagian",
                    'c' => "Deskripsi Manfaat",
                    'd' => "Penutup / Penegasan Ulang",
                    'e' => "Argumentasi Penulis",
                    'k' => "Pernyataan umum merupakan bagian awal laporan observasi yang memuat definisi/klasifikasi objek."
                ],
                2 => [
                    'p' => "Ciri utama bahasa yang digunakan dalam penulisan Teks Laporan Hasil Observasi <strong>{$topikClean}</strong> adalah...",
                    'a' => "Menggunakan kalimat fakta obyektif berdasarkan hasil pengamatan langsung tanpa opini subjektif.",
                    'b' => "Menggunakan ungkapan kiasan dan majas drama yang emosional.",
                    'c' => "Menggunakan kalimat ajakan/persuasi untuk mempengaruhi pembaca.",
                    'd' => "Menggunakan kata ganti orang pertama (aku/saya) dalam setiap paragraf.",
                    'e' => "Menggunakan istilah gaul populer untuk menarik minat pembaca.",
                    'k' => "Laporan observasi bersifat objektif dan menyajikan data fakta hasil pengamatan."
                ],
                3 => [
                    'p' => "Bagian Teks Laporan Hasil Observasi <strong>{$topikClean}</strong> yang menjelaskan kegunaan, fungsi, atau nilai praktis objek pengamatan bagi kehidupan dinamakan...",
                    'a' => "Deskripsi Manfaat",
                    'b' => "Pernyataan Umum",
                    'c' => "Deskripsi Bagian",
                    'd' => "Tesis Utama",
                    'e' => "Orientasi Teks",
                    'k' => "Deskripsi manfaat memaparkan kegunaan atau nilai fungsi objek bagi kehidupan."
                ]
            ];
        } elseif (strpos($mapelLower, 'indonesia') !== false || strpos($mapelLower, 'sastra') !== false || strpos($topikLower, 'teks') !== false || strpos($topikLower, 'bacaan') !== false) {
            $defaultRef = "Badan Pengembangan dan Pembinaan Bahasa Kemendikbudristek";

            $prompts = [
                1 => "infografis konsep dasar dan struktur utama materi " . $topikClean,
                2 => "diagram analisis kaidah kebahasaan majas dan PUEBI " . $topikClean,
                3 => "infografis gagasan utama dan paragraf deduktif induktif " . $topikClean,
                4 => "diagram evaluasi kritis fakta vs opini teks " . $topikClean,
                5 => "infografis teknik penyuntingan tata bahasa dan alur paragraf " . $topikClean,
                6 => "diagram makna istilah teknis dan kosa kata baku " . $topikClean,
                7 => "infografis langkah penulisan dan kerangka karangan " . $topikClean,
                8 => "diagram simpulan logis dan pesan tersirat " . $topikClean,
            ];
            $promptUse = $prompts[($index - 1) % 8 + 1] ?? ("infografis materi " . $topikClean);

            // Ambil penggalan teks wacana untuk dimasukkan ke soal
            $kutipanWacana = '';
            $refPrefix = '';
            if (!empty($refContent)) {
                $bersih = trim(preg_replace('/\s+/', ' ', strip_tags($refContent)));
                preg_match('/^(.{30,120}?[.,;!?\-–])/u', $bersih, $m);
                $kutipanWacana = !empty($m[1]) ? htmlspecialchars(trim($m[1])) : htmlspecialchars(substr($bersih, 0, 120));
                $refPrefix = "Bacalah teks wacana di atas dengan saksama, kemudian jawab pertanyaan berikut:<br><br>";
            }

            if (!empty($refContent)) {
                // Mode wacana: soal merujuk ke teks yang ada di atas
                $questions = [
                    1 => [
                        'p' => "{$refPrefix}Gagasan pokok / ide utama yang terdapat dalam teks wacana di atas adalah...",
                        'a' => "Pernyataan umum yang menjadi inti pembahasan dan ditopang oleh kalimat-kalimat penjelas",
                        'b' => "Kalimat penutup yang hanya bersifat penyimpul tanpa muatan utama",
                        'c' => "Kalimat ajakan yang bersifat persuasif",
                        'd' => "Pertanyaan retoris yang tidak memerlukan jawaban",
                        'e' => "Teks tidak memiliki gagasan pokok yang jelas",
                        'k' => "Gagasan pokok adalah ide utama yang menjadi inti paragraf dan ditopang oleh kalimat penjelas."
                    ],
                    2 => [
                        'p' => "{$refPrefix}Berdasarkan teks di atas, kalimat berikut: <em>\"{$kutipanWacana}\"</em> merupakan kalimat...",
                        'a' => "Kalimat fakta — menyatakan hal yang dapat dibuktikan kebenarannya",
                        'b' => "Kalimat opini — menyatakan pendapat/penilaian subjektif",
                        'c' => "Kalimat tanya retoris tanpa jawaban",
                        'd' => "Kalimat perintah/imperatif",
                        'e' => "Kalimat ekspresif yang mengandung emosi penulis",
                        'k' => "Kalimat fakta mengandung data yang dapat diverifikasi; kalimat opini mengandung penilaian subjektif."
                    ],
                    3 => [
                        'p' => "{$refPrefix}Jenis/struktur teks yang paling tepat menggambarkan wacana di atas adalah...",
                        'a' => "Teks eksposisi (menjelaskan dan memaparkan informasi secara sistematis)",
                        'b' => "Teks narasi (menceritakan peristiwa secara kronologis)",
                        'c' => "Teks deskripsi (menggambarkan objek secara detail indrawi)",
                        'd' => "Teks prosedur (memberi petunjuk langkah-langkah)",
                        'e' => "Teks argumentasi (membuktikan pendapat dengan alasan logis)",
                        'k' => "Identifikasi jenis teks dari tujuan dan struktur penyajian informasinya."
                    ],
                    4 => [
                        'p' => "{$refPrefix}Penulis teks di atas menggunakan sudut pandang / posisi sebagai...",
                        'a' => "Penulis objektif yang memaparkan fakta tanpa keberpihakan",
                        'b' => "Penulis subjektif yang hanya menyampaikan opini pribadi",
                        'c' => "Penulis persuasif yang mengajak pembaca melakukan tindakan tertentu",
                        'd' => "Penulis naratif yang menceritakan kisah dari perspektif orang pertama",
                        'e' => "Penulis deskriptif yang hanya menggambarkan tanpa memberikan analisis",
                        'k' => "Sudut pandang penulis terlihat dari pilihan kata, struktur teks, dan tujuan penulisan."
                    ],
                    5 => [
                        'p' => "{$refPrefix}Kalimat yang mengandung makna <strong>konotatif (bukan makna harfiah)</strong> dalam teks di atas adalah kalimat yang...",
                        'a' => "Menggunakan ungkapan kiasan atau perumpamaan yang bermakna lebih dari arti literalnya",
                        'b' => "Hanya menyampaikan data angka dan statistik secara harfiah",
                        'c' => "Berisi perintah langsung tanpa makna tersembunyi",
                        'd' => "Merupakan kalimat tanya tanpa nilai kias",
                        'e' => "Tidak terdapat kalimat bermakna konotatif dalam teks ini",
                        'k' => "Makna konotatif adalah makna kias/kiasan yang melampaui arti harafiah kata tersebut."
                    ],
                    6 => [
                        'p' => "{$refPrefix}Simpulan yang paling tepat berdasarkan keseluruhan isi teks di atas adalah...",
                        'a' => "Teks menyampaikan informasi yang relevan dan dapat dijadikan bahan pembelajaran bermakna",
                        'b' => "Teks tidak memiliki kesimpulan yang dapat ditarik",
                        'c' => "Simpulan teks bertentangan dengan premis awal yang disampaikan",
                        'd' => "Teks hanya berisi data tanpa ada implikasi atau makna kontekstual",
                        'e' => "Seluruh informasi dalam teks bersifat fiktif belaka",
                        'k' => "Simpulan merefleksikan intisari dari keseluruhan isi dan tujuan teks."
                    ],
                    7 => [
                        'p' => "{$refPrefix}Konjungsi (kata hubung) yang tepat untuk memperjelas hubungan sebab-akibat dalam konteks teks wacana di atas adalah...",
                        'a' => "Oleh karena itu / sehingga / dengan demikian",
                        'b' => "Tetapi / namun / akan tetapi",
                        'c' => "Dan / serta / juga",
                        'd' => "Atau / ataupun / maupun",
                        'e' => "Bahwa / apabila / meskipun",
                        'k' => "Konjungsi sebab-akibat (kausalitas) seperti 'oleh karena itu', 'sehingga', 'akibatnya' menghubungkan klausa penyebab dan dampaknya."
                    ],
                    8 => [
                        'p' => "{$refPrefix}Amanat / pesan yang ingin disampaikan penulis melalui teks wacana di atas kepada pembaca adalah...",
                        'a' => "Pembaca diharapkan memperoleh pemahaman, wawasan, atau pelajaran dari informasi yang disajikan",
                        'b' => "Teks tidak mengandung pesan apapun bagi pembaca",
                        'c' => "Penulis hanya bertujuan menyenangkan diri sendiri dalam menulis",
                        'd' => "Pesan teks bersifat destruktif dan tidak layak disebarluaskan",
                        'e' => "Teks hanya dibuat untuk keperluan formatif tanpa tujuan komunikatif",
                        'k' => "Setiap teks yang baik mengandung pesan/amanat yang bermanfaat bagi pembaca."
                    ]
                ];
            } else {
                // Mode standalone: tanpa wacana
                $questions = [
                    1 => [
                        'p' => "Berdasarkan pemahaman konsep materi <strong>{$topikClean}</strong>{$contextQuote} pada mata pelajaran {$mapel}, manakah di bawah ini yang merupakan definisi dan struktur utama yang paling tepat?",
                        'a' => "Terdiri dari bagian pengenalan umum/tesis yang dilanjutkan dengan deretan penjelasan sistematis dan penutup/penegasan ulang.",
                        'b' => "Hanya berisi opini pribadi penulis tanpa dilengkapi data dan fakta pendukung.",
                        'c' => "Menggunakan susunan kalimat acak tanpa memperhatikan hubungan sebab-akibat.",
                        'd' => "Diakhiri dengan kalimat perintah tanpa adanya simpulan materi.",
                        'e' => "Mengabaikan penggunaan tanda baca dan struktur paragraf formal.",
                        'k' => "Struktur baku teks terdiri dari pengenalan/tesis, deretan penjelasan logis, dan penutup/penegasan ulang."
                    ],
                    2 => [
                        'p' => "Dalam analisis kaidah kebahasaan materi <strong>{$topikClean}</strong>, manakah ciri ragam bahasa baku dan kalimat efektif yang benar?",
                        'a' => "Menggunakan kata tugas, konjungsi antarklausa, dan kalimat efektif yang lugas tanpa unsur redundansi.",
                        'b' => "Menggunakan kosa kata gaul informal agar karangan tampak santai.",
                        'c' => "Menumpuk kata berulang-ulang dalam satu kalimat tanpa subjek yang jelas.",
                        'd' => "Mengganti semua kata benda dengan kata ganti orang pertama.",
                        'e' => "Menghilangkan tanda titik dan koma pada setiap akhir kalimat.",
                        'k' => "Kaidah kebahasaan baku mengutamakan efisiensi kata, ketepatan konjungsi, dan kelugasan makna."
                    ],
                    3 => [
                        'p' => "Cermatilah paragraf materi <strong>{$topikClean}</strong> berikut. Manakah analisis gagasan utama dan kalimat penjelas yang paling tepat?",
                        'a' => "Gagasan utama terletak pada kalimat topik yang kemudian diperjelas secara rincian oleh kalimat-kalimat pengembang.",
                        'b' => "Setiap kalimat dalam paragraf merupakan gagasan utama yang berdiri sendiri.",
                        'c' => "Gagasan utama tersirat hanya pada kata pertama dari kalimat pembuka.",
                        'd' => "Kalimat penjelas bertentangan secara langsung dengan gagasan utama paragraf.",
                        'e' => "Gagasan utama tidak dapat ditentukan dalam paragraf eksposisi.",
                        'k' => "Paragraf yang koheren memiliki satu gagasan utama yang ditopang oleh runtutan kalimat penjelas."
                    ],
                    4 => [
                        'p' => "Apabila dilakukan evaluasi kritis terhadap teks materi <strong>{$topikClean}</strong>, manakah kriteria paling tepat untuk membedakan antara fakta dan opini?",
                        'a' => "Fakta teruji kebenarannya melalui data empiris dan angka, sedangkan opini berisi pendapat/penilaian subjektif.",
                        'b' => "Fakta selalu berbentuk kalimat tanya, sedangkan opini selalu berbentuk kalimat perintah.",
                        'c' => "Opini lebih tepercaya daripada fakta yang dipublikasikan oleh lembaga resmi.",
                        'd' => "Fakta tidak memerlukan bukti pendukung dalam penulisan karangan.",
                        'e' => "Fakta dan opini memiliki makna yang identik dalam analisis bahasa.",
                        'k' => "Fakta didasarkan pada bukti nyata/data terverifikasi, sementara opini merupakan pandangan/penilaian subjektif."
                    ],
                    5 => [
                        'p' => "Seorang penulis hendak menyunting draf karangan tentang <strong>{$topikClean}</strong> agar lebih komunikatif. Apakah langkah perbaikan yang paling efektif?",
                        'a' => "Menyusun alur pemikiran secara berurutan, mengoreksi ejaan (EYD/PUEBI), dan mengeliminasi kata-kata mubazir.",
                        'b' => "Menambahkan kata-kata asing tanpa menyertakan padanan kata bakunya.",
                        'c' => "Menhapus seluruh uraian penjelas dan membiarkan draf dalam bentuk poin singkat.",
                        'd' => "Mengubah struktur paragraf menjadi pola acak tanpa garis besar.",
                        'e' => "Mengganti judul teks dengan topik yang tidak relevan.",
                        'k' => "Penyuntingan yang efektif berfokus pada kepaduan paragraf, kebenaran ejaan, dan kehematan kata."
                    ],
                    6 => [
                        'p' => "Dalam konteks kosa kata dan istilah teknis materi <strong>{$topikClean}</strong>, manakah makna atau definisi kata yang paling akurat?",
                        'a' => "Makna istilah ditentukan oleh bidang keilmuan materi dan penggunaannya dalam kalimat baku.",
                        'b' => "Makna istilah berubah tergantung pada selera pembaca tanpa acuan kamus.",
                        'c' => "Setiap istilah teknis memiliki makna yang persis sama dengan kata populer sehari-hari.",
                        'd' => "Istilah teknis tidak boleh dicantumkan dalam karya tulis ilmiah.",
                        'e' => "Makna kata serapan hanya berlaku untuk bahasa lisan informal.",
                        'k' => "Istilah teknis memiliki definisi spesifik dalam konsensus bidang ilmu dan KBBI."
                    ],
                    7 => [
                        'p' => "Ketika merancang kerangka penulisan karangan dengan topik <strong>{$topikClean}</strong>, manakah urutan tahap kerja yang paling sistematis?",
                        'a' => "Menentukan topik & tujuan, mengumpulkan data referensi, menyusun kerangka alur, dan mengembangkan draf paragraf.",
                        'b' => "Langsung menulis tanpa menentukan topik dan sasaran pembaca.",
                        'c' => "Menyunting ejaan terlebih dahulu sebelum menentukan ide utama cerita.",
                        'd' => "Mengutip seluruh teks orang lain tanpa menyusun ringkasan sendiri.",
                        'e' => "Membuat kesimpulan di awal sebelum menuliskan latar belakang masalah.",
                        'k' => "Tahap penulisan sistematis meliputi pra-penulisan (topik/kerangka), penulisan draf, dan pasca-penulisan (penyuntingan)."
                    ],
                    8 => [
                        'p' => "Berdasarkan analisis menyeluruh terhadap materi <strong>{$topikClean}</strong>, apakah simpulan utama dan pesan tersirat yang dapat ditarik?",
                        'a' => "Pemahaman mendalam terhadap struktur dan isi materi memberikan landasan berpikir kritis serta wawasan kontekstual yang luas.",
                        'b' => "Materi ini hanya berlaku untuk hafalan ujian tanpa kegunaan dalam kehidupan.",
                        'c' => "Simpulan teks dapat bertolak belakang dengan isi uraian paragraf sebelumnya.",
                        'd' => "Pesan tersirat tidak berhubungan dengan gagasan yang disampaikan penulis.",
                        'e' => "Informasi dalam bacaan tidak memiliki manfaat ilmiah.",
                        'k' => "Simpulan menyeluruh merefleksikan pengintegrasian ide utama dan relevansi kontekstual materi."
                    ]
                ];
            }
        } elseif (strpos($topikLower, 'fotosintesis') !== false || strpos($topikLower, 'tumbuhan') !== false || strpos($topikLower, 'daun') !== false) {
            $defaultRef = "Buku IPA & Biologi Kurikulum Merdeka Kemendikbudristek";
            $promptUse = "diagram reaksi fotosintesis pada daun kloroplas " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Proses pembuatan makanan pada tumbuhan hijau dengan bantuan sinar matahari dan klorofil dinamakan...",
                    'a' => "Fotosintesis",
                    'b' => "Respirasi",
                    'c' => "Transpirasi",
                    'd' => "Gutasi",
                    'e' => "Osmosis",
                    'k' => "Fotosintesis adalah proses pembentukan zat makanan (glukosa) pada tumbuhan hijau dengan bantuan cahaya matahari."
                ],
                2 => [
                    'p' => "Zat yang dihasilkan dari proses fotosintesis tumbuhan dan sangat dibutuhkan oleh manusia serta hewan untuk bernapas adalah...",
                    'a' => "Oksigen (O2)",
                    'b' => "Karbondioksida (CO2)",
                    'c' => "Nitrogen (N2)",
                    'd' => "Karbonmonoksida (CO)",
                    'e' => "Hidrogen (H2)",
                    'k' => "Hasil utama fotosintesis adalah Glukosa (C6H12O6) dan Oksigen (O2)."
                ],
                3 => [
                    'p' => "Pigmen hijau pada daun tumbuhan yang berfungsi menyerap energi cahaya matahari dinamakan...",
                    'a' => "Klorofil",
                    'b' => "Karoten",
                    'c' => "Xantofil",
                    'd' => "Stomata",
                    'e' => "Kloroplas",
                    'k' => "Klorofil adalah zat hijau daun pembawa energi pembakar fotosintesis."
                ]
            ];
        } elseif (strpos($topikLower, 'surya') !== false || strpos($topikLower, 'planet') !== false || strpos($topikLower, 'bumi') !== false || strpos($topikLower, 'bulan') !== false) {
            $defaultRef = "LAPAN & Ensiklopedi Astronomi Populer";
            $promptUse = "infografis susunan planet dalam sistem tata surya " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Peristiwa perputaran Bumi pada porosnya dari barat ke timur dinamakan rotasi Bumi. Dampak langsung dari terjadinya rotasi Bumi adalah...",
                    'a' => "Terjadinya pergantian siang dan malam",
                    'b' => "Pergantian empat musim di daerah kutub",
                    'c' => "Perubahan lamanya siang dan malam sepanjang tahun",
                    'd' => "Gerhana matahari total",
                    'e' => "Pergeseran gerak semut tahunan matahari",
                    'k' => "Rotasi Bumi (24 jam) menyebabkan bagian bumi bergantian menghadap matahari (siang) dan membelakangi (malam)."
                ],
                2 => [
                    'p' => "Planet terbesar dalam sistem Tata Surya kita yang memiliki julukan planet raksasa gas adalah...",
                    'a' => "Yupiter",
                    'b' => "Saturnus",
                    'c' => "Neptunus",
                    'd' => "Mars",
                    'e' => "Uranus",
                    'k' => "Yupiter merupakan planet dengan ukuran dan massa terbesar dalam Tata Surya."
                ]
            ];
        } elseif (strpos($mapelLower, 'matematika') !== false || strpos($mapelLower, 'mtk') !== false || strpos($topikLower, 'hitung') !== false || strpos($topikLower, 'pecahan') !== false || strpos($topikLower, 'persamaan') !== false || strpos($topikLower, 'aljabar') !== false || strpos($topikLower, 'bangun') !== false) {
            $defaultRef = "Buku Pembelajaran Matematika Kurikulum Merdeka";
            $promptUse = "diagram geometri dan persamaan matematika " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Berapakah hasil dari operasi penjumlahan pecahan <strong>1/2 + 1/4</strong>?",
                    'a' => "3/4",
                    'b' => "2/4",
                    'c' => "2/6",
                    'd' => "1/8",
                    'e' => "4/4",
                    'k' => "Menyamakan penyebut: 1/2 = 2/4. Maka 2/4 + 1/4 = 3/4."
                ],
                2 => [
                    'p' => "Sebuah kubus memiliki panjang rusuk <strong>5 cm</strong>. Berapakah volume kubus tersebut?",
                    'a' => "125 cm³",
                    'b' => "25 cm³",
                    'c' => "100 cm³",
                    'd' => "150 cm³",
                    'e' => "75 cm³",
                    'k' => "Rumus Volume Kubus = s x s x s = 5 x 5 x 5 = 125 cm³."
                ],
                3 => [
                    'p' => "Jika diketahui persamaan aljabar <strong>2x + 3 = 11</strong>, maka nilai <strong>x</strong> yang memenuhi adalah...",
                    'a' => "4",
                    'b' => "3",
                    'c' => "5",
                    'd' => "2",
                    'e' => "6",
                    'k' => "2x = 11 - 3 => 2x = 8 => x = 4."
                ],
                4 => [
                    'p' => "Sebuah segitiga siku-siku memiliki panjang sisi alas 6 cm dan tinggi 8 cm. Berapakah panjang sisi miring (hipotenusa) segitiga tersebut?",
                    'a' => "10 cm",
                    'b' => "12 cm",
                    'c' => "14 cm",
                    'd' => "9 cm",
                    'e' => "15 cm",
                    'k' => "Teorema Pythagoras: c = √(6² + 8²) = √(36 + 64) = √100 = 10 cm."
                ]
            ];
        } elseif (strpos($mapelLower, 'inggris') !== false || strpos($mapelLower, 'english') !== false || strpos($topikLower, 'tenses') !== false || strpos($topikLower, 'text') !== false) {
            $defaultRef = "Cambridge English Assessment & Kemendikbudristek";
            $promptUse = "infografis english grammar and vocabulary " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Look at the sentence: <em>'She ... to school by bicycle every morning.'</em> Choose the correct verb to complete the sentence!",
                    'a' => "goes",
                    'b' => "go",
                    'c' => "going",
                    'd' => "went",
                    'e' => "gone",
                    'k' => "Subject 'She' in Simple Present Tense takes verb + es (goes)."
                ],
                2 => [
                    'p' => "What is the passive voice form of the sentence: <em>'The teacher opens the door'</em>?",
                    'a' => "The door is opened by the teacher",
                    'b' => "The door opened by the teacher",
                    'c' => "The door was open by the teacher",
                    'd' => "The teacher is opening the door",
                    'e' => "The door has been open by teacher",
                    'k' => "Passive Simple Present: Subject + is/am/are + Verb 3 (The door is opened)."
                ],
                3 => [
                    'p' => "Rearrange the jumbled words into a correct sentence: <em>(yesterday - went - We - to - the - beach)</em>",
                    'a' => "We went to the beach yesterday",
                    'b' => "We yesterday went to the beach",
                    'c' => "Yesterday to the beach we went",
                    'd' => "Went we to the beach yesterday",
                    'e' => "To the beach yesterday we went",
                    'k' => "Correct English word order: Subject (We) + Verb (went) + Complement (to the beach) + Adverb of time (yesterday)."
                ]
            ];
        } elseif (strpos($mapelLower, 'agama') !== false || strpos($mapelLower, 'pai') !== false || strpos($topikLower, 'tajwid') !== false || strpos($topikLower, 'zakat') !== false || strpos($topikLower, 'shalat') !== false || strpos($topikLower, 'iman') !== false || strpos($topikLower, 'islam') !== false) {
            $defaultRef = "Buku Pendidikan Agama Islam Kemendikbudristek & Kemenag";
            $promptUse = "infografis pendidikan agama islam " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Rukun Islam yang ketiga yang wajib dilaksanakan oleh umat Islam yang mampu secara harta adalah...",
                    'a' => "Menunaikan Zakat",
                    'b' => "Mengucapkan Dua Kalimat Syahadat",
                    'c' => "Mendirikan Shalat 5 Waktu",
                    'd' => "Melaksanakan Puasa Ramadhan",
                    'e' => "Menunaikan Ibadah Haji",
                    'k' => "Urutan Rukun Islam: 1. Syahadat, 2. Shalat, 3. Zakat, 4. Puasa, 5. Haji."
                ],
                2 => [
                    'p' => "Hukum bacaan ilmu Tajwid apabila huruf <strong>Nun sukun (نْ) atau Tanwin</strong> bertemu dengan huruf <strong>Ba (ب)</strong> dinamakan...",
                    'a' => "Iqlab",
                    'b' => "Izhar Halqi",
                    'c' => "Idgham Bigunnah",
                    'd' => "Ikhfa Haqiqi",
                    'e' => "Idgham Bilagunnah",
                    'k' => "Iqlab terjadi jika Nun sukun/tanwin bertemu huruf Ba (membaca suara nun menjadi mim)."
                ],
                3 => [
                    'p' => "Salah satu sifat Asmaul Husna Allah SWT adalah <strong>Al-Khabir</strong>, yang artinya Allah Maha...",
                    'a' => "Maha Teliti / Mengetahui Rahasia",
                    'b' => "Maha Mendengar",
                    'c' => "Maha Melihat",
                    'd' => "Maha Pengampun",
                    'e' => "Maha Pencipta",
                    'k' => "Al-Khabir berarti Allah Maha Mengetahui segala sesuatu secara mendalam dan teliti."
                ]
            ];
        } elseif (strpos($mapelLower, 'pkn') !== false || strpos($mapelLower, 'ppkn') !== false || strpos($topikLower, 'pancasila') !== false || strpos($topikLower, 'uud') !== false || strpos($topikLower, 'norma') !== false || strpos($topikLower, 'hak') !== false) {
            $defaultRef = "Buku Pendidikan Pancasila & Kewarganegaraan Kemendikbudristek";
            $promptUse = "infografis pendidikan pancasila dan kewarganegaraan " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Sila Pancasila yang dilambangkan dengan simbol <strong>Rantai Emas</strong> dan mengajarkan nilai tenggang rasa serta kesetaraan derajat manusia adalah Sila ke-...",
                    'a' => "Kedua (Kemanusiaan yang Adil dan Beradab)",
                    'b' => "Pertama (Ketuhanan Yang Maha Esa)",
                    'c' => "Ketiga (Persatuan Indonesia)",
                    'd' => "Keempat (Kerakyatan yang Dipimpin...)",
                    'e' => "Kelima (Keadilan Sosial...)",
                    'k' => "Simbol Sila 2 adalah Rantai Emas melambangkan hubungan kemanusiaan yang erat dan adil."
                ],
                2 => [
                    'p' => "Sesuai UUD Negara Republik Indonesia Tahun 1945 Pasal 31 Ayat 1, setiap warga negara Indonesia berhak untuk mendapatkan...",
                    'a' => "Pendidikan",
                    'b' => "Pekerjaan dan Penghidupan Layak",
                    'c' => "Perlindungan Hukum",
                    'd' => "Jaminan Kesehatan Gratis",
                    'e' => "Bantuan Sosial",
                    'k' => "Pasal 31 UUD 1945 mengatur hak setiap warga negara untuk memperoleh pendidikan."
                ]
            ];
        } elseif (strpos($mapelLower, 'pjok') !== false || strpos($mapelLower, 'penjas') !== false || strpos($topikLower, 'olahraga') !== false || strpos($topikLower, 'bola') !== false || strpos($topikLower, 'basket') !== false) {
            $defaultRef = "Buku PJOK Kurikulum Merdeka Kemendikbudristek";
            $promptUse = "infografis teknik cabang olahraga pjok " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Jumlah pemain inti dalam satu tim sepak bola yang bertanding di lapangan adalah...",
                    'a' => "11 orang",
                    'b' => "5 orang",
                    'c' => "6 orang",
                    'd' => "9 orang",
                    'e' => "12 orang",
                    'k' => "Satu tim sepak bola terdiri dari 11 pemain di lapangan (termasuk penjaga gawang)."
                ],
                2 => [
                    'p' => "Teknik mengoper/mengumpan bola setinggi dada kepada teman satu tim dalam permainan bola basket dinamakan...",
                    'a' => "Chest Pass",
                    'b' => "Bounce Pass",
                    'c' => "Overhead Pass",
                    'd' => "Lay-up Shoot",
                    'e' => "Dribbling",
                    'k' => "Chest pass adalah teknik lemparan/operan bola basket lurus searah dada."
                ]
            ];
        } elseif (strpos($mapelLower, 'informatika') !== false || strpos($mapelLower, 'tik') !== false || strpos($topikLower, 'komputer') !== false || strpos($topikLower, 'excel') !== false || strpos($topikLower, 'hardware') !== false) {
            $defaultRef = "Buku Informatika & TIK Kemendikbudristek";
            $promptUse = "infografis ilmu komputer informatika " . $topikClean;

            $questions = [
                1 => [
                    'p' => "Perangkat keras (hardware) komputer yang berfungsi sebagai pemroses utama / pemikir pusat pengolah data dinamakan...",
                    'a' => "CPU (Central Processing Unit)",
                    'b' => "Harddisk",
                    'c' => "RAM",
                    'd' => "Power Supply",
                    'e' => "Monitor",
                    'k' => "CPU adalah otak utama komputer yang mengeksekusi instruksi dan pemrosesan data."
                ],
                2 => [
                    'p' => "Formula / fungsi pada Microsoft Excel yang digunakan untuk menghitung rata-rata dari sekumpulan data angka adalah...",
                    'a' => "=AVERAGE()",
                    'b' => "=SUM()",
                    'c' => "=COUNT()",
                    'd' => "=MAX()",
                    'e' => "=MIN()",
                    'k' => "Fungsi =AVERAGE(range) digunakan untuk menghitung nilai rata-rata aritmatika."
                ]
            ];
        } elseif (strpos($mapelLower, 'ipa') !== false || strpos($mapelLower, 'biologi') !== false || strpos($mapelLower, 'fisika') !== false || strpos($mapelLower, 'kimia') !== false) {
            $defaultRef = "Jurnal Sains & Edukasi Sains Kemendikbudristek";
            $promptUse = "diagram sains dan eksperimen " . $topikClean . " no " . $index;

            $questions = [
                1 => [
                    'p' => "Berdasarkan hukum dan prinsip sains materi <strong>{$topikClean}</strong> ({$mapel}), analisislah fenomena alam atau mekanisme utama yang terjadi!",
                    'a' => "Interaksi komponen dan perubahan energi terjadi secara teratur sesuai hukum kekekalan dan kesetimbangan alam.",
                    'b' => "Mekanisme fisik terjadi secara spontan tanpa dipengaruhi faktor suhu dan tekanan.",
                    'c' => "Massa zat dalam reaksi kimia/fisika hilang sepenuhnya tanpa sisa.",
                    'd' => "Hasil eksperimen tidak dapat diukur secara kuantitatif.",
                    'e' => "Sifat materi berubah secara acak tanpa adanya gaya luar.",
                    'k' => "Mekanisme sains tunduk pada hukum kekekalan massa/energi serta variabel kondisi terukur."
                ],
                2 => [
                    'p' => "Dalam rancangan eksperimen sains materi <strong>{$topikClean}</strong>, manakah analisis hubungan antara variabel bebas dan variabel terikat yang paling tepat?",
                    'a' => "Perubahan pada variabel bebas secara sengaja menyebabkan perubahan terukur pada variabel terikat.",
                    'b' => "Variabel terikat diatur tetap, sedangkan variabel kontrol diubah secara acak.",
                    'c' => "Variabel bebas tidak memiliki pengaruh terhadap hasil pengamatan laboratorium.",
                    'd' => "Semua variabel dalam eksperimen harus dibiarkan tanpa kendali.",
                    'e' => "Data hasil pengamatan tidak memerlukan tabel perbandingan.",
                    'k' => "Eksperimen yang valid memanipulasi variabel bebas untuk mengamati dampaknya terhadap variabel terikat."
                ],
                3 => [
                    'p' => "Dalam penerapan konsep <strong>{$topikClean}</strong> pada teknologi dan kehidupan sehari-hari, manakah inovasi terapan yang paling efisien?",
                    'a' => "Memanfaatkan prinsip kerja materi untuk meningkatkan efisiensi proses dan meminimalkan dampak limbah.",
                    'b' => "Menggunakan bahan berbahaya tanpa standar keselamatan kerja.",
                    'c' => "Menghentikan penggunaan teknologi ramah lingkungan.",
                    'd' => "Mengabaikan hukum sains demi menghemat biaya operasional.",
                    'e' => "Mengonsumsi energi secara berlebihan tanpa batas.",
                    'k' => "Penerapan sains modern berorientasi pada efisiensi sistem dan keberlanjutan lingkungan."
                ],
                4 => [
                    'p' => "Apabila terjadi pergeseran keseimbangan pada sistem materi <strong>{$topikClean}</strong>, bagaimana respon atau perbaikan ilmiah yang harus dilakukan?",
                    'a' => "Menganalisis faktor gangguan dan melakukan penyesuaian parameter agar sistem kembali stabil.",
                    'b' => "Membiarkan gangguan bertambah besar hingga sistem rusak total.",
                    'c' => "Menutup seluruh saluran masukan zat tanpa evaluasi.",
                    'd' => "Mengasumsikan sistem akan kembali normal tanpa tindakan perbaikan.",
                    'e' => "Mengganti instrumen ukur dengan estimasi kasat mata.",
                    'k' => "Prinsip kesetimbangan menuntut analisis koreksi parameter terhadap faktor pengganggu."
                ]
            ];
        } elseif (strpos($mapelLower, 'ips') !== false || strpos($mapelLower, 'geografi') !== false || strpos($mapelLower, 'sejarah') !== false || strpos($mapelLower, 'ekonomi') !== false) {
            $defaultRef = "Ensiklopedi IPS & Geografi Nusantara";
            $promptUse = "peta konsep dan analisis keruangan " . $topikClean . " no " . $index;

            $questions = [
                1 => [
                    'p' => "Berdasarkan analisis keruangan dan dinamika sosial materi <strong>{$topikClean}</strong> ({$mapel}), manakah faktor pendorong utama fenomena tersebut?",
                    'a' => "Interaksi antarwilayah, potensi sumber daya alam, serta adaptasi sosial budaya masyarakat.",
                    'b' => "Isolasi geografis mutlak yang menutup akses komunikasi.",
                    'c' => "Penataan ruang tanpa mempertimbangkan daya dukung lingkungan.",
                    'd' => "Hilangnya faktor ekonomi dalam kehidupan masyarakat.",
                    'e' => "Perubahan geografis tanpa keterkaitan sebab-akibat.",
                    'k' => "Interaksi spasial dan keterkaitan lingkungan-sosial mendorong dinamika masyarakat."
                ],
                2 => [
                    'p' => "Bagaimanakah strategi pembangunan berkelanjutan yang paling efektif untuk mengelola dampak <strong>{$topikClean}</strong>?",
                    'a' => "Mengintegrasikan konservasi lingkungan, partisipasi warga lokal, dan kepatuhan regulasi tata ruang.",
                    'b' => "Mengeksploitasi sumber daya secara masif untuk jangka pendek.",
                    'c' => "Mengabaikan analisis dampak lingkungan (AMDAL) dalam proyek kawasan.",
                    'd' => "Membatasi keterlibatan warga dalam pengambilan keputusan daerah.",
                    'e' => "Menghilangkan kawasan ruang terbuka hijau di wilayah perkotaan.",
                    'k' => "Pembangunan berkelanjutan mensyaratkan pilar ekologi, ekonomi, dan keadilan sosial."
                ],
                3 => [
                    'p' => "Apabila dianalisis dari kausalitas sejarah dan ekonomi materi <strong>{$topikClean}</strong>, apakah dampak jangka panjang yang dirasakan masyarakat?",
                    'a' => "Transformasi struktur sosial-ekonomi dan peningkatan kesejahteraan berbasis kearifan lokal.",
                    'b' => "Penurunan kualitas hidup akibat hilangnya mata pencaharian.",
                    'c' => "Ketiadaan perubahan budaya meskipun terjadi modernisasi.",
                    'd' => "Ketergantungan penuh pada pasokan komoditas luar negeri.",
                    'e' => "Kemunduran sistem pendidikan dan teknologi daerah.",
                    'k' => "Dinamika sejarah dan ekonomi menciptakan transformasi struktur sosial yang berkelanjutan."
                ]
            ];
        } else {
            $defaultRef = "Badan Standar & Asesmen Pendidikan Kemendikbudristek";
            $promptUse = "infografis konsep dan penalaran materi " . $topikClean . " no " . $index;

            $questions = [
                1 => [
                    'p' => "Dalam pembelajaran materi <strong>{$topikClean}</strong> pada mata pelajaran {$mapel}, manakah analisis pemahaman konsep yang paling akurat?",
                    'a' => "Memahami struktur dasar secara utuh dan mampu menerapkannya dalam pemecahan masalah kontekstual.",
                    'b' => "Menghafal rumus/istilah tanpa memahami makna dan hubungan antarunsur.",
                    'c' => "Mengabaikan petunjuk kerja dan prinsip dasar yang berlaku.",
                    'd' => "Mengasumsikan semua masalah dapat diselesaikan tanpa analisis terencana.",
                    'e' => "Menolak penggunaan metode penalaran kritis.",
                    'k' => "Pemahaman konsep yang kokoh menjadi kunci penalaran logis dan aplikasi masalah."
                ],
                2 => [
                    'p' => "Manakah strategi terbaik untuk mengevaluasi efektivitas penerapan materi <strong>{$topikClean}</strong> dalam situasi nyata?",
                    'a' => "Mengukur indikator capaian, menganalisis kendala lapangan, serta merumuskan tindak lanjut perbaikan.",
                    'b' => "Menilai hasil tanpa mempertimbangkan proses dan kriteria penilaian.",
                    'c' => "Mengabaikan data umpan balik hasil pengamatan.",
                    'd' => "Menutup ruang diskusi dan penyempurnaan metode.",
                    'e' => "Mengulangi pendekatan yang sama meskipun terbukti tidak efektif.",
                    'k' => "Evaluasi efektif bertumpu pada indikator terukur dan siklus perbaikan berkesinambungan."
                ],
                3 => [
                    'p' => "Bagaimana langkah pemecahan masalah (problem solving) yang paling sistematis untuk kasus materi <strong>{$topikClean}</strong>?",
                    'a' => "Mengidentifikasi akar masalah, mengumpulkan opsi solusi, memilih strategi paling rasional, dan mengevaluasi hasil.",
                    'b' => "Mengambil keputusan secara terburu-buru tanpa analisis data.",
                    'c' => "Menyerahkan penyelesaian masalah kepada pihak luar tanpa keterlibatan tim.",
                    'd' => "Fokus pada gejala luar tanpa menyelesaikan penyebab utama.",
                    'e' => "Mengabaikan batas waktu dan kriteria keberhasilan proyek.",
                    'k' => "Problem solving sistematis mencakup analisis akar masalah, eksplorasi opsi, eksekusi, dan refleksi."
                ]
            ];
        }

        $qCount = count($questions);
        $qIdx = (($index - 1) % $qCount) + 1;
        $qData = $questions[$qIdx] ?? $questions[1];

        $opsi = [
            'A' => $qData['a'],
            'B' => $qData['b'],
            'C' => $qData['c'],
            'D' => $qData['d']
        ];
        if ($jumlahOpsi == 5) {
            $opsi['E'] = $qData['e'];
        }

        return [
            'pertanyaan' => $qData['p'],
            'opsi' => $opsi,
            'pembahasan' => $qData['k'],
            'prompt' => $promptUse,
            'ref' => $defaultRef
        ];
    }

    private function generateEnglishAudio($text, $filename)
    {
        $dir = public_path('uploads/soal/audio');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filePath = $dir . '/' . $filename;
        
        $url = "https://translate.google.com/translate_tts?ie=UTF-8&q=" . urlencode(substr($text, 0, 250)) . "&tl=en&client=tw-ob";
        $opts = [
            "http" => [
                "method" => "GET",
                "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
            ]
        ];
        $context = stream_context_create($opts);
        $audioData = @file_get_contents($url, false, $context);
        
        if ($audioData && strlen($audioData) > 500) {
            file_put_contents($filePath, $audioData);
        } else {
            $this->createFallbackWavFile($filePath);
        }
        
        return 'uploads/soal/audio/' . $filename;
    }

    private function createFallbackWavFile($filePath)
    {
        $sampleRate = 8000;
        $duration = 2;
        $numSamples = $sampleRate * $duration;
        $data = '';
        for ($i = 0; $i < $numSamples; $i++) {
            $t = $i / $sampleRate;
            $val = sin(2 * M_PI * 440 * $t) * 127 + 128;
            $data .= chr((int)$val);
        }
        $header = "RIFF" . pack('V', 36 + strlen($data)) . "WAVEfmt " . pack('V', 16) . pack('v', 1) . pack('v', 1) . pack('V', $sampleRate) . pack('V', $sampleRate) . pack('v', 1) . pack('v', 8) . "data" . pack('V', strlen($data));
        file_put_contents($filePath, $header . $data);
    }

    private function generateAiIllustration($topik, $mapel, $gayaVisual, $filename)
    {
        $dir = public_path('uploads/soal');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $filePath = $dir . '/' . $filename;
        
        $topikClean = htmlspecialchars($topik);
        $mapelClean = htmlspecialchars($mapel);
        $gayaClean = htmlspecialchars($gayaVisual);
        
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="260" viewBox="0 0 600 260">
            <defs>
                <linearGradient id="aiBg" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#4338ca"/>
                    <stop offset="100%" stop-color="#3b82f6"/>
                </linearGradient>
                <filter id="dropShadow" x="-10%" y="-10%" width="120%" height="120%">
                    <feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#000000" flood-opacity="0.25"/>
                </filter>
            </defs>
            <rect width="600" height="260" rx="14" fill="url(#aiBg)"/>
            <rect x="15" y="15" width="570" height="230" rx="10" fill="#ffffff" fill-opacity="0.12" stroke="#ffffff" stroke-width="1.5" stroke-dasharray="6,4"/>
            <circle cx="80" cy="130" r="45" fill="#ffffff" fill-opacity="0.2"/>
            <text x="80" y="142" font-family="Arial, sans-serif" font-size="36" text-anchor="middle" fill="#ffffff">📊</text>
            <text x="145" y="75" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#ffffff">AI GENERATED DIAGRAM (' . strtoupper($gayaClean) . ')</text>
            <text x="145" y="105" font-family="Arial, sans-serif" font-size="15" fill="#f8f9fc">Mata Pelajaran: ' . $mapelClean . '</text>
            <text x="145" y="132" font-family="Arial, sans-serif" font-size="16" font-weight="bold" fill="#f6c23e">Topik: ' . $topikClean . '</text>
            <g transform="translate(145, 155)" filter="url(#dropShadow)">
                <rect x="0" y="0" width="410" height="55" rx="8" fill="#ffffff"/>
                <text x="205" y="32" font-family="Arial, sans-serif" font-size="14" font-weight="bold" text-anchor="middle" fill="#3b82f6">🎨 ' . $gayaClean . ' — Visual Learning Media</text>
            </g>
        </svg>';
        
        file_put_contents($filePath, $svg);
        return 'uploads/soal/' . $filename;
    }

    public function publish($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);
        $ujian->update(['status' => 'published']);
        return redirect()->back()->with('success', 'Ujian berhasil dipublikasikan! Siswa sekarang dapat mengerjakan.');
    }

    public function close($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::findOrFail($id);
        $ujian->update(['status' => 'closed']);
        return redirect()->back()->with('success', 'Ujian telah ditutup.');
    }

    /* ─── LIVE MONITORING DASHBOARD (GAMBAR 1) ─── */
    public function pantau($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['kelas', 'mapel', 'soal'])->findOrFail($id);
        $siswaList = Siswa::where('kelas_id', $ujian->kelas_id)->orderBy('nama_siswa')->get();
        $sesiList = SesiUjian::where('ujian_id', $ujian->id)->get()->keyBy('siswa_id');

        $totalSoal = $ujian->soal->count();

        // Rekap Statistik Top Cards
        $cntSedang = 0;
        $cntSelesai = 0;
        $cntPelanggaran = 0;
        $cntTerkunci = 0;

        foreach ($siswaList as $s) {
            $sesi = $sesiList->get($s->id);
            if ($sesi) {
                if ($sesi->status == 'sedang' && !$sesi->is_terkunci) {
                    $cntSedang++;
                }
                if ($sesi->status == 'selesai') {
                    $cntSelesai++;
                }
                if ($sesi->jumlah_pelanggaran > 0) {
                    $cntPelanggaran++;
                }
                if ($sesi->is_terkunci) {
                    $cntTerkunci++;
                }
            }
        }

        return view('guru.cbt.pantau', compact(
            'ujian',
            'siswaList',
            'sesiList',
            'totalSoal',
            'cntSedang',
            'cntSelesai',
            'cntPelanggaran',
            'cntTerkunci'
        ));
    }

    // Aksi Pemantauan: Unlock Device
    public function unlockSesi($sesi_id)
    {
        $sesi = SesiUjian::findOrFail($sesi_id);
        $sesi->update([
            'is_terkunci' => false,
        ]);
        return redirect()->back()->with('success', 'Perangkat/Sesi ujian siswa berhasil dibuka kembali.');
    }

    // Aksi Pemantauan: Tambah Waktu Ujian
    public function tambahWaktu(Request $request, $sesi_id)
    {
        $sesi = SesiUjian::findOrFail($sesi_id);
        $menit = $request->menit ?? 10;
        $waktuAwal = Carbon::parse($sesi->waktu_mulai);
        $sesi->update([
            'waktu_mulai' => $waktuAwal->addMinutes($menit),
        ]);
        return redirect()->back()->with('success', "Waktu ujian siswa berhasil ditambah {$menit} menit.");
    }

    // Aksi Pemantauan: Reset Sesi
    public function resetSesi($sesi_id)
    {
        $sesi = SesiUjian::findOrFail($sesi_id);
        JawabanSiswa::where('sesi_ujian_id', $sesi->id)->delete();
        $sesi->delete();
        return redirect()->back()->with('success', 'Sesi ujian siswa berhasil direset.');
    }

    // Aksi Pemantauan: Force Finish
    public function forceFinish($sesi_id)
    {
        $sesi = SesiUjian::findOrFail($sesi_id);
        $sesi->update([
            'status' => 'selesai',
            'waktu_selesai' => Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'Sesi ujian siswa berhasil dihentikan secara paksa.');
    }

    /* ─── DASHBOARD ANALISA JAWABAN SISWA (GAMBAR 2) ─── */
    public function analisa($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['kelas', 'mapel', 'soal.pilihan'])->findOrFail($id);
        $soalList = $ujian->soal;

        $siswaList = Siswa::where('kelas_id', $ujian->kelas_id)->orderBy('nama_siswa')->get();
        $sesiList = SesiUjian::where('ujian_id', $ujian->id)->get()->keyBy('siswa_id');

        // Peta Jawaban per Siswa per Soal
        $matrix = [];
        $cntLulus = 0;
        $cntSelesai = 0;
        $totalNilaiClass = 0;

        $soalCorrectCount = []; // Hitung berapa banyak siswa yang benar di soal tertentu
        foreach ($soalList as $s) {
            $soalCorrectCount[$s->id] = 0;
        }

        foreach ($siswaList as $s) {
            $sesi = $sesiList->get($s->id);
            if ($sesi) {
                if ($sesi->status == 'selesai') {
                    $cntSelesai++;
                    if ($sesi->total_nilai >= 70) {
                        $cntLulus++;
                    }
                    $totalNilaiClass += ($sesi->total_nilai ?? 0);
                }

                $jawabanSiswaMap = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->get()->keyBy('soal_id');

                foreach ($soalList as $soal) {
                    $j = $jawabanSiswaMap->get($soal->id);
                    if ($j) {
                        if ($soal->tipe == 'pilihan_ganda' || $soal->tipe == 'pg_kompleks') {
                            $isCorrect = false;
                            if ($soal->tipe == 'pilihan_ganda') {
                                $isCorrect = ($j->pilihan && $j->pilihan->is_correct);
                                $kode = $j->pilihan ? $j->pilihan->kode : '-';
                            } else {
                                $isCorrect = ($j->nilai > 0);
                                $kode = $j->jawaban_teks ?? 'Centang';
                            }

                            if ($isCorrect) {
                                $soalCorrectCount[$soal->id]++;
                            }

                            $matrix[$s->id][$soal->id] = [
                                'kode' => $kode,
                                'is_correct' => $isCorrect,
                                'answered' => true,
                            ];
                        } else {
                            $matrix[$s->id][$soal->id] = [
                                'kode' => 'Teks',
                                'is_correct' => ($j->nilai > 0),
                                'answered' => true,
                            ];
                        }
                    } else {
                        $matrix[$s->id][$soal->id] = [
                            'kode' => '-',
                            'is_correct' => false,
                            'answered' => false,
                        ];
                    }
                }
            }
        }

        $avgNilai = $cntSelesai > 0 ? round($totalNilaiClass / $cntSelesai, 1) : 0;

        return view('guru.cbt.analisa', compact(
            'ujian',
            'soalList',
            'siswaList',
            'sesiList',
            'matrix',
            'cntSelesai',
            'cntLulus',
            'avgNilai',
            'soalCorrectCount'
        ));
    }

    public function hasil($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['kelas', 'mapel'])->findOrFail($id);
        $siswa = Siswa::where('kelas_id', $ujian->kelas_id)->orderBy('nama_siswa')->get();
        $sesiList = SesiUjian::where('ujian_id', $ujian->id)->get()->keyBy('siswa_id');

        return view('guru.cbt.hasil', compact('ujian', 'siswa', 'sesiList'));
    }

    public function nilaiDetail($ujian_id, $siswa_id)
    {
        $ujian_id = Crypt::decrypt($ujian_id);
        $siswa_id = Crypt::decrypt($siswa_id);
        $ujian = Ujian::findOrFail($ujian_id);
        $siswa = Siswa::findOrFail($siswa_id);
        $sesi = SesiUjian::where('ujian_id', $ujian_id)->where('siswa_id', $siswa_id)->first();
        $soalList = Soal::with('pilihan')->where('ujian_id', $ujian_id)->orderBy('nomor_urut')->get();

        $jawabanMap = [];
        if ($sesi) {
            $jawabanMap = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->get()->keyBy('soal_id');
        }

        return view('guru.cbt.grade', compact('ujian', 'siswa', 'sesi', 'soalList', 'jawabanMap'));
    }

    public function gradeEssay(Request $request)
    {
        $request->validate([
            'sesi_id' => 'required',
            'nilai_soal' => 'required|array',
        ]);

        $sesi = SesiUjian::findOrFail($request->sesi_id);
        $totalPoin = 0;
        $maxPoin = 0;

        $soalList = Soal::where('ujian_id', $sesi->ujian_id)->get();

        foreach ($soalList as $soal) {
            $maxPoin += $soal->bobot;
            $jawaban = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->where('soal_id', $soal->id)->first();

            if (in_array($soal->tipe, ['pilihan_ganda', 'pg_kompleks'])) {
                if ($jawaban && $jawaban->nilai !== null) {
                    $totalPoin += $jawaban->nilai;
                }
            } else {
                $nilaiBaru = $request->nilai_soal[$soal->id] ?? 0;
                if ($jawaban) {
                    $jawaban->update(['nilai' => $nilaiBaru]);
                } else {
                    JawabanSiswa::create([
                        'sesi_ujian_id' => $sesi->id,
                        'soal_id' => $soal->id,
                        'nilai' => $nilaiBaru,
                    ]);
                }
                $totalPoin += $nilaiBaru;
            }
        }

        $finalScore = ($maxPoin > 0) ? round(($totalPoin / $maxPoin) * 100, 2) : 0;
        $sesi->update([
            'total_nilai' => $finalScore,
            'status' => 'selesai',
        ]);

        return redirect()->route('cbt.hasil', Crypt::encrypt($sesi->ujian_id))->with('success', 'Nilai ujian siswa berhasil diperbarui!');
    }

    public function exportWord($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['mapel', 'kelas', 'soal.pilihan', 'guru'])->findOrFail($id);

        $filename = 'Naskah_Soal_' . str_replace(' ', '_', $ujian->judul) . '.doc';

        $headers = [
            'Content-Type' => 'application/msword',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $html = view('guru.cbt.export-word', compact('ujian'))->render();
        return response($html, 200, $headers);
    }

    public function exportPdf($id)
    {
        $id = Crypt::decrypt($id);
        $ujian = Ujian::with(['mapel', 'kelas', 'soal.pilihan'])->findOrFail($id);

        $pdf = PDF::loadView('guru.cbt.export-pdf', compact('ujian'));
        return $pdf->stream('Naskah_Soal_' . $ujian->judul . '.pdf');
    }
}
