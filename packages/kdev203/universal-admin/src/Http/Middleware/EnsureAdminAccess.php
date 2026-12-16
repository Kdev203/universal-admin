<?php

namespace Kdev203\UniversalAdmin\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard(config('universal-admin.guard'))->user();

        abort_unless(
            $user && $user->can('admin.access'),
            403,
            'You do not have access to the admin panel.'
        );

        return $next($request);
    }
}