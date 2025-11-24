<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePrimaryBoutiqueCreated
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
        $u = $request->user();
        if ($u && $u->isAdmin()) {
            $hasAnyBoutique = Boutique::exists(); // ou ->where('owner_id',$u->id)->exists();
            if (!$hasAnyBoutique && !$request->routeIs('boutiques.create','boutiques.store')) {
                return redirect()->route('boutiques.create')
                    ->with('info','Veuillez créer votre boutique principale pour continuer.');
            }
        }
        return $next($request);
    }
}
