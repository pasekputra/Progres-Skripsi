<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class XenditService
{
    public function buatInvoice(array $data): array
    {
        $response = Http::withBasicAuth(config('services.xendit.secret_key'), '')
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', $data);

        if ($response->failed()) {
            Log::error('Xendit gagal membuat invoice', ['body' => $response->body()]);
            throw new RuntimeException('Gagal membuat invoice pembayaran.');
        }

        return $response->json();
    }
}