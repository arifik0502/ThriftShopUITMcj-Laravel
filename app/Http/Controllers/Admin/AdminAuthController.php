<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Original: admin-login.php. This is the single most serious bug found
 * in the source app — it authenticated admins with a bare
 * `$password === $user['password']` string comparison instead of
 * password_verify(), while every seeded admin row actually stores a
 * bcrypt hash. That means the original admin login could never
 * succeed with a real password, and would only ever "work" for an
 * account whose password column literally contained a plaintext string.
 * Fixed here with Hash::check(), and the default-credentials banner that
 * was rendered directly on the public login page has been removed.
 */
class AdminAuthController extends Controller
{
    public function create(): View
    {
        return view('admin.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! str_contains($credentials['email'], config('thriftshop.admin_email_domain'))) {
            Log::warning('Failed admin login - invalid domain', ['email' => $credentials['email']]);

            return back()->withErrors(['email' => 'Access denied. Admin email required ('.config('thriftshop.admin_email_domain').').']);
        }

        $throttleKey = 'admin-login:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['email' => 'Too many login attempts. Please try again in a few minutes.']);
        }

        $user = User::where('email', $credentials['email'])->where('is_admin', true)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 300);
            Log::warning('Failed admin login', ['email' => $credentials['email']]);

            return back()->withErrors(['email' => 'Invalid email or password, or account is not an admin.']);
        }

        RateLimiter::clear($throttleKey);

        $user->forceFill(['last_login' => now()])->save();

        Auth::login($user);
        $request->session()->regenerate();

        AdminActivityLog::create([
            'admin_id' => $user->id,
            'action_type' => 'Login',
            'action_description' => 'Admin logged in successfully',
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
