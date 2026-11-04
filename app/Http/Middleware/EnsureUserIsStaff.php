<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'guru'])) {
            return $next($request);
        }

        return redirect()->route('simulasi')->with('error', 'Akses dashboard hanya untuk Admin dan Guru.');
    }
}