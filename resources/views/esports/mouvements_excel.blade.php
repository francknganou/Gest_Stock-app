<div v-if="userRole === 'admin'">
    <!-- boutons d’export -->
</div>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Article</th>
            <th>Type</th>
            <th>Quantité</th>
            <th>Employé</th>
            <th>Boutique</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mouvements as $mouvement)
            <tr>
                <td>{{ \Carbon\Carbon::parse($mouvement->date)->format('d/m/Y') }}</td>
                <td>{{ $mouvement->article->nom }}</td>
                <td>{{ ucfirst($mouvement->type) }}</td>
                <td>{{ $mouvement->quantite }}</td>
                <td>{{ $mouvement->employe->nom }}</td>
                <td>{{ $mouvement->employe->boutique->nom }}</td>
            </tr>
        @endforeach
    </tbody>
</table>