@extends('layouts.app')

@section('header', 'Nouvelle Facture')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    
    <div class="flex flex-col md:flex-row justify-between items-start mb-10">
        <div class="w-full md:w-1/3">
            <div class="flex items-center mb-4">
                <div class="h-16 w-16 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-2xl mr-4">
                    <i class="fas fa-paw"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $pro->nometablissement ?? 'Clinique Vétérinaire' }}</h1>
                    <p class="text-sm text-gray-500">{{ $pro->nompro ?? '' }} {{ $pro->prenompro ?? '' }}</p>
                </div>
            </div>
            <div class="text-sm text-gray-600 space-y-1">
                <p>{{ $pro->adresserue ?? '' }}</p>
                <p>{{ $pro->adressecp ?? '' }} {{ $pro->adresseville ?? '' }}, {{ $pro->adressepays ?? '' }}</p>
                <p>Email: {{ $pro->emailpro ?? '' }}</p>
                <p>Téléphone: {{ $pro->telpro ?? '' }}</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 mt-6 md:mt-0">
            <div class="flex justify-end mb-4">
                <span class="text-4xl font-light text-gray-800 tracking-widest">BROUILLON</span>
            </div>
            
            <div class="bg-gray-50 p-4 rounded border border-gray-200 space-y-3">
                <div class="flex items-center">
                    <div class="w-10 bg-blue-500 text-white p-2 rounded-l text-center"><i class="fas fa-user"></i></div>
                    <div class="w-full border-gray-300 rounded-r shadow-sm p-2 bg-white text-sm">
                        {{ $client->personne->prenompersonne }} {{ $client->personne->nompersonne }}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs text-gray-500 uppercase">Date création</label>
                        <input type="date" id="date_creation" name="date_creation" form="formAddLigne" 
                            value="{{ $formData['date_creation'] ?? date('Y-m-d') }}" 
                            class="w-full border-gray-300 rounded shadow-sm text-sm" 
                            onchange="updateMinDate()">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 uppercase">Échéance</label>
                        <input type="date" id="date_echeance" name="date_echeance" form="formAddLigne"
                            value="{{ $formData['date_echeance'] ?? date('Y-m-d') }}" 
                            min="{{ date('Y-m-d') }}"
                            class="w-full border-gray-300 rounded shadow-sm text-sm">
                    </div>
                </div>

                <div>
                    <select name="idmodereglement" form="formFacture" id="selectReglement" 
                            onchange="syncReglement()"
                            class="w-full border-gray-300 rounded shadow-sm text-sm" required>
                        <option value="">Choisir un mode de règlement...</option>
                        @foreach($modereglement as $mode)
                            <option value="{{ $mode->idmodereglement }}" 
                                {{ ($formData['idmodereglement'] ?? '') == $mode->idmodereglement ? 'selected' : '' }}>
                                {{ $mode->modereglement }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <hr class="border-gray-200 my-8">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Produits</label>
            <div class="flex flex-col space-y-2">
                <div class="flex shadow-sm rounded-md">
                    <select id="selectCategorie" class="block w-1/3 rounded-l-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        <option value="">Toutes Catégories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->idsouscategorieproduit }}" 
                                {{ ($formData['filter_category'] ?? '') == $cat->idsouscategorieproduit ? 'selected' : '' }}>
                                {{ $cat->libellesouscategorie }}
                            </option>
                        @endforeach
                    </select>

                    <form action="{{ route('facture.ajouterLigne') }}" method="POST" class="flex w-full">
                        @csrf
                        <select name="idproduit" id="selectProduits" class="block w-full border-l-0 border-r-0 border-gray-300 text-sm">
                            <option value="">Choisir un produit...</option>
                            @foreach($produits as $prod)
                                <option value="{{ $prod->idproduit }}" data-category="{{ $prod->idsouscategorieproduit }}">
                                    {{ $prod->nomproduit }} - {{ $prod->prixht }}€ HT
                                </option>
                            @endforeach
                        </select>
                        
                        <input type="number" name="qte" value="1" min="1" class="w-16 border-gray-300 text-center text-sm" placeholder="Qté">

                        <button type="submit" class="bg-gray-800 text-white px-3 rounded-r-md hover:bg-gray-700">
                            <i class="fas fa-plus"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Prestations</label>
            <div class="flex flex-col space-y-2">
                <div class="flex shadow-sm rounded-md">
                    
                    <select id="selectTypePrestation" class="block w-1/3 rounded-l-md border-gray-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous Types</option>
                        @foreach($typeprestation as $tppres)
                            <option value="{{ $tppres->idtypeprestation }}"
                                {{ ($formData['filter_type'] ?? '') == $tppres->idtypeprestation ? 'selected' : '' }}>
                                {{ $tppres->tpeprestation }}
                            </option>
                        @endforeach
                    </select>

                    <form action="{{ route('facture.ajouterLigne') }}" method="POST" class="flex w-full">
                        @csrf
                        
                        <select name="idprestation" id="selectPrestations" class="block w-full border-l-0 border-r-0 border-gray-300 text-sm">
                            <option value="">Choisir une prestation...</option>
                            @foreach($prestations as $presta)
                                <option value="{{ $presta->idprestation }}" data-type="{{ $presta->idtypeprestation }}">
                                    {{ $presta->nomprestation }} - {{ $presta->prixht ?? $presta->prixHTC }}€ HT
                                </option>
                            @endforeach
                        </select>

                        <input type="number" name="qte" value="1" min="1" class="w-16 border-gray-300 text-center text-sm" placeholder="Qté">

                        <button type="submit" class="bg-gray-800 text-white px-3 rounded-r-md hover:bg-gray-700">
                            <i class="fas fa-plus"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto border rounded-lg">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-3 px-4 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b w-1/2">Description</th>
                    <th class="py-3 px-2 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b text-center">Qté</th>
                    <th class="py-3 px-2 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b text-right">PU TTC</th>
                    <th class="py-3 px-2 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b text-right">PU HT</th>
                    <th class="py-3 px-2 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b text-right">Taxe</th>
                    <th class="py-3 px-4 bg-gray-50 font-bold text-xs text-gray-500 uppercase border-b text-right">Total TTC</th>
                    <th class="py-3 px-1 bg-gray-50 border-b"></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @if(empty($lignes))
                    <tr><td colspan="7" class="text-center py-10 text-gray-500">Votre panier est vide.</td></tr>
                @else
                    @foreach($lignes as $index => $ligne)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $ligne['nom'] }}</td>
                        <td class="px-2 py-2 text-center text-sm">{{ $ligne['qte'] }}</td>
                        <td class="px-2 py-2 text-right text-sm">{{ number_format($ligne['pu_ttc'], 2) }} €</td>
                        <td class="px-2 py-2 text-right text-sm">{{ number_format($ligne['pu_ht'], 2) }} €</td>
                        <td class="px-2 py-2 text-right text-sm">{{ $ligne['taxe_taux'] }} %</td>
                        <td class="px-4 py-2 text-right font-bold text-gray-800">{{ number_format($ligne['total_ligne'], 2) }} €</td>
                        <td class="px-2 py-2 text-center">
                            <a href="{{ route('facture.supprimerLigne', $index) }}" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="mt-4 bg-gray-50 border border-gray-200 rounded p-4 flex items-center justify-between">
        <div class="text-sm text-gray-600">
            <i class="fas fa-tag mr-2 text-indigo-500"></i> Avez-vous un code promo ?
        </div>
        
        @if(isset($codePromo) && $codePromo)
            <div class="flex items-center space-x-3">
                <span class="text-green-600 font-bold text-sm">
                    Code "{{ $codePromo->contenucode }}" appliqué 
                    (-{{ $codePromo->typepromo == 'Pourcentage' ? $codePromo->valeur.'%' : $codePromo->valeur.' €' }})
                </span>
                <a href="{{ route('facture.enleverCode') }}" class="text-red-500 text-xs hover:underline">
                    <i class="fas fa-times"></i> Retirer
                </a>
            </div>
        @else
            <form action="{{ route('facture.appliquerCode') }}" method="POST" class="flex space-x-2">
                @csrf
                <input type="text" name="code_promo" placeholder="Ex: PROMO10" class="border-gray-300 rounded text-sm px-2 py-1 focus:ring-indigo-500 focus:border-indigo-500">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs px-3 py-1 rounded">
                    Appliquer
                </button>
            </form>
        @endif
    </div>

    <div class="flex justify-end mt-8">
        <div class="w-full md:w-1/3 space-y-3">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Total H.T</span>
                <span>{{ number_format($totalTTC / 1.20, 2) }} €</span> 
            </div>
            
            <div class="flex justify-between text-sm text-gray-600">
                <span>TVA (20%)</span>
                <span>{{ number_format($totalTTC - ($totalTTC / 1.20), 2) }} €</span>
            </div>

            @if(isset($montantReduction) && $montantReduction > 0)
            <div class="flex justify-between text-sm text-green-600 font-bold border-t border-dashed border-gray-300 pt-2">
                <span>Remise</span>
                <span>- {{ number_format($montantReduction, 2) }} €</span>
            </div>
            @endif

            <div class="flex justify-between text-xl font-bold text-gray-900 pt-4 mt-2 border-t border-gray-300">
                <span>TOTAL À PAYER</span>
                <span>{{ number_format($totalAPayer ?? $totalTTC, 2) }} €</span>
            </div>

            <form id="formFacture" action="{{ route('factures.store') }}" method="POST">
                @csrf
                <input type="hidden" name="idclient" value="{{ $client->idclient }}">
                
                <input type="hidden" name="code_promo_actif" value="{{ $codePromo->contenucode ?? '' }}">
                <div class="flex space-x-3 mt-4">
                    <a href="{{ route('clients.show', $client->idclient) }}" class="w-1/3 block bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 rounded shadow-lg text-center transition duration-150">
                        Retour
                    </a>

                    <button type="submit" class="w-2/3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded shadow-lg transition duration-150">
                        <i class="fas fa-check mr-2"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {

    function filterProduits() {
        var catId = document.getElementById('selectCategorie').value;
        var options = document.getElementById('selectProduits').querySelectorAll('option');
        
        options.forEach(function(opt) {
            if (opt.value === "") return;
            if (catId === "" || opt.getAttribute('data-category') == catId) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
        document.getElementById('selectProduits').value = ""; 
    }

    function filterPrestations() {
        var typeId = document.getElementById('selectTypePrestation').value;
        var options = document.getElementById('selectPrestations').querySelectorAll('option');
        
        options.forEach(function(opt) {
            if (opt.value === "") return;
            if (typeId === "" || opt.getAttribute('data-type') == typeId) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
        document.getElementById('selectPrestations').value = "";
    }

    document.getElementById('selectCategorie').addEventListener('change', filterProduits);
    document.getElementById('selectTypePrestation').addEventListener('change', filterPrestations);

    window.updateMinDate = function() {
        var creation = document.getElementById('date_creation').value;
        var echeance = document.getElementById('date_echeance');
        echeance.min = creation;
        if(echeance.value < creation) echeance.value = creation;
    }

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            if(this.action.includes('ajouter-ligne')) {
                let inputs = [
                    {name: 'date_creation', val: document.getElementById('date_creation').value},
                    {name: 'date_echeance', val: document.getElementById('date_echeance').value},
                    {name: 'idmodereglement', val: document.getElementById('selectReglement').value},
                    {name: 'filter_category', val: document.getElementById('selectCategorie').value},
                    {name: 'filter_type', val: document.getElementById('selectTypePrestation').value}
                ];

                inputs.forEach(item => {
                    let input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = item.name;
                    input.value = item.val;
                    this.appendChild(input);
                });
            }
        });
    });

    if(document.getElementById('selectCategorie').value !== "") {
        filterProduits();
    }
    if(document.getElementById('selectTypePrestation').value !== "") {
        filterPrestations();
    }

});
</script>
<div class="h-32"></div>
@endsection