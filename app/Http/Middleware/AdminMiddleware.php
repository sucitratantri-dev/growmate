<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !auth()->check() ||
                auth()->user()->role !== 'admin'        
            ) 
        {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login sebagai admin.');
        }

        $last=$request->session()->get('admin_last_activity');
        if(!$last || now()->timestamp-(int)$last>=1800){
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();$request->session()->regenerateToken();
            return redirect()->route('admin.login')->withErrors(['email'=>'Sesi Admin berakhir. Silakan login kembali.']);
        }
        $request->session()->put('admin_last_activity',now()->timestamp);
        return $next($request);
    }
}
