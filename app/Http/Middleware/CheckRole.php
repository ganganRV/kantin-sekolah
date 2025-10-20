<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Session::has('user_role')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = Session::get('user_role');

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }
}