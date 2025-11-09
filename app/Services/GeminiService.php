<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;

class GeminiService
{
    protected string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model  = config('services.gemini.model', 'gemini-2.5-flash');
    }

    /**
     * Gọi Gemini để sinh text từ 1 prompt đơn giản.
     */
    public function generateText(string $prompt): ?string
    {
        if (empty($this->apiKey)) {
            return null;
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            $this->model
        );

        $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $this->apiKey,
            ])
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);

        if (! $response->successful()) {
            \Log::error('Gemini error', $response->json());
            return null;
        }

        $data = $response->json();

        // Kết quả text nằm ở: candidates[0].content.parts[0].text
        return Arr::get($data, 'candidates.0.content.parts.0.text');
    }
}
