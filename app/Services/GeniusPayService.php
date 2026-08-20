<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeniusPayService
{
    protected string $apiKey;
    protected string $apiSecret;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey    = config('services.geniuspay.api_key');
        $this->apiSecret = config('services.geniuspay.api_secret');
        $this->baseUrl = 'https://geniuspay.ci/api/v1/merchant';
    }

    public function initiatePayment(
        int $amount,
        array $metadata = [],
        string $description = 'Visibilité Premium FootballConnect - 1 semaine'
    ): ?array {
        $response = Http::withHeaders([
                'X-API-Key'    => $this->apiKey,
                'X-API-Secret' => $this->apiSecret,
                'Content-Type' => 'application/json',
            ])
            ->timeout(20)
            ->connectTimeout(10)
            ->post($this->baseUrl . '/payments', [
                'amount'      => $amount,
                'currency'    => 'XOF',
                'description' => $description,
                'success_url' => route('premium.callback'),
                'error_url'   => route('premium.index'),
                'metadata'    => $metadata,
            ]);

        if ($response->successful()) {
            $data = $response->json('data');
            return [
                'reference'    => $data['reference'] ?? null,
                'checkout_url' => $data['checkout_url'] ?? $data['payment_url'] ?? null,
            ];
        }

        Log::error('GeniusPay Initiation Error: ' . $response->status() . ' - ' . $response->body());
        return null;
    }

    public function verifyPayment(string $reference, ?int $expectedAmount = null): bool
    {
        $response = Http::withHeaders([
                'X-API-Key'    => $this->apiKey,
                'X-API-Secret' => $this->apiSecret,
            ])
            ->timeout(20)
            ->connectTimeout(10)
            ->get($this->baseUrl . '/payments/' . $reference);

        if (!$response->successful()) {
            Log::error('GeniusPay Verification Error: ' . $response->status() . ' - ' . $response->body());
            return false;
        }

        $data = $response->json('data');

        if (($data['status'] ?? null) !== 'completed') {
            return false;
        }

        if ($expectedAmount !== null && (int) ($data['amount'] ?? 0) !== $expectedAmount) {
            Log::warning("GeniusPay: montant incohérent pour {$reference}");
            return false;
        }

        return true;
    }

    public function getPayment(string $reference): ?array
    {
        $response = Http::withHeaders([
                'X-API-Key'    => $this->apiKey,
                'X-API-Secret' => $this->apiSecret,
            ])
            ->timeout(20)
            ->connectTimeout(10)
            ->get($this->baseUrl . '/payments/' . $reference);

        return $response->successful() ? $response->json('data') : null;
    }
}