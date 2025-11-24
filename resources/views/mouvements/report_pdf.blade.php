<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Rapport mouvements</title>
        <style>
            @media print { .no-print { display: none; } }
            table { width:100%; border-collapse: collapse; }
            th, td { border:1px solid #ccc; padding:6px; font-size:12px; }
            th { background:#eee; }
        </style>
    </head>
    <body>
        <div class="no-print" style="margin-bottom:10px">
            <button onclick="window.print()">Imprimer</button>
        </div>
        <h3>Rapport des mouvements</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th><th>Type</th><th>Article</th><th>Qté</th><th>Boutique</th><th>Magasin</th><th>Par</th>
                </tr>
            </thead>
            <tbody>
            @foreach($mouvements as $m)
            <tr>
                <td>{{ optional($m->date)->format('Y-m-d H:i') }}</td>
                <td>{{ $m->type }}</td>
                <td>{{ optional($m->article)->designation ?? optional($m->article)->nom ?? '—' }}</td>
                <td>{{ $m->quantite }}</td>
                <td>{{ optional($m->boutique)->nom ?? '—' }}</td>
                <td>{{ optional($m->magasin)->nom ?? '—' }}</td>
                <td>{{ optional($m->user)->name ?? '—' }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </body>
</html>
