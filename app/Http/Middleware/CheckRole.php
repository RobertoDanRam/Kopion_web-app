<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $user->loadMissing('role');

        if (! $user->is_active || $user->isCustomer()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Access denied. Your account is inactive or does not have staff privileges.',
            ]);
        }

        if (! empty($roles) && ! in_array($user->role?->name, $roles, true)) {
            abort(403, 'Unauthorized: Your role (' . ($user->role?->name ?? 'None') . ') cannot access this section.');
        }

        return $next($request);
    }
}