<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Éditer la Prestation</title>
    <style nonce="{{ $cspNonce }}">
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; }
        .form-group input[type="text"], 
        .form-group input[type="number"], 
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; 
        }
        .form-actions { margin-top: 30px; display: flex; justify-content: space-between; align-items: center; }
        .btn-submit { 
            background-color: #007bff; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer;
            font-size: 16px;
        }
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back {
            color: #555;
            text-decoration: none;
            padding: 10px 0;
            font-size: 16px;
        }
        .error { color: #dc3545; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Éditer la Prestation : {{ $prestation->nomprestation }} (ID: {{ $prestation->idprestation }})</h1>

        <form action="{{ route('services.update', $prestation->idprestation) }}" method="POST">
            @csrf
            @method('PUT') 

            <div class="form-group">
                <label for="nomprestation">Nom de la Prestation</label>
                <input type="text" id="nomprestation" name="nomprestation" value="{{ old('nomprestation', $prestation->nomprestation) }}" required>
                @error('nomprestation')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="idsouscategoriesoin">Sous-Catégorie de Soin</label>
                <select id="idsouscategoriesoin" name="idsouscategoriesoin" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->idsouscategoriesoin }}"
                            {{ old('idsouscategoriesoin', $prestation->idsouscategoriesoin) == $categorie->idsouscategoriesoin ? 'selected' : '' }}>
                            
                            {{ $categorie->nomsouscategorie }}
                        </option>
                    @endforeach
                </select>
                @error('idsouscategoriesoin')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="prixht">Prix Hors Taxe (€)</label>
                <input type="number" id="prixht" name="prixht" step="0.01" min="0" value="{{ old('prixht', $prestation->prixht) }}" required>
                @error('prixht')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="taxeapplicable">Taux de Taxe (%)</label>
                <input type="number" id="taxeapplicable" name="taxeapplicable" step="0.01" min="0" max="100" value="{{ old('taxeapplicable', $prestation->taxeapplicable) }}">
                @error('taxeapplicable')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="dureeenminute">Durée (en minutes)</label>
                <input type="number" id="dureeenminute" name="dureeenminute" min="1" value="{{ old('dureeenminute', $prestation->dureeenminute) }}" required>
                @error('dureeenminute')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="tailleanimal">Taille de l'Animal</label>
                <select id="tailleanimal" name="tailleanimal">
                    <option value="">-- Non spécifié --</option>
                    @foreach ($taillesAnimal as $taille)
                        <option value="{{ $taille }}" {{ old('tailleanimal', $prestation->tailleanimal) == $taille ? 'selected' : '' }}>
                            {{ $taille }}
                        </option>
                    @endforeach
                </select>
                @error('tailleanimal')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="taillepoils">Taille des Poils</label>
                <select id="taillepoils" name="taillepoils">
                    <option value="">-- Non spécifié --</option>
                    @foreach ($taillesPoils as $taille)
                        <option 
                            value="{{ $taille->taillepelage }}"
                            {{ old('taillepoils', $prestation->taillepoils) == $taille->taillepelage ? 'selected' : '' }}
                        >
                            {{ $taille->taillepelage }}
                        </option>
                    @endforeach
                </select>
                @error('taillepoils')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            
            <input type="hidden" name="idstatut" value="{{ old('idstatut', $prestation->idstatut) }}">
            <input type="hidden" name="idtypeprestation" value="{{ old('idtypeprestation', $prestation->idtypeprestation) }}">


            <div class="form-actions">
                <a href="{{ route('services.index') }}" class="btn-back">← Retour à la liste</a>
                <button type="submit" class="btn-submit">Mettre à Jour la Prestation</button>
            </div>
        </form>
    </div>
</body>
</html>