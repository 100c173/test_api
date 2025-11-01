<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmbeddingService
{
    public function embedText(string $text): ?array
    {
        $apiKey = env('COHERE_API_KEY', 'your_api_key_here');

        if (!$apiKey) {
            Log::error('Cohere API key not found');
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            //    'Cohere-Version' => '2022-12-06',
            ])->post('https://api.cohere.com/v1/embed', [
                'model' => 'embed-multilingual-v3.0', // أو embed-english-v3.0
                'texts' => [$text],
            ]);

            if ($response->ok()) {
                $data = $response->json();
                return $data['embeddings'][0] ?? null;
            }

            dump([
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->body(),
            ]);

            Log::error('Cohere API request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Cohere API exception: ' . $e->getMessage());
        }

        return null;
    }
}
