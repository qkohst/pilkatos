<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Periksa apakah user sudah login
        if (!Auth::check()) {
            return redirect('/');
        }

        $user = Auth::user();
        
        // Periksa apakah role user termasuk dalam roles yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika tidak memiliki akses, redirect ke halaman yang sesuai
        if ($user->role == 2) { // Jika role siswa
            return redirect('/voting');
        } elseif ($user->role == 3) { // Jika role guru
            return redirect('/voting');
        } else { // Untuk role lainnya atau admin yang tidak memiliki akses
            return redirect('/dashboard');
        }
    }
}