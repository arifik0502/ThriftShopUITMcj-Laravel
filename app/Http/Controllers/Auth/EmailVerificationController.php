<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Original: verify-email.php. Uses the same "temp_user_id / temp_email"
 * session handshake as the original so a not-yet-verified account never
 * gets a real authenticated session until the code checks out.
 */
class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        return view('auth.verify-email', ['pendingUser' => $user]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->verification_code !== $request->input('code')) {
            return back()->withErrors(['code' => 'Invalid verification code']);
        }

        if (! $user->verification_expires || $user->verification_expires->isPast()) {
            return back()->withErrors(['code' => 'Verification code has expired. Please request a new one.']);
        }

        $user->forceFill([
            'email_verified' => true,
            'verification_code' => null,
            'verification_expires' => null,
        ])->save();

        Mail::to($user->email)->send(new WelcomeMail($user));

        $request->session()->forget(['temp_user_id', 'temp_email']);
        Auth::login($user);
        $request->session()->regenerate();

        Log::info('Email verified', ['username' => $user->username]);

        return redirect()->route('home')->with('status', 'Email verified successfully! Welcome aboard.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        $lastResend = $request->session()->get('last_resend');
        $cooldown = config('thriftshop.verification_resend_cooldown_seconds');

        if ($lastResend && now()->diffInSeconds($lastResend) < $cooldown) {
            return back()->withErrors(['code' => "Please wait {$cooldown} seconds before requesting another code."]);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'verification_code' => $code,
            'verification_expires' => now()->addMinutes(config('thriftshop.verification_code_ttl_minutes')),
        ])->save();

        Mail::to($user->email)->send(new VerificationCodeMail($user, $code));

        $request->session()->put('last_resend', now());

        return back()->with('status', 'New verification code sent to your email!');
    }

    protected function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('temp_user_id');

        return $id ? User::find($id) : null;
    }
}
