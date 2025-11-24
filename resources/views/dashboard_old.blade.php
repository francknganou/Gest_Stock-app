{{-- resources/views/dashboard_old.blade.php --}}
@extends('layouts.app_modern')
@section('title','Dashboard • ROBSPORT')
@section('breadcrumb','Dashboard')

@section('content')
    {{-- Filtres haut (inchangés sauf name="periode") --}}
    <form method="GET" action="{{ route('dashboard') }}" class="card-soft p-3 mb-3">
        <div class="row g-3">
            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Semaine</label>
                <input type="week" name="week" class="form-control" value="{{ request('week') }}">
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Période</label>
                <select name="period" class="form-select">
                    <option value="week"  {{ (request('period','week')==='week')?'selected':'' }}>Semaine</option>
                    <option value="month" {{ (request('period')==='month')?'selected':'' }}>Mois</option>
                    <option value="year"  {{ (request('period')==='year')?'selected':'' }}>Année</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small text-muted">Catégorie</label>
                <select name="categorie_id" class="form-select">
                    <option value="">Toutes</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('categorie_id')==$cat->
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Magasins</label>
                <select name="magasin_id" class="form-select">
                    <option value="">Tous les magasins</option>
                    @foreach($magasins as $m)
                        <option value="{{ $m->id }}" @selected(request('magasin_id')==$m->
                            {{ $m->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Boutiques</label>
                <select name="boutique_id" class="form-select">
                    <option value="">Toutes les boutiques</option>
                    @foreach($boutiques as $b)
                        <option value="{{ $b->id }}" @selected(request('boutique_id')==$b->
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Article</label>
                <select name="article_id" class="form-select">
                    <option value="">Tous les articles</option>
                    @foreach($articles as $a)
                        <option value="{{ $a->id }}" @selected(request('article_id')==$a->
                            {{ $a->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small text-muted">Employés</label>
                <select name="employe_id" class="form-select">
                    <option value="">Tous les employés</option>
                    @foreach($employes as $e)
                        <option value="{{ $e->id }}" @selected(request('employe_id')==$e->
                            {{ $e->name ?? $e->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <i class="bi bi-arrow-repeat me-1"></i> Réinitialiser
            </a>
            <button class="btn btn-outline-secondary" type="submit">
                <i class="bi bi-filter me-1"></i> Appliquer
            </button>
        </div>
    </form>

    {{-- Cartes KPI (valeurs dans <span class="kpi" data-key="..."> pour couleur auto) --}}
    <div class="row g-3">
        @php
            $kpis = [
                ['key'=>'inventories','label'=>'Inventaires','value'=>$inventairesCount],
                ['key'=>'trackedArticles','label'=>'Articles suivis','value'=>$articlesSuivis],
                ['key'=>'entriesWeek','label'=>"Entrées (semaine)",'value'=>$entreesSemaine],
                ['key'=>'exitsWeek','label'=>"Sorties (semaine)",'value'=>$sortiesSemaine],
                ['key'=>'stockTotal','label'=>'Stock actuel (total)','value'=>$stockActuel],
            ];
            if(!empty($isAdmin) && $isAdmin){
                $kpis[] = ['key'=>'employees','label'=>'Employés','value'=>$employeesCount ?? 0];
            }
        @endphp

        @foreach($kpis as $it)
        <div class="col-6 col-md-2">
            <div class="bg-white shadow-sm rounded-3 p-3 h-100 d-flex flex-column justify-content-center">
                <div class="text-muted small">{{ $it['label'] }}</div>
                <div class="fs-4 fw-semibold mt-1">
                    <span class="kpi" data-key="{{ $it['key'] }}">
                        {{ is_numeric($it['value']) ? number_format($it['value'],0,',',' ') : $it['value'] }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>


    {{-- Graphiques compacts en 3 colonnes --}}
    <div class="row g-3 mt-2 align-items-stretch">

        {{-- Flux hebdomadaires (compact) --}}
        <div class="col-12 col-lg-4">
            <div class="card-soft widget-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="m-0 mini-title">Flux hebdomadaires</h6>
                    <span class="text-muted small">Entrées vs Sorties</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="fluxChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Inventaires en % (au milieu) --}}
        <div class="col-12 col-lg-4">
            <div class="card-soft widget-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="m-0 mini-title">Inventaires en %</h6>
                    <span class="text-muted small">Répartition</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="invPie"></canvas>
                </div>
            </div>
        </div>

        {{-- Top 10 articles (barres horizontales + couleurs seuils) --}}
        <div class="col-12 col-lg-4">
            <div class="card-soft widget-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="m-0 mini-title">Top 10 articles vendus (%)</h6>
                    <a href="{{ route('ventes.index') }}" class="btn btn-sm btn-outline-secondary">Voir ventes</a>
                </div>
                <div id="top10Body" class="top10-list"></div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        // Données du backend
        const labels  = @json($labels ?? []);
        const entrees = @json($entrees ?? []);
        const sorties = @json($sorties ?? []);

        const invLabels = @json(($inventoryLabels ?? $inventory_pie['labels'] ?? []) );
        const invData   = @json(($inventoryPerc   ?? $inventory_pie['data']   ?? []) );

        const top10Raw  = @json(($top10 ?? [])); // [{article, percent}]

        // ---- Chart: Flux hebdomadaires (ligne compacte)
        if (document.getElementById('fluxChart')) {
            new Chart(document.getElementById('fluxChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                    {
                        label: 'Entrées',
                        data: entrees,
                        borderWidth: 2,
                        tension: .35,
                        pointRadius: 0
                    },
                    {
                        label: 'Sorties',
                        data: sorties,
                        borderWidth: 2,
                        tension: .35,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                    x: { grid: { display:false } },
                    y: { beginAtZero:true, grid: { color:'#f1f5f9' }, ticks:{ stepSize: 2 } }
                    }
                }
            });
        }

        // ---- Chart: Inventaires en % (doughnut)
        if (document.getElementById('invPie')) {
            new Chart(document.getElementById('invPie'), {
                type: 'doughnut',
                data: {
                    labels: invLabels,
                    datasets: [{
                    data: invData,
                    borderWidth: 0
                    }]
                },
                options: {
                    cutout: '60%',
                    plugins: { legend: { position:'bottom' } },
                    maintainAspectRatio:false
                }
            });
        }

        // ---- Top 10 : barres horizontales colorées + pourcentage à droite
        (function buildTop10(){
            const el = document.getElementById('top10Body');
            if(!el) return;
            const items = (top10Raw || []).slice().sort((a,b)=>b.percent-a.percent).slice(0,10);

            el.innerHTML = items.map((it, idx) => {
                const p = Number(it.percent)||0;
                const color =
                    p>=75 ? 'pb-green' :
                    p>=50 ? 'pb-blue'  :
                    p>=30 ? 'pb-yellow':
                    p>=10 ? 'pb-orange': 'pb-red';

                // rang + article à gauche, % à droite, barre en-dessous
                return `
                    <div class="row-item">
                    <div class="d-flex justify-content-between small">
                        <span>${idx+1}. ${it.article}</span>
                        <span class="fw-semibold">${p}%</span>
                    </div>
                    <div class="progress-slim mt-1"><span class="${color}" style="width:${p}%;"></span></div>
                    </div>`;
            }).join('');
        })();
    </script>
@endpush
@push('head')
    <style>
        .chart-compact{ max-height:200px; }
        .card-soft{ background:#fff; border-radius:14px; box-shadow:0 4px 14px rgba(20,20,40,.05); }

        /* Top10 */
        .top10-wrapper{ max-height:240px; overflow:auto; }
        .top10-item{ display:flex; align-items:center; gap:.5rem; padding:.25rem 0; }
        .top10-name{ flex:0 0 48%; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .top10-barbox{ flex:1; background:#eef2f7; height:8px; border-radius:999px; overflow:hidden; }
        .top10-bar{ height:100%; width:0%; transition:width .4s ease; }

        /* Couleurs barres par seuil */
        .bar-red   { background:#ef4444; }   /* 0–10% */
        .bar-orange{ background:#f97316; }   /* 10–30% */
        .bar-yellow{ background:#f59e0b; }   /* 30–50% */
        .bar-blue  { background:#3b82f6; }   /* 50–75% */
        .bar-green { background:#22c55e; }   /* 75–100% */

        /* KPI couleurs (si non pris auparavant) */
        .kpi-green  { color:#22c55e; }
        .kpi-blue   { color:#3b82f6; }
        .kpi-orange { color:#f59e0b; }
        .kpi-red    { color:#ef4444; }
        .kpi-muted  { color:#334155; }

        .kpi[data-key="inventories"]     { color:#22c55e; } /* vert */
        .kpi[data-key="trackedArticles"] { color:#3b82f6; } /* bleu */
        .kpi[data-key="entriesWeek"]     { color:#3b82f6; } /* bleu */
        .kpi[data-key="exitsWeek"]       { color:#f97316; } /* orange */
        .kpi[data-key="stockTotal"]      { color:#334155; } /* gris soutenu */
        .kpi[data-key="employees"]       { color:#0ea5e9; } /* cyan pour admin */
        
        .card-soft{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(15,23,42,.06)}
        .kpi-card{border:1px solid #eef2f7}
        .mini-title{font-weight:600;font-size:.95rem}
        .chart-wrap{height:210px}             /* hauteur compacte */
        #fluxChart,#invPie{max-height:210px}

        /* Liste Top10 : barres fines */
        .top10-list .row-item{margin-bottom:.65rem}
        .progress-slim{height:8px;border-radius:6px;background:#eef2f7;overflow:hidden}
        .progress-slim>span{display:block;height:100%;border-radius:6px}

        .pb-green{background:#22c55e}
        .pb-blue{background:#3b82f6}
        .pb-yellow{background:#eab308}
        .pb-orange{background:#f97316}
        .pb-red{background:#ef4444}
    </style>
@endpush
