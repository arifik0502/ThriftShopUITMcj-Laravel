<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Replaces the original isAdmin() / requireAdmin() pair from
 * admin-functions.php. Original behaviour re-queried the users table on
 * every single admin page load just to read the is_admin flag; here it's
 * read straight off the already-authenticated user model (loaded once by
 * the session guard), so no extra query per request.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_admin) {
            abort(403, 'Admin access required.');
        }

        return $next($request);
    }
}
