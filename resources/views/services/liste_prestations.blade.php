<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Prestations</title>
    <style nonce="{{ $cspNonce }}">
        .search-group {
            display: flex;
            flex-wrap: wrap; 
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .search-field {
            display: flex;
            flex-direction: column;
        }
        .search-field input, .search-field select {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 150px; 
        }
        .search-field button, .search-field a {
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            margin-top: 5px; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Liste des Prestations</h1>

    <h2>Rechercher par filtres :</h2>
    <form method="GET" action="{{ route('services.index') }}">
        <div class="search-group">
            
            <div class="search-field">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" value="{{ request('nom') }}" placeholder="Nom de la prestation">
            </div>

            <div class="search-field">
                <label for="idsouscategoriesoin">Sous-Catégorie :</label>
                <select id="idsouscategoriesoin" name="idsouscategoriesoin" style="width: 150px;">
                    <option value="">Toutes</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->idsouscategoriesoin }}"
                                    {{ request('idsouscategoriesoin') == $categorie->idsouscategoriesoin ? 'selected' : '' }}>
                                
                                {{ $categorie->nomsouscategorie }}
                            </option>
                        @endforeach
                </select>
            </div>

            <div class="search-field">
                <label for="prix_ht">Prix HT Max :</label>
                <input type="number" id="prix_ht" name="prix_ht" step="0.01" value="{{ request('prix_ht') }}" placeholder="Max">
            </div>
            <div class="search-field">
                <label for="prix_ttc">Prix TTC Max :</label>
                <input type="number" id="prix_ttc" name="prix_ttc" step="0.01" value="{{ request('prix_ttc') }}" placeholder="Max">
            </div>
            
            <div class="search-field">
                <label for="duree">Durée Max (min) :</label>
                <input type="number" id="duree" name="duree" value="{{ request('duree') }}" placeholder="Max">
            </div>

            <div class="search-field" style="justify-content: flex-end;">
                <button type="submit" style="background-color: #4CAF50; color: white; border: none;">Rechercher</button>
            </div>
            
            @if(count(request()->except('page')) > 0)
            <div class="search-field" style="justify-content: flex-end;">
                <a href="{{ route('services.index') }}" style="background-color: #f44336; color: white; border: none; line-height: 1.2;">Réinitialiser</a>
            </div>
            @endif
        </div>
    </form>

    <hr>
    
    <h3>Résultats ({{ $prestations->count() }} trouvées)</h3>
    @if($prestations->isEmpty())
        <p>Aucune prestation ne correspond aux critères de recherche.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Sous-Catégorie</th>
                    <th>Prix HT</th>
                    <th>Prix TTC</th> <th>Durée (min)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prestations as $prestation)
                    <tr>
                        <td>{{ $prestation->idprestation }}</td>
                        <td>{{ $prestation->nomprestation }}</td>
                        <td>{{ $prestation->nomsouscategorie }}</td>
                        <td>{{ number_format($prestation->prixht, 2) }} €</td>
                        <td>{{ number_format($prestation->prix_ttc, 2) }} €</td> <td>{{ $prestation->dureeenminute }}</td>
                        <td>
                            <a href="{{ route('services.show', $prestation->idprestation) }}">Voir Détail</a> | 
                            <a href="{{ route('services.edit', $prestation->idprestation) }}">Éditer</a> | 
                            <a href="#" onclick="if(confirm('Êtes-vous sûr de vouloir supprimer {{ $prestation->nomprestation }} ?')) { document.getElementById('delete-form-{{$prestation->idprestation}}').submit(); }">Supprimer</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @foreach($prestations as $prestation)
        <form id="delete-form-{{$prestation->idprestation}}" action="{{ route('services.destroy', $prestation->idprestation) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

</body>
</html>