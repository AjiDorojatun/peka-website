<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Akun Anda tidak memiliki akses admin atau sedang dinonaktifkan.',
            ]);
        }

        return $next($request);
    }
}
