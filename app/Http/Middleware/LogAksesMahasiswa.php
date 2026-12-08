<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogAksesMahasiswa
{
    public function handle(Request $request, Closure $next)
    {
        Log::info(
            'Akses halaman Mahasiswa: ' .
            $request->method() . ' ' .
            $request->fullUrl() .
            ' pada ' .
            now()->toDateTimeString()
        );

        return $next($request);
    }
}
