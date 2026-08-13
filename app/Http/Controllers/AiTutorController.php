<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiTutorController extends Controller
{
    public function index(Request $request)
    {
        $siswa = $request->user()->siswa($request->user()->no_induk);
        if (!$siswa) {
            return redirect()->back()->with('warning', 'Akses ditolak. Hanya untuk siswa.');
        }

        return view('siswa.elearning.ai-tutor', compact('siswa'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $userMessage = $request->message;
        $geminiKey = trim(env('GEMINI_API_KEY'));
        $openaiKey = trim(env('OPENAI_API_KEY'));

        // Jika kedua API Key tidak ada, berikan respons simulasi
        if (empty($geminiKey) && empty($openaiKey)) {
            $simulatedResponse = "Halo! Saya adalah AI Tutor virtualmu. Saat ini fitur kecerdasan buatan sedang dalam mode simulasi karena API Key belum dikonfigurasi oleh sekolah. Namun, jangan patah semangat! Teruslah rajin belajar, baca materimu dengan teliti, dan jangan ragu untuk berdiskusi dengan gurumu. Kamu pasti bisa!";
            
            if (stripos($userMessage, 'fotosintesis') !== false) {
                $simulatedResponse = "Fotosintesis adalah proses di mana tumbuhan hijau mengubah energi cahaya matahari menjadi energi kimia dalam bentuk glukosa. Proses ini membutuhkan air (H2O) dan karbon dioksida (CO2), serta menghasilkan oksigen (O2) sebagai produk sampingan. Sangat menarik, bukan?";
            } elseif (stripos($userMessage, 'matematika') !== false) {
                $simulatedResponse = "Matematika adalah bahasa alam semesta! Jangan takut dengan angka. Jika kamu rajin berlatih mengerjakan soal, pola-polanya akan terlihat sangat jelas. Tetap semangat berlatih!";
            }
            
            return response()->json([
                'success' => true,
                'reply' => $simulatedResponse
            ]);
        }

        $systemPrompt = "Kamu adalah AI Tutor pintar yang ramah, interaktif, dan sangat memotivasi siswa. Tugasmu adalah membantu siswa memahami pelajaran sekolah dasar hingga menengah atas di Indonesia. Jawablah dengan bahasa Indonesia yang santai, edukatif, dan jangan berikan jawaban akhir untuk soal hitungan secara langsung, melainkan arahkan mereka berpikir.";
        $reply = '';

        // 1. Coba Gemini API
        if (!empty($geminiKey)) {
            try {
                $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';
                $data = [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $systemPrompt . "\n\nPertanyaan Siswa: " . $userMessage]
                            ]
                        ]
                    ]
                ];

                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'X-goog-api-key: ' . $geminiKey
                ]);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 60);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode >= 200 && $httpCode < 300 && $response) {
                    $responseData = json_decode($response, true);
                    $reply = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';
                }
            } catch (\Exception $e) {
                // Ignore exception and try fallback
            }
        }

        // 2. Jika Gemini gagal/kosong, coba OpenAI API
        if (empty($reply) && !empty($openaiKey)) {
            try {
                $openAiUrl = 'https://api.openai.com/v1/chat/completions';
                $openAiData = [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt
                        ],
                        [
                            'role' => 'user',
                            'content' => $userMessage
                        ]
                    ],
                    'temperature' => 0.7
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
                    $reply = $responseData['choices'][0]['message']['content'] ?? '';
                }
            } catch (\Exception $e) {
                // Ignore exception
            }
        }

        if (!empty($reply)) {
            return response()->json([
                'success' => true,
                'reply' => $reply
            ]);
        }

        return response()->json([
            'success' => false,
            'reply' => 'Maaf, terjadi gangguan pada server AI. Silakan coba beberapa saat lagi.'
        ]);
    }
}
