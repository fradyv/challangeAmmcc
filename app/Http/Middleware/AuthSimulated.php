<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSimulated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
    {
        $viaQuery = $request->query('user') === 'logged_in';
        $viaSession = (bool) $request->session()->get('simulasi_login');

        if ($viaQuery || $viaSession) {
            if ($viaQuery) {
                $request->session()->put('simulasi_login', true);
            }

            return $next($request);
        }

        return redirect()
            ->route('login')
            ->with('error', 'Silakan login terlebih dahulu atau gunakan akses simulasi yang valid.');
    }
}
