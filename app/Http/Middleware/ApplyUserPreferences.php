<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplyUserPreferences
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
        $user = Auth::user();

        // 1) Langue
        $locale = $user ? $user->locale : session('locale', config('app.locale'));
        app()->setLocale($locale);
        session(['locale' => $locale]); // pour les invités si besoin

        // 2) Thème
        $theme = $user ? $user->theme : session('theme', 'light');
        view()->share('appTheme', $theme); // disponible dans toutes les vues

        return $next($request);
    }
}
