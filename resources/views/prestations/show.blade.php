@extends('layouts.app')

@section('header', 'Détail de la prestation')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            {{ $prestation->nomprestation }}
        </h2>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="font-semibold text-gray-600">Catégorie</dt>
                <dd class="text-gray-800">
                    {{ optional($prestation->sousCategorie)->nomsouscategorie ?? '—' }}
                </dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-600">Type</dt>
                <dd class="text-gray-800">
                    {{ optional($prestation->type)->tpeprestation ?? '—' }}
                </dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-600">Durée</dt>
                <dd class="text-gray-800">
                    {{ $prestation->dureeenminute }} min
                </dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-600">Prix HT / TTC</dt>
                <dd class="text-gray-800">
                    {{ number_format($prestation->prixht, 2, ',', ' ') }} € HT
                    @if(!is_null($prestation->taxeapplicable))
                        ({{ number_format($prestation->prix_ttc, 2, ',', ' ') }} € TTC)
                    @endif
                </dd>
            </div>
            
            <div>
                <dt class="font-semibold text-gray-600">Taille Animal</dt>
                <dd class="text-gray-800">
                    {{ $prestation->tailleanimal ?? 'Non spécifié' }}
                </dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-600">Longueur Poils</dt>
                <dd class="text-gray-800">
                    {{ $prestation->taillepoils ?? 'Non spécifié' }}
                </dd>
            </div>

            <div>
                <dt class="font-semibold text-gray-600">Espèces concernées</dt>
                <dd class="text-gray-800">
                    @if($prestation->especes->isEmpty())
                        —
                    @else
                        {{ $prestation->especes->pluck('espece')->join(', ') }}
                    @endif
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('prestations.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
                ← Retour au catalogue
            </a>

            <a href="{{ route('prestations.edit', $prestation->idprestation) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                Modifier cette prestation
            </a>
        </div>
    </div>

    <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                Rendez-vous liés à cette prestation
            </h3>
            <span class="text-sm text-gray-500">
                {{ $reservations->count() }} rendez-vous
            </span>
        </div>

        @if($reservations->isEmpty())
            <p class="text-sm text-gray-500">
                Aucun rendez-vous n’est encore planifié pour cette prestation.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-gray-600">
                            <th class="px-4 py-2">Date</th>
                            <th class="px-4 py-2">Heure</th>
                            <th class="px-4 py-2">Client</th>
                            <th class="px-4 py-2">Employé</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($reservations as $resa)
                            <tr>
                                <td class="px-4 py-2">
                                    {{ \Carbon\Carbon::parse($resa->datereservation)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ substr($resa->heurereservation, 0, 5) }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $resa->prenom_client }} {{ strtoupper($resa->nom_client) }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $resa->prenom_employe }} {{ strtoupper($resa->nom_employe) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection