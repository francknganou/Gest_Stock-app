<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MustChangePassword
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->must_change_password) {
        // Expiré ?
            if ($user->password_expires_at && now()->greaterThan($user->password_expires_at)) {
                auth()->logout();
                return redirect()->route('login')
                ->withErrors(
                    'Votre mot de passe temporaire a expiré. Demandez-en un nouveau à votre administrateur.'
                );
            }
            // Doit changer → rediriger
            if (!$request->routeIs('password.force.form') && !$request->routeIs('password.force.update')) {
                return redirect()->route('password.force.form');
            }
        }
        return $next($request);
    }
}
