<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckJwt
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $jwt = session()->get('jwt');
        $expiry = session()->get('jwt_expiry');
        if (!$jwt) {
            return redirect('/login')->with('error', 'Unauthorized');
        }

        if (!$jwt || !$expiry || now()->greaterThan($expiry)) {
            session()->forget(['jwt', 'jwt_expiry']); // clear session
            return redirect()->route('login')
                ->withErrors(['jwt' => 'Session expired. Please login again.']);
        }
        return $next($request);
    }
}
