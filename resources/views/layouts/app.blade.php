<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

        <title>@yield('title', 'IMES Stocks')</title>

        {{-- Tailwind en CDN (immédiat). Si tu utilises Vite, garde aussi @vite plus bas. --}}
        <script src="https://cdn.tailwindcss.com"></script>

        {{-- Si ton projet a Vite/laravel-mix, décommente ceci pour tes assets compilés --}}
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

        <style>
            /* Petits styles utilitaires non-Tailwind (compatibles CDN) */
            .navlink { display:flex; align-items:center; gap:.6rem; padding:.55rem .75rem; border-radius:.6rem; color:#334155; }
            .navlink:hover { background:#eef2ff; }
            .navlink.active { background:#e0e7ff; color:#3730a3; font-weight:600; }
            .navicon { width:1rem; height:1rem; opacity:.9; }
            .shadow-soft { box-shadow: 0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.1); }
            
            /* Filigrane fond : image oblique géante, très translucide */
            body::before{
                content:"";
                position: fixed;
                inset: -10% -10% -10% -10%; /* couvre tout, dépasse légèrement */
                background: url('{{ asset('images/imes-logo.svg') }}') no-repeat center center;
                background-size: min(140vw, 140vh);
                transform: rotate(-20deg);
                opacity: .19;           /* ajuste la transparence */
                pointer-events: none;   /* ne bloque pas les clics */
                z-index: 0;
            }

            body::after{
                content:"";
                position: fixed;
                inset: -15% -15% -15% -15%;
                background:
                    url('{{ asset('images/image.png') }}') no-repeat center center; /* <- ta 2e image */
                background-size: min(130vw, 140vh);
                transform: rotate(-5deg);
                opacity: .13;           /* plus foncé que .05 */
                pointer-events: none;
                z-index: 0;             /* même plan que ::before (elles se superposent) */
            }
            /* S'assure que le contenu passe au-dessus du filigrane */
            header, main, aside, footer, nav, .app-root { position: relative; z-index: 1; }
        </style>

        @stack('head')
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased">
        <div class="min-h-screen flex">

            {{-- ===================== SIDEBAR ===================== --}}
            {{-- ===================== SIDEBAR ===================== --}}
            <aside id="sidebar"
                class="hidden md:flex md:static fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex-col">

                {{-- En-tête logo --}}
                <div class="h-16 px-4 border-b border-slate-200 flex items-center gap-2">
                    <img src="{{ asset('images/imes-logo.svg') }}" class="h-8 w-auto" onerror="this.style.display='none'">
                    <span class="font-semibold tracking-wide">
                        ROBSPORT <span class="text-indigo-600">Stocks</span>
                    </span>
                </div>

                @php
                use Illuminate\Support\Str;
                    $r    = \Illuminate\Support\Facades\Route::currentRouteName() ?? '';
                    $me   = auth()->user();
                    $role = $me->role ?? null;
                @endphp

                @auth
                <nav class="flex-1 p-3 space-y-1">
                    {{-- Commun : Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                        class="navlink {{ \Illuminate\Support\Str::startsWith($r,'dashboard') ? 'active' : '' }}">
                        <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    @if($role === 'admin')
                        {{-- ========= ADMIN ========= --}}
                        <div class="mt-3 text-xs uppercase tracking-wider text-slate-400 px-2">Gestion de Stocks !</div>

                        @if(Route::has('articles.index'))
                            <a href="{{ route('articles.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'articles.') ? 'active' : '' }}">
                                <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 4H5m14-8H5m14 12H5"/>
                                </svg> Articles
                            </a>
                        @endif

                        @if(Route::has('employes.index'))
                            <a href="{{ route('employes.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'employes.') ? 'active' : '' }}">
                                <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 14a4 4 0 10-8 0v5h8v-5zM12 7a4 4 0 110-8 4 4 0 010 8z"/>
                                </svg> Employés / Comptables
                            </a>
                            @if(Route::has('employes.create'))
                                <a href="{{ route('employes.create') }}" class="pl-8 text-sm text-indigo-600 hover:underline">
                                    Créer un employé ou une comptable
                                </a>
                            @endif
                        @endif

                        @if(Route::has('boutiques.index'))
                            <a href="{{ route('boutiques.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'boutiques.') ? 'active' : '' }}">
                                <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7l9-4 9 4v10a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                </svg> Boutiques
                            </a>
                        @endif

                        @if(Route::has('magasins.index'))
                            <a href="{{ route('magasins.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'magasins.') ? 'active' : '' }}">
                                <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7l9-4 9 4v10a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                </svg> Magasins
                            </a>
                        @endif

                        <div class="mt-3 text-xs uppercase tracking-wider text-slate-400 px-2">Stocks</div>
                        @if(Route::has('mouvements.index'))
                            <a href="{{ route('mouvements.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'mouvements.') ? 'active' : '' }}">
                                <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3v18h18M7 15l4-4 4 4 4-4"/>
                                </svg> Mouvements
                            </a>
                            @if(auth()->user()->role !== 'comptable' && Route::has('mouvements.create'))
                                <a href="{{ route('mouvements.create') }}" class="pl-8 text-sm text-indigo-600 hover:underline">
                                    Ajouter un mouvement
                                </a>
                            @endif
                        @endif
                        @can('viewAny', \App\Models\Vente::class)
                            <a href="{{ route('ventes.index') }}" class="navlink ...">Ventes</a>
                        @endcan

                        @if(auth()->user()->role === 'comptable')
                            <a href="{{ route('comptable.ventes.index') }}" class="navlink ...">Comptabilité</a>
                        @endif
                

                        @can('manage-users')
                        <div class="mt-6 border-t pt-4">
                            <form method="POST" action="{{ route('admin.users.role.update', auth()->user()) }}">
                                @csrf
                                @method('PATCH')
                                <label class="block text-sm font-medium text-slate-700 mb-1">Changer le rôle</label>
                                <select name="role" class="border rounded px-3 py-2 text-sm">
                                    <option value="admin"      @selected(auth()->Admin</option>
                                    <option value="employe"    @selected(auth()->Employé</option>
                                    <option value="comptable"  @selected(auth()->Comptable</option>
                                </select>
                                <button class="ml-2 px-3 py-2 bg-indigo-600 text-white rounded text-sm">Mettre à jour</button>
                            </form>
                        </div>
                        @endcan
                        
                        <br>
                        <br>
                        <br>



                        {{-- Section Communication --}}

                        @if(Route::has('messages.index'))
                            <div class="mt-3 text-xs uppercase tracking-wider text-slate-400 px-2">Communication</div>
                            <a href="{{ route('messages.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'messages.') ? 'active' : '' }}">
                                💬 Messages
                            </a>
                        @endif

                    @elseif($role === 'employe')
                        {{-- ========= EMPLOYÉ ========= --}}
                        <div class="mt-3 text-xs uppercase tracking-wider text-slate-400 px-2">Mes actions</div>

                        @if(Route::has('employe.mouvements'))
                            <a href="{{ route('employe.mouvements') }}"
                                class="navlink {{ $r==='employe.mouvements' ? 'active' : '' }}">
                                Mes mouvements
                            </a>
                        @endif

                        @if(Route::has('employe.mouvements.create'))
                            <a href="{{ route('employe.mouvements.create') }}" class="pl-8 text-sm text-indigo-600 hover:underline">
                                Enregistrer un mouvement
                            </a>
                        @endif

                        @if(Route::has('employe.boutique'))
                            <a href="{{ route('employe.boutique') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'employe.boutique') ? 'active' : '' }}">
                                Ma boutique
                            </a>
                        @endif

                        @if(Route::has('messages.index'))
                            <a href="{{ route('messages.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'messages.') ? 'active' : '' }}">
                                💬 Messages
                            </a>
                        @endif

                    @elseif($role === 'comptable')
                        {{-- ========= COMPTABLE ========= --}}

                        
                        <div class="mt-3 text-xs uppercase tracking-wider text-slate-400 px-2">Comptabilité</div>

                        

                        @if($me && (method_exists($me,'isComptable') ? $me->isComptable() : $role === 'comptable'))
                            
                            <a href="{{ route('mouvements.index') }}" 
                                class="navlink {{ Str::startsWith($r,'mouvements.')?'active':'' }}">
                                Mouvements (tous les utilisateurs)
                            </a>
                            <a href="{{ route('compta.dashboard') }}" 
                                class="navlink {{ Str::startsWith($r,'compta.')?'active':'' }}">
                                Dashboard comptable
                            </a>
                        @endif


                        @if(Route::has('messages.index'))
                            <a href="{{ route('messages.index') }}"
                                class="navlink {{ \Illuminate\Support\Str::startsWith($r,'messages.') ? 'active' : '' }}">
                                💬 Messages
                            </a>
                        @endif
                    @endif
                </nav>

                {{-- Déconnexion en bas de la barre latérale --}}
                <form method="POST" action="{{ route('logout') }}" class="p-3 border-t">
                    @csrf
                    <button type="submit" class="navlink w-full text-left">
                        <svg class="navicon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1"/>
                        </svg>
                        Se déconnecter
                    </button>
                </form>
                @endauth

                @guest
                    <nav class="p-3">
                        <a href="{{ route('login') }}"
                            class="navlink {{ \Illuminate\Support\Str::startsWith($r,'login') ? 'active' : '' }}">
                            Connexion
                        </a>
                    </nav>
                @endguest
            </aside>


            {{-- ===================== MAIN ===================== --}}
            <div class="flex-1 min-w-0 flex flex-col">
                {{-- Topbar --}}
                @php
                    $isDashboard = \Illuminate\Support\Facades\Route::currentRouteNamed('dashboard');
                @endphp

                <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4">
                    <div class="flex items-center gap-2">
                        @if($isDashboard)
                            <h1 class="text-base font-semibold">@yield('header_title', 'Dashboard')</h1>
                        @else
                            <button
                                type="button"
                                onclick="if (window.history.length > 1) { history.back(); } else { window.location.href='{{ route('dashboard') }}'; }"
                                class="inline-flex items-center px-3 py-2 rounded border border-slate-300 text-slate-700 hover:bg-slate-50"
                                aria-label="Retour" title="Retour">
                                ←
                            </button>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <button id="sidebarToggle" class="md:hidden p-2 rounded hover:bg-slate-100" aria-label="Menu">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="hidden md:inline text-sm text-slate-500">• Gestion des stocks</span>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        @auth
                            <details class="relative">
                                <summary class="list-none cursor-pointer flex items-center gap-2 px-2 py-1 rounded hover:bg-slate-100">
                                    <div class="h-8 w-8 rounded-full bg-indigo-600 text-white grid place-content-center text-sm">
                                        {{ strtoupper(\Illuminate\Support\Str::substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm">{{ auth()->user()->name }}</span>
                                </summary>
                                <div class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded shadow-soft overflow-hidden z-50">
                                    @if(\Illuminate\Support\Facades\Route::has('profile.show'))
                                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm hover:bg-slate-50">Mon profil</a>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}" class="border-t">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 rounded hover:bg-slate-100">Se déconnecter</button>
                                        <div class="px-4 py-2 text-xs text-slate-500 border-t">
                                            Rôle : <span class="font-medium">{{ auth()->user()->role }}</span>
                                        </div>
                                    </form>
                                </div>
                            </details>
                        @endauth
                    </div>
                </header>

                {{-- Contenu de chaque page --}}
                <main class="flex-1 p-4 md:p-6">
                    @yield('content')
                </main>

                <footer class="p-4 text-center text-xs text-slate-500">
                    © {{ date('Y') }} ROBSPORT Equipments — Tous droits réservés
                </footer>
            </div>
        </div>
        @include('components.fab-messages')
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </body>
</html>

{{-- JS minimal pour le toggle du menu mobile --}}
<script>
document.getElementById('sidebarToggle')?.addEventListe
