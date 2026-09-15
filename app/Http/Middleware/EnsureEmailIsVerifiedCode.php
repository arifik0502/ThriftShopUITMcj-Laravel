<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Original: login.php redirected to verify-email.php whenever
 * $user['email_verified'] == 0 (unless the email was an admin address).
 * Reproduced as middleware so any route can require a verified email
 * without repeating the check. Not Laravel's built-in MustVerifyEmail
 * flow (which is link-based) because the original app is 6-digit-code
 * based end to end — kept that UX rather than swapping in a different one.
 */
class EnsureEmailIsVerifiedCode
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->email_verified && ! $user->hasAdminEmailDomain()) {
            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
