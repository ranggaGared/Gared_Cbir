<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CbirService
{
    public function extractFeatures(string $filePath, string $fileName): array
    {
        $url = rtrim((string) config('services.cbir.url'), '/') . '/extract';

        $response = Http::timeout(30)
            ->attach('image', file_get_contents($filePath), $fileName)
            ->post($url);

        if ($response->failed()) {
            $msg = $response->json('message') ?? $response->body();
            throw new Exception('Server Python menolak gambar: ' . $msg);
        }

        $features = $response->json('features');

        if (!is_array($features) || count($features) !== 512) {
            throw new Exception('Jumlah fitur dari Python tidak sama dengan 512.');
        }

        return $features;
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($a as $i => $nilaiA) {
            $nilaiB = $b[$i] ?? 0.0;
            $aVal = (float) $nilaiA;
            $bVal = (float) $nilaiB;

            $dotProduct += $aVal * $bVal;
            $normA += $aVal * $aVal;
            $normB += $bVal * $bVal;
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}