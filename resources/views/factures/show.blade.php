@extends('layouts.app')

@section('content')



@php
    // 1. Calcul du Total Théorique (Prix Catalogue sans réduction)
    $totalTheoriqueTTC = 0;

    // Pour les Produits
    foreach($facture->achats as $achat) {
        // On récupère le prix original du produit (s'il existe encore), sinon on prend le prix payé
        $prixOriginalHT = $achat->produit ? $achat->produit->prixht : $achat->prixht;
        $taxe = $achat->taxeapplicable ?? 20;
        $totalTheoriqueTTC += $prixOriginalHT * $achat->quantiteachetee * (1 + $taxe/100);
    }

    // Pour les Prestations
    foreach($facture->prestation as $presta) {
        $qte = $presta->pivot->quantitereserver ?? 1;
        // On prend le prix standard de la prestation
        $prixOriginalHT = $presta->prixht; 
        $taxe = $presta->taxeapplicable ?? 20;
        $totalTheoriqueTTC += $prixOriginalHT * $qte * (1 + $taxe/100);
    }

    // 2. Calcul de la différence
    // On compare le théorique avec le montant total réellement enregistré
    $montantRemise = $totalTheoriqueTTC - $facture->montanttotal;
    
    // On considère qu'il y a une remise si la différence est supérieure à 1 centime
    $hasRemise = $montantRemise > 0.01;

    // 3. Essayer de deviner le pourcentage (pour l'affichage)
    $pourcentageApparent = 0;
    if ($totalTheoriqueTTC > 0) {
        $pourcentageApparent = ($montantRemise / $totalTheoriqueTTC) * 100;
    }
@endphp

