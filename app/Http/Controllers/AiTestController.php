<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiTestController extends Controller
{
    /**
     * GET /ai
     * Hiển thị form test AI.
     */
    public function index()
    {
        // chỉ hiển thị view, không trả JSON
        return view('ai.index');
    }

    /**
     * POST /ai
     * Gửi prompt lên API và hiển thị kết quả trên view.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:5000',
        ]);

        $prompt = $request->input('prompt');

        try {
            $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => config('services.gemini.key'),
            ])->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent',
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                ]
            );

            if ($response->failed()) {
                return back()->withErrors([
                    'error' => 'Lỗi kết nối API: ' . $response->body(),
                ])->withInput();
            }

            $data   = $response->json();
            $answer = $data['candidates'][0]['content']['parts'][0]['text']
                ?? 'Không có phản hồi từ AI.';

            // ❌ ĐỪNG dùng: return response()->json([...]);
            // ✅ Trả về view kèm dữ liệu
            return view('ai.index', [
                'prompt' => $prompt,
                'answer' => $answer,
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'error' => 'Lỗi: ' . $e->getMessage(),
            ])->withInput();
        }
    }
}
