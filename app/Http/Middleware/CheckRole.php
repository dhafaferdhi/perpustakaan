<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!$request->user()) {
            return redirect('/login');
        }

        if ($request->user()->role !== $role) {
            if ($request->user()->role === 'mahasiswa' && $role === 'admin') {
                return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman admin.');
            } elseif ($request->user()->role === 'admin' && $role === 'mahasiswa') {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman mahasiswa.');
            }
            
            return redirect('/login');
        }
        
        return $next($request);
    }
}