<div class="max-w-4xl mx-auto bg-white p-8 shadow-lg rounded-lg relative">

    <div class="mb-6 no-print">
        <a href="{{ url()->previous() == url()->current() ? route('factures.index') : url()->previous() }}" 
           class="text-gray-400 hover:text-indigo-600 transition duration-150 flex items-center font-semibold">
            <i class="fas fa-arrow-left mr-2"></i> Retour
        </a>
    </div>

        <div class="absolute top-0 right-0 p-4">
        @if($facture->statutpaiement === 'En attente')
            <span class="text-4xl font-black text-gray-200 tracking-widest border-4 border-gray-200 px-4 py-2 transform rotate-12 inline-block">
                BROUILLON
            </span>
        @elseif($facture->statutpaiement === 'Non payée')
            <span class="text-4xl font-black text-yellow-200 tracking-widest border-4 border-yellow-200 px-4 py-2 transform -rotate-6 inline-block">
                NON PAYÉE
            </span>
        @elseif($facture->statutpaiement === 'Payé')
            <span class="text-4xl font-black text-green-200 tracking-widest border-4 border-green-200 px-4 py-2 transform -rotate-12 inline-block">
                PAYÉE
            </span>
            @elseif($facture->statutpaiement === 'Annulée')
            <span class="text-4xl font-black text-red-300 tracking-widest border-4 border-red-300 px-4 py-2 transform rotate-6 inline-block opacity-50">
                ANNULÉE
            </span>
        @endif
    </div>

    <div class="flex justify-between items-start mb-8">
        <div>
            
            @if(isset($logoPath) && $logoPath)
                <img src="{{ $logoPath }}" alt="{{ $pro->nometablissement }}" class="h-24 mb-4 object-contain max-w-xs">
            @else
                <h1 class="text-2xl font-bold text-indigo-600">{{ $pro->nometablissement }}</h1>
            @endif
            

            <p class="text-gray-600">{{ $pro->adresserue }}</p>
            <p class="text-gray-600">{{ $pro->adressecp }} {{ $pro->adresseville }}</p>
            <p class="text-gray-600">Tél: {{ $pro->telpro }}</p>
        </div>
        <div class="text-right">
            <h2 class="text-xl font-bold text-gray-700">FACTURE N° {{ $facture->numfacture }}</h2>
            <p class="text-gray-600">Date de la facture : {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}</p>
            <p class="text-gray-600">Date du rendez-vous : {{ \Carbon\Carbon::parse($facture->dateecheance)->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="mb-8 border-b pb-4">
        <h3 class="text-gray-500 text-sm uppercase font-bold">Facturé à :</h3>
        <p class="text-lg font-bold">{{ $facture->client->personne->civilite ?? '' }} {{ $facture->client->personne->prenompersonne }} {{ $facture->client->personne->nompersonne }}</p>
        <p class="text-gray-600">{{ $facture->client->adresserue }}</p>
        <p class="text-gray-600">{{ $facture->client->adressecp }} {{ $facture->client->adresseville }}</p>
    </div>

    <table class="w-full mb-8">
        <thead>
            <tr class="border-b-2 border-gray-200">
                <th class="text-left py-2 text-gray-600">Description</th>
                <th class="text-center py-2 text-gray-600">Qté</th>
                <th class="text-right py-2 text-gray-600">Prix HT</th>
                <th class="text-right py-2 text-gray-600">Total HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facture->achats as $achat)
            <tr class="border-b border-gray-100">
                <td class="py-2">{{ $achat->produit->nomproduit }}</td>
                <td class="text-center">{{ $achat->quantiteachetee }}</td>
                <td class="text-right">{{ number_format($achat->prixht, 2) }} €</td>
                <td class="text-right">{{ number_format($achat->prixht * $achat->quantiteachetee, 2) }} €</td>
            </tr>
            @endforeach

            @foreach($facture->prestation as $presta)
            <tr class="border-b border-gray-100">
                <td class="py-2">{{ $presta->nomprestation }}</td>
                <td class="text-center">{{ $presta->pivot->quantitereserver ?? 1 }}</td>
                <td class="text-right">{{ number_format($presta->prixht, 2) }} €</td>
                <td class="text-right">{{ number_format($presta->prixht * ($presta->pivot->quantitereserver ?? 1), 2) }} €</td>
            </tr>
            @endforeach
            
            @if($deductionSolde > 0.01)
            <tr class="border-b border-indigo-100 bg-indigo-50 text-indigo-800">
                <td class="py-2 font-semibold">
                    <i class="fas fa-coins mr-2"></i> Déduction Solde Client
                </td>
                <td class="text-center">1</td>
                
                <td class="text-right">-{{ number_format($deductionSolde, 2) }} €</td>
                <td class="text-right font-bold">-{{ number_format($deductionSolde, 2) }} €</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="flex justify-end">
        <div class="w-1/2">
            @if(!is_null($fraisPercent ?? null))
                <div class="flex justify-between py-1 border-b text-sm text-gray-600">
                    <span>Montant de base (TTC)</span>
                    <span>{{ number_format($montantBase, 2, ',', ' ') }} €</span>
                </div>
            
                <div class="flex justify-between py-1 border-b text-sm text-gray-600">
                    <span>Frais d’annulation</span>
                    <span>{{ number_format($fraisPercent, 2, ',', ' ') }} %</span>
                </div>
            
                @if(!empty($motif ?? null))
                    <div class="flex justify-between py-1 border-b text-sm text-gray-600">
                        <span>Motif</span>
                        <span>{{ $motif }}</span>
                    </div>
                @endif
            @endif

            @if($hasRemise)
                <div class="flex justify-between py-1 border-b border-green-200 bg-green-50 text-green-700 px-2 rounded mt-1">
                    <span>
                        <i class="fas fa-tags mr-2"></i> 
                        Code Promo appliqué
                        
                        @if(abs(round($pourcentageApparent) - $pourcentageApparent) < 0.1)
                            ({{ round($pourcentageApparent) }}%)
                        @endif
                    </span>
                    <span class="font-bold">- {{ number_format($montantRemise, 2) }} €</span>
                </div>
            @endif
            <div class="flex justify-between py-1 border-b text-gray-700">
                <span>Total HT</span>
                <span>{{ number_format($facture->montanttotal / 1.20, 2) }} €</span>
            </div>
            <div class="flex justify-between py-1 border-b text-gray-700">
                <span>TVA (20%)</span>
                <span>{{ number_format($facture->montanttotal - ($facture->montanttotal / 1.20), 2) }} €</span>
            </div>
            <div class="flex justify-between py-2 text-xl font-bold text-indigo-600">
                <span>Total TTC</span>
                <span>{{ number_format($facture->montanttotal, 2) }} €</span>
            </div>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap justify-end items-center gap-4 no-print">

        @if($facture->statutpaiement != 'Payé' && $facture->statutpaiement != 'Annulée')
            <form action="{{ route('factures.payer', $facture->numfacture) }}" method="POST" class="flex flex-col items-end gap-2">
                @csrf
                
                @if($facture->client->solde > 0)
                    <div class="bg-indigo-50 border border-indigo-100 rounded px-3 py-2 text-sm text-indigo-800 flex items-center">
                        <input type="checkbox" name="use_solde" id="use_solde" value="1" class="mr-2 rounded text-indigo-600 focus:ring-indigo-500">
                        <label for="use_solde" class="font-semibold cursor-pointer select-none">
                            Utiliser le solde ({{ number_format($facture->client->solde, 2) }} €)
                        </label>
                    </div>
                @endif

                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow inline-flex items-center transition">
                    <i class="fas fa-credit-card mr-2"></i> Encaisser le paiement
                </button>
            </form>
        @endif

        @if($facture->statutpaiement != 'Annulée' && $facture->statutpaiement == 'Payé')
            <form action="{{ route('factures.annuler', $facture->numfacture) }}" method="POST" onsubmit="return confirm('Attention : Annuler cette facture va créditer le montant sur le solde du client. Continuer ?');">
                @csrf
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded shadow inline-flex items-center transition">
                    <i class="fas fa-undo-alt mr-2"></i> Annuler (Créer un Avoir)
                </button>
            </form>
        @endif

        <a href="{{ route('factures.pdf', $facture->numfacture) }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded shadow inline-flex items-center transition" target="_blank">
            <i class="fas fa-file-pdf mr-2"></i> Télécharger PDF
        </a>
        
        <a href="{{ route('clients.show', $facture->idclient) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded shadow inline-flex items-center transition">
            <i class="fas fa-user mr-2"></i> Voir Client concerné
        </a>

    </div>
@endsection