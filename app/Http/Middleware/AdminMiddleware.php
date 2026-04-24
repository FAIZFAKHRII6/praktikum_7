<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silahkan login terlebih dahulu');
        }

        // 2. Cek apakah groupnya admin
        if (Auth::user()->user_group === 'admin') {
            return $next($request);
        }

        // 3. Jika bukan admin, tendang ke login atau berikan error
        return abort(403, 'Akses Terbatas: Hanya untuk Admin');
    }
}
