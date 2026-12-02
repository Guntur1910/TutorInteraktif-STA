<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDosen
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'dosen') {
            return redirect()->route('dosen.login');
        }

        $response = $next($request);
        // Agar halaman tidak bisa dibuka lagi lewat tombol Back setelah logout.
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}