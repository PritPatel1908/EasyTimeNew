<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use Illuminate\Contracts\Session\Session;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutScreen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (strtolower(auth()->user()->emp_code) == "system") {
            return $next($request);
        }
        if ($request->session()->get('lastActivityTime') < time() - 300) {
            Filament::auth()->logout();
            session()->put('last_active_url', $request->url());
            return redirect()->route('login');
        } else {
            $request->session()->put('lastActivityTime', time());
        }
        return $next($request);
    }
}
