<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles   <--- Pastikan ini ada di komentar dokumentasi jika diperlukan
     */
    // PERBAIKAN: Tambahkan ...$roles di ujung parameter fungsi handle
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // 2. Ambil data role user dari database
        $userRole = Auth::user()->role;

        // 3. Jika role user sesuai dengan yang diizinkan rute, loloskan!
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // 4. Jika tidak sesuai, blokir!
        abort(403, 'Gagal: Akun anda tidak memiliki hak akses ke halaman ini.');
    }
}