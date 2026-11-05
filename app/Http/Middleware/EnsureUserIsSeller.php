<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSeller
{
    /**
     * Handle an incoming request.
     * Hanya izinkan akun yang memiliki toko atau terafiliasi dengan toko tertentu.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Cek autentikasi
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk untuk mengakses halaman penjual.');
        }

        // Cek apakah user memiliki toko atau terafiliasi dengan toko tertentu
        if (!$user->isSeller()) {
            return redirect()->route('merchant.register')
                ->with('info', 'Halaman ini khusus untuk akun yang memiliki toko atau terafiliasi dengan toko tertentu. Silakan daftarkan UMKM/toko Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
