<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de la Prestation : {{ $prestation->nomprestation }}</title>
</head>
<body>
    <h1>Détails de la Prestation : {{ $prestation->nomprestation }}</h1>

    <p><a href="{{ route('services.index') }}">← Retour à la liste des prestations</a></p>

    <hr>

    <h2>Informations Générales</h2>
    <ul>
        <li><strong>ID Prestation :</strong> {{ $prestation->idprestation }}</li>
        <li><strong>Nom :</strong> {{ $prestation->nomprestation }}</li>
        <li><strong>Durée :</strong> {{ $prestation->dureeenminute }} minutes</li>
        <li><strong>Taille Animal :</strong> {{ $prestation->tailleanimal ?? 'N/A' }}</li>
        <li><strong>Taille Poils :</strong> {{ $prestation->taillepoils ?? 'N/A' }}</li>
    </ul>

    <h2>Tarification</h2>
    <ul>
        <li><strong>Prix HT :</strong> {{ number_format($prestation->prixht, 2) }} €</li>
        <li><strong>Taux de Taxe Applicable :</strong> {{ number_format($prestation->taxeapplicable, 2) }} %</li>
        @php
            $prixTTC = $prestation->prixht * (1 + $prestation->taxeapplicable / 100);
        @endphp
        <li><strong>Prix TTC :</strong> {{ number_format($prixTTC, 2) }} €</li>
    </ul>

    <h2>Relations (À personnaliser)</h2>
    <ul>
        <li><strong>Sous-Catégorie (ID) :</strong> {{ $prestation->idsouscategoriesoin }}</li>
        @if ($prestation->souscategorie)
            <li><strong>Nom Sous-Catégorie :</strong> {{ $prestation->souscategorie->nomsouscategorie }}</li>
        @endif
        
        </ul>
    
    <hr>
    <a href="{{ route('services.edit', $prestation->idprestation) }}">Modifier cette prestation</a>

</body>
</html>