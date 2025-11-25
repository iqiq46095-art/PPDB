<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $userRole = session('user_role');
        
        if (!$userRole) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        if (!in_array($userRole, $roles)) {
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses untuk melakukan aksi ini');
        }

        return $next($request);
    }
}