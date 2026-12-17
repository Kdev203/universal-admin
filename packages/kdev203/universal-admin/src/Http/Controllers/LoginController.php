<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Kdev203\UniversalAdmin\Http\Requests\LoginRequest;
use Kdev203\UniversalAdmin\Support\ActivityLogger;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function create(): View|RedirectResponse
    {
        if ($this->guard()->check()) {
            return redirect()->route('universal-admin.dashboard');
        }

        return view('universal-admin::auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $email = $request->input('email');
        $key = Str::lower($email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);

            ActivityLogger::log('login_failed', "Sign-in blocked for {$email} (too many attempts)", null, [
                'email' => $email,
            ]);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        // Inactive users login nahi kar sakte
        $credentials = $request->only('email', 'password') + ['is_active' => true];

        if (! $this->guard()->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key);

            ActivityLogger::log('login_failed', "Failed sign-in attempt for {$email}", null, [
                'email' => $email,
            ]);

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records, or the account is inactive.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $user = $this->guard()->user();
        ActivityLogger::log('login', "{$user->name} signed in", $user, [], $user);

        return redirect()->intended(route('universal-admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $this->guard()->user();

        if ($user) {
            ActivityLogger::log('logout', "{$user->name} signed out", $user, [], $user);
        }

        $this->guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('universal-admin.login');
    }

    private function guard()
    {
        return Auth::guard(config('universal-admin.guard'));
    }
}