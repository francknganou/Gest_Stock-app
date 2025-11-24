<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // ✅ L’ADMIN passe toujours
        if ($user && strtolower((string)$user->role) === 'admin') {
            return $next($request);
        }

        $userRole = strtolower((string) $user->role);
        $roles    = array_map(fn($r) => strtolower(trim($r)), $roles);


        // Exemple : role:admin ou role:employe
        if (! in_array($userRole, $roles, true)) {
            abort(403, 'Accès refusé pour cette tâche ! : '.$user->role); // ou redirect avec message si tu préfères
        }

        return $next($request);
    }
}
