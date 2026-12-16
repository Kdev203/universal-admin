<?php

namespace Kdev203\UniversalAdmin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard(config('universal-admin.guard'));

        if (! $guard->check()) {
            abort_if($request->expectsJson(), 401, 'Unauthenticated.');

            return redirect()->guest(route('universal-admin.login'));
        }

        // Admin ne account deactivate kar diya ho to turant logout
        if (! (bool) ($guard->user()->is_active ?? true)) {
            $guard->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('universal-admin.login')
                ->withErrors(['email' => 'Your account has been deactivated.']);
        }

        return $next($request);
    }
}