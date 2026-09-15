<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Original: login.php's "login" branch. Several original behaviours are
 * intentionally changed here, called out inline:
 *  - Rate limiting used $_SESSION, which resets the moment a client
 *    clears cookies. Swapped for Laravel's RateLimiter keyed by IP, which
 *    persists server-side (cache-backed) regardless of the client.
 *  - The manual `remember_token` cookie (set by hand with setcookie())
 *    duplicated what Laravel's own remember-me cookie already does more
 *    safely; Auth::login($user, $remember) now handles it.
 */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'login:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors([
                'username' => 'Too many login attempts. Please try again in a few minutes.',
            ]);
        }

        $user = \App\Models\User::where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if (! $user) {
            RateLimiter::hit($throttleKey, 300);

            return back()->withErrors(['username' => 'Invalid username or password']);
        }

        if ($user->isCurrentlyLockedOut()) {
            return back()->withErrors(['username' => 'Account temporarily locked. Please try again later.']);
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 300);

            $attempts = $user->login_attempts + 1;
            $lockedUntil = null;

            if ($attempts >= config('thriftshop.max_login_attempts')) {
                $lockedUntil = now()->addMinutes(config('thriftshop.lockout_minutes'));
            }

            $user->forceFill([
                'login_attempts' => $attempts,
                'locked_until' => $lockedUntil,
            ])->save();

            return back()->withErrors([
                'username' => $lockedUntil
                    ? 'Too many failed attempts. Account locked for '.config('thriftshop.lockout_minutes').' minutes.'
                    : 'Invalid username or password',
            ]);
        }

        RateLimiter::clear($throttleKey);

        if (! $user->email_verified && ! $user->hasAdminEmailDomain()) {
            $request->session()->put('temp_user_id', $user->id);
            $request->session()->put('temp_email', $user->email);

            return redirect()->route('verification.notice');
        }

        $user->forceFill([
            'login_attempts' => 0,
            'locked_until' => null,
            'last_login' => now(),
        ])->save();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        Log::info('Successful login', ['username' => $user->username]);

        return redirect()->intended(route('home'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($user = Auth::user()) {
            Log::info('User logged out', ['user_id' => $user->id]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
