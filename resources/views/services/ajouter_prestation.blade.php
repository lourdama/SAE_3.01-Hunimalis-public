<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Prestation</title>

    <style nonce="{{ $cspNonce }}">
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 20px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 900px;
            max-width: 100%;
            margin: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .col {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #2a72ff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d54c9;
        }

        @media (max-width: 780px) {
            .row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<h1>Ajouter une nouvelle prestation</h1>

@if (session('success'))
    <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

<div class="card">

    <form method="POST" action="{{ route('services.store') }}">
        @csrf

        <div class="row">
            <div class="col">
                <label for="nomprestation">Nom de la prestation</label>
                <input type="text" id="nomprestation" name="nomprestation" value="{{ old('nomprestation') }}" required>
            </div>

            <div class="col">
                <label for="categorie">Sélectionner une catégorie</label>
                <select id="categorie" name="categorie" required>
                    <option value="">-- Choisir --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->idcategorieprestation }}">{{ $cat->libellecategorie }}</option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="dureeenminute">Durée en minutes</label>
                <input type="number" id="dureeenminute" name="dureeenminute" value="{{ old('dureeenminute') }}">
            </div>

            <div class="col">
                <label for="prixht">Prix de vente HT</label>
                <input type="number" step="0.01" id="prixht" name="prixht" value="{{ old('prixht') }}" required>
            </div>

            <div class="col">
                <label for="prixttc">Prix de vente TTC</label>
                <input type="number" step="0.01" id="prixttc" name="prixttc" value="{{ old('prixttc') }}">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="praticien">Praticiens qualifiés</label>
                <select id="praticien" name="praticien">
                    <option value="">Sélectionnez un praticien</option>
                    @foreach($praticiens as $p)
                        <option value="{{ $p->idemploye }}">
                            {{ $p->personne->prenompersonne }} {{ $p->personne->nompersonne }}
                        </option>
                    @endforeach



                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="tailleanimal">Taille de l'animal</label>
                <select id="tailleanimal" name="tailleanimal">
                    <option value="">Choix des tailles</option>
                    <option value="petit">Petit</option>
                    <option value="moyen">Moyen</option>
                    <option value="grand">Grand</option>
                </select>
            </div>

            <label for="taillepoils">Taille des poils</label>
            <select id="taillepoils" name="taillepoils">
                <option value="">Choix des tailles de poils</option>
                @foreach($taillePoils as $t)
                    <option value="{{ $t->taillepelage }}">{{ $t->taillepelage }}</option>
                @endforeach
            </select>

        

            <label for="espece">Espèces</label>
            <select id="espece" name="espece">
                <option value="">Sélectionner une espèce</option>
                @foreach ($especes as $e)
                    <option value="{{ $e->idespece }}">{{ $e->espece }}</option>
                @endforeach
            </select>

        </div>
        <input type="hidden" name="idstatut" value="1">
        <input type="hidden" name="idtypeprestation" value="1">
        <input type="hidden" name="idsouscategoriesoin" value="1">

        <button type="submit">Enregistrer la Prestation</button>
    </form>

</div>

</body>
</html>
