<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Original: the "register" branch inside login.php. The separate
 * signup.php (with its own first_name/last_name fields that don't even
 * exist in the users table, and a weaker 6-character password rule) was
 * a dead-end duplicate and has been dropped in favour of this single flow.
 */
class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create([
            'username' => $request->string('username'),
            'email' => $request->string('email'),
            'password' => Hash::make($request->string('password')),
            'email_verified' => false,
            'verification_code' => $code,
            'verification_expires' => now()->addMinutes(config('thriftshop.verification_code_ttl_minutes')),
        ]);

        Mail::to($user->email)->send(new VerificationCodeMail($user, $code));

        $request->session()->put('temp_user_id', $user->id);
        $request->session()->put('temp_email', $user->email);

        Log::info('New user registered', ['username' => $user->username]);

        return redirect()->route('verification.notice');
    }
}
