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
        if (! Auth::guard(config('universal-admin.guard'))->check()) {
            abort_if($request->expectsJson(), 401, 'Unauthenticated.');

            return redirect()->guest(route('universal-admin.login'));
        }

        return $next($request);
    }
}