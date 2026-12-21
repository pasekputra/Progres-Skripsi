<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class JalankanPengingatSewa
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cache::add hanya berhasil kalau kuncinya belum ada,
        // jadi command berjalan paling sering sekali tiap 10 menit.
        if (! $request->isMethod('GET') || ! Cache::add('pengingat-sewa-berjalan', true, now()->addMinutes())) {
            return $next($request);
        }

        try {
            Artisan::call('sewa:ingatkan');
        } catch (\Throwable $e) {
            Log::error('Pengingat sewa gagal: ' . $e->getMessage());
        }

        return $next($request);
    }
}