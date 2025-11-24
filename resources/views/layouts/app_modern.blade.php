{{-- resources/views/layouts/app_modern.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="{{ $appTheme ?? 'light' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title','ROBSPORT • Dashboard')</title>

        {{-- Bootstrap + Icons --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        {{-- Chart.js --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

        <style>
            :root {
            --bg: #f2f6fb;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #3b5bdb;
            --primary-50:#e6edff;
            --sidebar:#e4eefc;
            --sidebar-active: #cfe1ff;
            }
            [data-theme="dark"] {
            --bg: #0f172a;
            --card: #111827;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --primary: #60a5fa;
            --primary-50:#1e293b;
            --sidebar:#0b1220;
            --sidebar-active:#0f172a;
            }

            body{ background: var(--bg); color: var(--text); }
            .app-shell { min-height: 100vh; display:flex; }
            .app-sidebar{
            width: 280px; flex:0 0 280px; background: var(--sidebar);
            border-right: 1px solid rgba(0,0,0,.06);
            }
            .app-sidebar .brand{
            font-weight:700; font-size:1.15rem; color: var(--text);
            }
            .app-navlink{
            display:flex; align-items:center; gap:.75rem;
            padding:.75rem 1rem; border-radius:.75rem;
            color: var(--text); text-decoration:none;
            }
            .app-navlink:hover{ background: var(--sidebar-active); }
            .app-navlink.active {
                background: var(--primary);
                color: #e44023ff !important;
            }
                .app-navlink.active i {
                color: #fff !important;
            }

            .btn-white{
                background:#fff; color:var(--text);
                border:1px solid rgba(0,0,0,.12);
                border-radius:12px;
            }
                .btn-white:hover{ background:var(--primary-50); }

            .btn-blue{
                background:var(--primary); border-color:var(--primary);
                color:#fff; border-radius:12px;
            }
            .btn-blue:hover{ filter:brightness(0.95); }

            .btn-red{
                background:#dc3545; border-color:#dc3545;
                color:#fff; border-radius:12px;
            }
                .btn-red:hover{ filter:brightness(0.95); }

            .btn-green{
                background:#198754; border-color:#198754;
                color:#fff; border-radius:12px;
            }
            .btn-green:hover{ filter:brightness(0.95); }

            /* --- Barre d’actions --- */
            .toolbar .btn{ padding:.55rem .9rem; font-weight:600; }

            /* --- Cartes & tableaux --- */
            .card-soft .section-title{ font-weight:700; font-size:1.6rem; }
            .table-modern thead th{
                position:sticky; top:0; z-index:2; background:var(--card);
                border-bottom:1px solid rgba(0,0,0,.06);
            }
            .table-modern tbody tr:hover{ background: rgba(0,0,0,.03); }
            .table-modern .cell-muted{ color:var(--muted); }

            .app-content{ flex:1; display:flex; flex-direction:column; }
            .topbar{
            height:64px; background:var(--card); border-bottom:1px solid rgba(0,0,0,.06);
            }
            .card-soft{
            background: var(--card); border:1px solid rgba(0,0,0,.06);
            border-radius: 16px; box-shadow: 0 6px 16px rgba(0,0,0,.04);
            }
            .stat-badge{
            display:flex; align-items:center; gap:.5rem; font-weight:600;
            color:var(--muted);
            }
            .search-input{
            background: var(--bg); border:1px solid rgba(0,0,0,.08);
            border-radius: 12px; height:42px; padding-left:40px; color: var(--text);
            }
            .search-icon{ position:absolute; left:12px; top:9px; color:var(--muted); }
            .sidebar-footer{ color:var(--muted); font-size:.85rem; }
            .btn-primary{ background:var(--primary); border-color:var(--primary); }
            .form-select, .form-control { background: var(--card); color: var(--text); border-color: rgba(0,0,0,.12); }
            .dropdown-menu{ background: var(--card); color: var(--text); }
            .table{ color: var(--text); }
            .table thead{ color: var(--muted); }
            .app-sidebar .brand img {
                display: block;
                margin: 0 auto;
                filter: drop-shadow(0 2px 3px rgba(0,0,0,0.08));
            }
            .app-sidebar .brand img {
                width: 160px;       /* ⬅️ augmente ici la largeur (ex: 140px, 160px, 180px selon ton goût) */
                height: auto;       /* garde le ratio d’origine */
                display: block;
                margin: 12px auto 8px auto;  /* espace au-dessus et en dessous */
                transition: transform 0.3s ease;
            }

            .app-sidebar .brand img:hover {
                transform: scale(1.06);
            }

            /* --- Texte sous le logo --- */
            .app-sidebar .brand-text {
                text-align: center;
                font-weight: 700;
                font-size: 1rem;
                color: var(--text);
                margin-top: .2rem;
            }

            .app-sidebar .brand-text span {
                color: var(--primary);
                font-weight: 600;
            }

                    /* ================= Impression ================= */
        @media print {

            /* Cacher tout ce qui ne doit PAS apparaître sur le ticket / état */
            .no-print,
            .app-sidebar,
            .topbar,
            .sidebar-footer,
            .btn,
            .search-input {
                display: none !important;
            }

            /* Corps de page "propre" */
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            .app-shell {
                display: block;          /* plus de layout en 2 colonnes */
            }

            .app-content {
                margin: 0;
                padding: 0;
            }

            .container-fluid {
                margin: 0 !important;
                padding: 10mm !important;   /* marges sur la feuille */
            }

            .card-soft {
                box-shadow: none !important;
                border: 0 !important;
            }

            /* Ce qui est réservé à l’impression uniquement */
            .only-print {
                display: block !important;
            }
        }

        /* Par défaut (à l’écran) : cacher les blocs réservés à l’impression */
        .only-print {
            display: none;
        }


        </style>

        @stack('styles')
        @stack('head')
    </head>
    <body>
        <div class="app-shell">
            {{-- SIDEBAR --}}
            <aside class="app-sidebar d-flex flex-column p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="brand text-center mb-3">
                        <a href="{{ route('dashboard') }}" class="d-flex align-items-center justify-content-center text-decoration-none">
                            <img src="{{ asset('images/imes-logo.svg') }}" alt="ROBSPORT Logo" 
                                style="max-width: 160px; height: auto;">
                        </a>
                        <div class="mt-2">
                            <span class="fw-bold" style="color:#000;">ROBSPORT</span>
                            <br>
                            <span style="color:#3B5BDB; font-weight:600;">Stocks</span>
                        </div>
                    </div>

                    <button class="btn btn-sm btn-outline-secondary d-md-none" id="btnCloseSidebar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                {{-- Menu principal --}}
                @php
                    $me   = auth()->user();
                    $role = $me ? $me->role : null;            // 'admin', 'comptable', 'employe', 'comptable_secondaire'
                @endphp

                <nav class="d-flex flex-column gap-1">

                    {{-- Liens communs à tous --}}
                    <a class="app-navlink {{ request()->routeIs('dashboard*')?'active':'' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> <span>{{ __('Dashboard') }}</span>
                    </a>

                    {{-- === ADMIN === --}}
                    @if($role === 'admin')
                        <a class="app-navlink {{ request()->routeIs('inventaires*')?'active':'' }}" href="{{ route('inventaires.index') }}">
                            <i class="bi bi-clipboard-check"></i> <span>{{ __('Inventaires') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('articles*')?'active':'' }}" href="{{ route('articles.index') }}">
                            <i class="bi bi-box-seam"></i> <span>{{ __('Articles') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('employes*')?'active':'' }}" href="{{ route('employes.index') }}">
                            <i class="bi bi-people"></i> <span>{{ __('Gestion des Employés') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('boutiques*')?'active':'' }}" href="{{ route('boutiques.index') }}">
                            <i class="bi bi-shop"></i> <span>{{ __('Boutiques') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('magasins*')?'active':'' }}" href="{{ route('magasins.index') }}">
                            <i class="bi bi-buildings"></i> <span>{{ __('Magasins') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('mouvements*')?'active':'' }}" href="{{ route('mouvements.index') }}">
                            <i class="bi bi-arrow-left-right"></i> <span>{{ __('Mouvements') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('ventes*')?'active':'' }}" href="{{ route('ventes.index') }}">
                            <i class="bi bi-cash-coin"></i> <span>{{ __('Ventes') }}</span>
                        </a>
                        {{-- Votre nouvelle page d’admin "Gestion Boutiques" --}}
                        <a class="app-navlink {{ request()->routeIs('mgmt.boutiques*')?'active':'' }}" href="{{ route('mgmt.boutiques.index') }}">
                            <i class="bi bi-layout-sidebar-inset-reverse"></i> <span>{{ __('Gestion Boutiques') }}</span>
                        </a>

                    {{-- === COMPTABLE === --}}
                    @elseif($role === 'comptable')
                        <a class="app-navlink {{ request()->routeIs('inventaires*')?'active':'' }}" href="{{ route('inventaires.index') }}">
                            <i class="bi bi-clipboard-check"></i> <span>Inventaires</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('articles*')?'active':'' }}" href="{{ route('articles.index') }}">
                            <i class="bi bi-box-seam"></i> <span>Articles</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('employes.ranking')?'active':'' }}" href="{{ route('employes.ranking') }}">
                            <i class="bi bi-trophy"></i> <span>Gestion des Employés</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('mgmt.boutiques*')?'active':'' }}" href="{{ route('mgmt.boutiques.index') }}">
                            <i class="bi bi-layout-sidebar-inset-reverse"></i> <span>Gestion Boutiques</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('magasins*')?'active':'' }}" href="{{ route('magasins.index') }}">
                            <i class="bi bi-buildings"></i> <span>Gestion Magasins</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('ventes*')?'active':'' }}" href="{{ route('ventes.index') }}">
                            <i class="bi bi-cash-coin"></i> <span>Ventes</span>
                        </a>

                    {{-- ==================== COMPTABLE SECONDAIRE ==================== --}}
                    @elseif($role === 'comptable_secondaire')
                        {{-- Portée limitée (par politique/middleware) --}}
                        <a class="app-navlink {{ request()->routeIs('inventaires*')?'active':'' }}" href="{{ route('inventaires.index') }}">
                            <i class="bi bi-clipboard-check"></i> <span>Inventaires</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('stocks*')?'active':'' }}" href="{{ route('stocks.index') }}">
                            <i class="bi bi-boxes"></i> <span>{{ __('Stocks') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('mgmt.boutiques*')?'active':'' }}" href="{{ route('mgmt.boutiques.index') }}">
                            <i class="bi bi-layout-sidebar-inset-reverse"></i> <span>{{ __('Gestion Boutiques') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('mouvements*')?'active':'' }}" href="{{ route('mouvements.index') }}">
                            <i class="bi bi-arrow-left-right"></i> <span>{{ __('Mouvements') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('ventes*')?'active':'' }}" href="{{ route('ventes.index') }}">
                            <i class="bi bi-cash-coin"></i> <span>{{ __('Ventes') }}</span>
                        </a>

                    {{-- === EMPLOYÉ === --}}
                    @elseif($role === 'employe')
                        {{-- Employé : liens restreints --}}
                        <a class="app-navlink {{ request()->routeIs('boutiques.mine')?'active':'' }}" href="{{ route('boutiques.mine') }}">
                            <i class="bi bi-shop"></i> <span>Boutique</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('mouvements*')?'active':'' }}" href="{{ route('mouvements.index') }}">
                            <i class="bi bi-arrow-left-right"></i> <span>{{ __('Mouvements') }}</span>
                        </a>
                        <a class="app-navlink {{ request()->routeIs('ventes*')?'active':'' }}" href="{{ route('ventes.index') }}">
                            <i class="bi bi-cash-coin"></i> <span>{{ __('Ventes') }}</span>
                        </a>
                    @endif

                    {{-- Lien Messages visible pour tous --}}
                    <a class="app-navlink {{ request()->routeIs('messages*')?'active':'' }}"
                    href="{{ Route::has('messages.index') ? route('messages.index') : '#' }}">
                        <i class="bi bi-envelope-fill"></i>
                        <span>{{ __('Messages') }}</span>
                    </a>
                </nav>

                <div class="mt-auto sidebar-footer pt-3">
                    <hr>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> 
                        <a class="text-decoration-none" href="{{ route('logout') }}">Déconnexion</a>
                    </div>
                </div>
            </aside>

            {{-- CONTENT --}}
            <main class="app-content">
                {{-- Topbar --}}
                <div class="topbar px-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-light d-md-none" id="btnOpenSidebar"><i class="bi bi-list"></i></button>
                        <span class="fw-semibold text-muted">@yield('breadcrumb', __('Dashboard'))</span>
                    </div>

                    <div class="d-flex align-items-center gap-2" style="max-width:680px; width:100%;">
                        <div class="position-relative flex-grow-1" style="max-width: 600px;">
                            <form id="globalSearchForm" action="{{ route('search.index') }}" method="GET" class="w-100">
                                <i class="bi bi-search search-icon"></i>
                                <input
                                    class="form-control search-input"
                                    type="search"
                                    name="q"
                                    id="globalSearchInput"
                                    placeholder="Rechercher…"
                                    autocomplete="off">
                            </form>

                            {{-- Résultats du menu déroulant --}}
                            <div id="globalSearchResults"
                                class="dropdown-menu w-100 mt-1 shadow"
                                style="max-height: 320px; overflow-y:auto; display:none;">
                                {{-- rempli en JS --}}
                            </div>
                        </div>

                        <button class="btn btn-light" id="btnTheme" title="{{ __('Toggle light/dark') }}">
                            <i class="bi bi-sun"></i>
                        </button>

                        <div class="dropdown">
                            @php
                                $unreadCount   = $unreadMessagesCount ?? 0;
                                $oldArtCount   = $oldArticlesCount ?? 0;
                                $totalNotif    = $unreadCount + $oldArtCount;
                            @endphp

                            <div class="dropdown me-2">
                                <button class="btn btn-light position-relative" id="btnNotifications" data-bs-toggle="dropdown">
                                    <i class="bi bi-bell"></i>

                                    @if($totalNotif > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $totalNotif > 9 ? '9+' : $totalNotif }}
                                        </span>
                                    @endif
                                </button>

                                <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" aria-labelledby="btnNotifications" style="min-width: 320px;">
                                    {{-- Titre --}}
                                    <div class="px-3 py-2 border-bottom fw-semibold">
                                        Notifications
                                    </div>

                                    {{-- Section : messages non lus --}}
                                    <div class="px-3 pt-2 pb-1 text-muted small">
                                        Messages non lus
                                        @if($unreadCount > 0)
                                            <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                                        @endif
                                    </div>

                                    @forelse($latestUnreadMessages ?? [] as $msg)
                                        <a href="{{ route('messages.show', $msg->id) }}" class="dropdown-item small">
                                            <div class="fw-semibold">
                                                {{ $msg->expediteur->name ?? 'Inconnu' }}
                                            </div>
                                            <div class="text-muted">
                                                {{ \Illuminate\Support\Str::limit($msg->sujet ?? $msg->contenu, 60) }}
                                            </div>
                                            <div class="text-muted">
                                                {{ $msg->created_at ? $msg->created_at->format('d/m/Y H:i') : '' }}
                                            </div>
                                        </a>
                                    @empty
                                        <div class="dropdown-item text-muted small">
                                            Aucun message non lu.
                                        </div>
                                    @endforelse

                                    <div class="dropdown-divider my-1"></div>

                                    {{-- Section : articles à mettre en solde --}}
                                    <div class="px-3 pt-2 pb-1 text-muted small">
                                        Articles à surveiller
                                        @if($oldArtCount > 0)
                                            <span class="badge bg-warning text-dark ms-1">{{ $oldArtCount }}</span>
                                        @endif
                                    </div>

                                    @if(($oldArticlesPreview ?? collect())->isNotEmpty())
                                        @foreach($oldArticlesPreview as $art)
                                            <a href="{{ route('articles.edit', $art) }}" class="dropdown-item small">
                                                <div class="fw-semibold text-warning">
                                                    {{ $art->nom ?? 'Article #' . $art->id }}
                                                </div>
                                                <div class="text-muted">
                                                    Réf : {{ $art->reference ?? '—' }} •
                                                    Créé le {{ $art->created_at ? $art->created_at->format('d/m/Y') : 'N/A' }}
                                                </div>
                                            </a>
                                        @endforeach
                                    @else
                                        <div class="dropdown-item text-muted small">
                                            Aucun article ancien à signaler.
                                        </div>
                                    @endif

                                    <div class="dropdown-divider my-1"></div>

                                    {{-- Pied du menu --}}
                                    <div class="d-flex justify-content-between px-3 py-2 small">
                                        <a href="{{ route('messages.index') }}" class="text-decoration-none">
                                            Voir tous les messages
                                        </a>

                                        <a href="{{ route('articles.index') }}" class="text-decoration-none">
                                            Voir les articles
                                        </a>
                                    </div>
                                </div>
                            </div>


                            <div class="dropdown-menu dropdown-menu-end p-2" style="min-width:280px; max-width:340px;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Messages</strong>
                                    <small class="text-muted">
                                        @if(($unreadMessagesCount ?? 0) > 0)
                                            {{ $unreadMessagesCount }} non lu(s)
                                        @else
                                            Aucun non lu
                                        @endif
                                    </small>
                                </div>

                                @forelse($latestUnreadMessages ?? [] as $msg)
                                    <a href="{{ route('messages.show', $msg->id) }}"
                                    class="dropdown-item d-flex flex-column small">
                                        <span class="fw-semibold">
                                            {{ $msg->expediteur->name ?? 'Inconnu' }}
                                        </span>
                                        <span class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($msg->sujet ?? $msg->contenu, 50) }}
                                        </span>
                                        <span class="text-muted">
                                            {{ $msg->created_at ? $msg->created_at->format('d/m/Y H:i') : '' }}
                                        </span>

                                    </a>
                                @empty
                                    <span class="dropdown-item text-muted small">Aucun nouveau message.</span>
                                @endforelse

                                <div class="dropdown-divider"></div>
                                <a href="{{ route('messages.index') }}" class="dropdown-item text-center small">
                                    Voir tous les messages
                                </a>
                            </div>
                        </div>

                        @php
                            /** @var \App\Models\User|null $me */
                            $me = auth()->user();
                            $avatarUrl = $me && !empty($me->avatar_url)
                                ? $me->avatar_url
                                : asset('images/avatar-default.png');
                            $roleLabel = $me ? ucfirst(str_replace('_',' ', $me->role)) : '';
                        @endphp

                        <div class="dropdown">
                            <button class="btn btn-light d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown">
                                <img src="{{ $avatarUrl }}" class="rounded-circle" width="32" height="32" alt="U">
                                <span>{{ $roleLabel }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profil.show') }}">{{ __('Profil') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('profil.preferences') }}">{{ __('Préférences') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">{{ __('Se déconnecter') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- DEBUG TEMP --}}
                <div class="px-3 small text-muted">
                    locale: {{ app()->getLocale() }} • theme: {{ $appTheme ?? 'n/a' }}
                </div>


                {{-- Page content --}}
                <div class="container-fluid my-4">
                    @yield('content')
                </div>

                {{-- Footer optionnel --}}
                <div class="px-3 pb-3 text-center text-muted small">© {{ date('Y') }} ROBSPORT • {{ __('Gestion des stocks') }}</div>
            </main>
        </div>
    

        {{-- Scripts --}}

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Thème clair/sombre (serveur + instantané)
            const html = document.documentElement;
            const btnTheme = document.getElementById('btnTheme');

            function updateIcon(){
                if (!btnTheme) return;
                const icon = btnTheme.querySelector('i');
                icon.className = (html.getAttribute('data-theme') === 'dark') ? 'bi bi-moon' : 'bi bi-sun';
            }

            // valeur par défaut : donnée par le serveur, sinon localStorage, sinon 'light'
            let initialTheme = html.getAttribute('data-theme') || localStorage.getItem('theme') || 'light';
            html.setAttribute('data-theme', initialTheme);
            localStorage.setItem('theme', initialTheme);
            updateIcon();

            btnTheme?.addEventListener('click', () => {
                const current = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-theme', current);
                localStorage.setItem('theme', current);
                updateIcon();

                // Envoie la préférence au serveur
                fetch("{{ route('profil.preferences.update') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ theme: current, langue: "{{ app()->getLocale() }}" })
                }).catch(()=>{});
            });

            // Sidebar mobile
            const aside = document.querySelector('.app-sidebar');
            const btnOpenSidebar = document.getElementById('btnOpenSidebar');
            const btnCloseSidebar = document.getElementById('btnCloseSidebar');

            function setSidebar(open){
                aside.style.transform = open ? 'translateX(0)': 'translateX(-100%)';
                aside.style.position = open ? 'fixed' : 'static';
                aside.style.height = open ? '100vh' : 'auto';
                aside.style.zIndex = open ? '1040' : '1';
            }
            if (window.innerWidth < 992) setSidebar(false);
            btnOpenSidebar?.addEventListener('click', ()=> setSidebar(true));
            btnCloseSidebar?.addEventListener('click', ()=> setSidebar(false));
            window.addEventListener('resize', ()=>{
                if (window.innerWidth >= 992) setSidebar(true);
                else setSidebar(false);
            });

            // --- Recherche globale avec menu déroulant ---
            const searchInput   = document.getElementById('globalSearchInput');
            const searchResults = document.getElementById('globalSearchResults');
            const searchForm    = document.getElementById('globalSearchForm');

            function hideSearchDropdown() {
                if (searchResults) searchResults.style.display = 'none';
            }

            function showSearchDropdown() {
                if (searchResults) searchResults.style.display = 'block';
            }

            async function fetchSearchResults(q) {
                if (!q || q.length < 2) {
                    searchResults.innerHTML = '';
                    hideSearchDropdown();
                    return;
                }

                try {
                    const resp = await fetch("{{ route('search.json') }}?q=" + encodeURIComponent(q));
                    const data = await resp.json();

                    if (!data.length) {
                        searchResults.innerHTML =
                            '<span class="dropdown-item text-muted">Aucun résultat</span>';
                        showSearchDropdown();
                        return;
                    }

                    let html = '';
                    data.forEach(item => {
                        html += `
                            <a href="${item.url}" class="dropdown-item">
                                <small class="text-muted d-block">${item.type}</small>
                                <span>${item.label}</span>
                            </a>
                        `;
                    });
                    searchResults.innerHTML = html;
                    showSearchDropdown();
                } catch (e) {
                    console.error(e);
                }
            }

            if (searchInput) {
                let searchTimeout = null;

                searchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    const q = e.target.value;

                    searchTimeout = setTimeout(() => {
                        fetchSearchResults(q);
                    }, 250); // petit debounce
                });

                // Enter => submit normal vers la page /search
                searchForm?.addEventListener('submit', (e) => {
                    if (!searchInput.value.trim()) {
                        e.preventDefault();
                    }
                });

                // Clic en dehors => fermer le menu
                document.addEventListener('click', (e) => {
                    if (!searchResults.contains(e.target) &&
                        !searchInput.contains(e.target)) {
                        hideSearchDropdown();
                    }
                });
            }
        </script>

        @stack('scripts')
    </body>
</html>
