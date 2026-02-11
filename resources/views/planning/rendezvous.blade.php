@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Planning des Rendez-vous') }}
    </h2>
@endsection

@section('content')
<div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">

    @if(session('error'))
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm relative flex items-start" role="alert">
            <i class="fas fa-exclamation-circle mt-1 mr-3"></i>
            <div class="flex-grow">
                <p class="font-bold">Erreur</p>
                <p>{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 focus:outline-none">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('mail_preview'))
        <div id="mail-preview-box" class="mb-8 bg-white border border-gray-300 rounded-xl shadow-md overflow-hidden transition-all duration-300">
            <div class="bg-gray-100 px-6 py-3 border-b border-gray-300 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-envelope-open-text text-indigo-600"></i>
                    <span class="font-bold text-gray-800 text-sm">Email envoyé</span>
                </div>
                <button onclick="document.getElementById('mail-preview-box').remove()" class="text-gray-400 hover:text-red-500 transition duration-150">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5 text-sm text-gray-800 font-mono bg-gray-50">
                <div class="mb-2"><span class="font-bold text-gray-600 w-20 inline-block">À :</span> <span class="text-blue-600">{{ session('mail_preview')['to'] }}</span></div>
                <div class="mb-4"><span class="font-bold text-gray-600 w-20 inline-block">Objet :</span> <span class="font-semibold">{{ session('mail_preview')['subject'] }}</span></div>
                <div class="whitespace-pre-line pl-4 border-l-2 border-indigo-200 text-gray-700">{{ session('mail_preview')['body'] }}</div>
            </div>
        </div>
    @endif

    @if(session('generated_factures') && count(session('generated_factures')) > 0)
        @php
            $urlsFactures = collect(session('generated_factures'))->map(function ($num) {
                return route('factures.show', $num);
            })->toArray();
        @endphp

        <div class="mb-6 bg-amber-50 border-l-4 border-amber-400 text-amber-800 p-4 rounded shadow-sm">
            <p class="font-semibold text-sm mb-2">
                {{ count(session('generated_factures')) }} facture(s) ont été générée(s) pour cette journée.
            </p>

            <button type="button"
                    id="ouvrir-toutes-factures"
                    data-urls='@json($urlsFactures)'
                    class="inline-flex items-center px-3 py-1.5 rounded-md bg-amber-500 text-white text-xs font-medium hover:bg-amber-600">
                <i class="fa-solid fa-up-right-from-square mr-2"></i>
                Ouvrir toutes les factures générées
            </button>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-xl p-6 mb-8 border border-gray-100">
        <form method="GET" action="{{ route('planning.rdv') }}" class="flex flex-col md:flex-row items-end gap-6 justify-between">
            
            <div class="w-full md:w-1/2">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                    <i class="far fa-calendar-alt mr-1"></i> Navigation & Date
                </h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('planning.rdv', ['date' => \Carbon\Carbon::parse($date)->subDay()->format('Y-m-d'), 'employe_id' => request('employe_id')]) }}" 
                       class="bg-white border border-gray-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 font-bold py-2 px-4 rounded-lg transition shadow-sm h-11 flex items-center">
                        <i class="fas fa-chevron-left"></i>
                    </a>

                    <div class="relative flex-grow">
                        <input type="date" name="date" id="date" value="{{ $date }}" 
                               class="w-full bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold py-2 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 cursor-pointer text-center h-11 shadow-inner"
                               onchange="this.form.submit()">
                    </div>

                    <a href="{{ route('planning.rdv', ['date' => \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d'), 'employe_id' => request('employe_id')]) }}" 
                       class="bg-white border border-gray-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 font-bold py-2 px-4 rounded-lg transition shadow-sm h-11 flex items-center">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="w-full md:w-1/3">
                <label for="employe_id" class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 block">
                    <i class="fas fa-filter mr-1"></i> Filtrer par intervenant
                </label>
                <div class="relative">
                    <select name="employe_id" id="employe_id" onchange="this.form.submit()" 
                            class="block w-full bg-white border border-gray-200 text-gray-700 py-2 pl-3 pr-10 rounded-lg focus:ring-2 focus:ring-indigo-500 shadow-sm font-medium appearance-none h-11 cursor-pointer hover:border-indigo-300 transition">
                        
                        <option value="">Tous les intervenants</option>
                        
                        @foreach($employes as $emp)
                            <option value="{{ $emp->idemploye }}" {{ request('employe_id') == $emp->idemploye ? 'selected' : '' }}>
                                {{ $emp->personne->prenompersonne }} {{ $emp->personne->nompersonne }}
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>
            
        </form>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gradient-to-r from-indigo-50 via-white to-white px-8 py-5 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <span class="text-indigo-600 text-3xl"><i class="far fa-calendar-alt"></i></span>
                {{ \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </h3>
            <div class="flex flex-col items-end gap-2">
                <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full border border-indigo-200">
                    {{ $aTraiterCount }} RDV À TRAITER — {{ $reservations->count() }} au total
                </span>

                @if($reservations->count() > 0)
                    <form action="{{ route('planning.facturer.jour') }}" method="POST">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">
                        <button type="submit"
                                class="inline-flex items-center px-3 py-1.5 rounded-md border border-amber-500 text-amber-700 text-xs font-medium hover:bg-amber-50">
                            <i class="fa-solid fa-file-invoice-dollar mr-2"></i>
                            Facturer tous les rendez-vous du jour
                        </button>
                    </form>
                @endif
            </div>

        </div>

        @if($reservations->count() > 0)
            <div class="divide-y divide-gray-100">
                @forelse($reservations as $rdv)
                    @foreach($rdv->reserver as $detail)
                    
                    @php
                        $clientId = $detail->idclient;
                        $factureDuJour = $facturesByClient[$clientId] ?? null;
                    @endphp

                    
                    <div class="group flex flex-col sm:flex-row items-stretch min-h-[6rem] transition-all duration-200 hover:bg-indigo-50/30">
                        
                        <div class="w-full sm:w-32 flex-shrink-0 flex items-center justify-center sm:justify-start px-8 py-4 text-gray-700">
                            <span class="text-2xl font-bold font-mono tracking-tight">
                                {{ substr($rdv->heurereservation, 0, 5) }}
                            </span>
                        </div>

                        <div class="flex-grow flex items-center px-6 py-4 border-l-0 sm:border-l border-l-4 border-indigo-500">
                            <div class="flex flex-col gap-2 w-full">
                                
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        {{ optional($detail->client)->personne->prenompersonne ?? '' }} 
                                        {{ optional($detail->client)->personne->nompersonne ?? 'Inconnu' }}
                                    </span>
                                    <span class="text-sm text-gray-500 flex items-center gap-1">
                                        <i class="fas fa-phone-alt text-xs"></i> {{ optional($detail->client)->telclient ?? '--' }}
                                    </span>
                                    <span class="bg-orange-100 text-orange-800 text-xs font-bold px-2 py-0.5 rounded-md border border-orange-200 flex items-center gap-1 ml-auto sm:ml-0">
                                        <i class="fas fa-paw"></i> Animal
                                    </span>
                                </div>

                                <div class="flex flex-wrap justify-between items-center mt-1">
                                    <span class="text-indigo-600 text-sm font-bold uppercase tracking-wide flex items-center gap-2">
                                        <i class="fas fa-cut"></i> 
                                        {{ optional($detail->prestation)->nomprestation ?? 'Prestation inconnue' }}
                                    </span>
                                    
                                    <div class="flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full border border-gray-200">
                                        @if($rdv->employe && $rdv->employe->personne)
                                            <div class="w-5 h-5 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs">
                                                {{ substr($rdv->employe->personne->prenompersonne, 0, 1) }}
                                            </div>
                                            <span class="text-xs font-medium text-gray-600">
                                                {{ $rdv->employe->personne->prenompersonne }} {{ $rdv->employe->personne->nompersonne }}
                                            </span>
                                        @else
                                            <span class="text-xs font-medium text-gray-400 italic">Non assigné</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="w-full sm:w-64 flex-shrink-0 flex flex-col justify-center gap-2 px-6 py-4 bg-gray-50/50 border-l border-gray-100">
                            
                            <div class="flex flex-col gap-1">
                                
                                <span class="text-xs font-bold px-2 py-1 rounded-md border
                                    @if($rdv->statut === 'VALIDE') bg-green-50 text-green-700 border-green-200
                                    @elseif($rdv->statut === 'ABSENT') bg-red-50 text-red-700 border-red-200
                                    @elseif(str_contains($rdv->statut, 'ANNUL')) bg-gray-100 text-gray-700 border-gray-200
                                    @else bg-indigo-50 text-indigo-700 border-indigo-200
                                    @endif
                                ">
                                    Statut RDV : {{ $rdv->statut }}
                                </span>

                                
                                @if($factureDuJour)
                                    <span class="text-xs font-bold px-2 py-1 rounded-md border
                                        @if($factureDuJour->statutpaiement === 'Payée') bg-green-50 text-green-700 border-green-200
                                        @elseif($factureDuJour->statutpaiement === 'Non payée') bg-amber-50 text-amber-700 border-amber-200
                                        @else bg-blue-50 text-blue-700 border-blue-200
                                        @endif
                                    ">
                                        Facture : {{ $factureDuJour->statutpaiement }} (N°{{ $factureDuJour->numfacture }})
                                    </span>
                                @else
                                    <span class="text-xs font-bold px-2 py-1 rounded-md border bg-gray-50 text-gray-700 border-gray-200">
                                        Facture : non générée
                                    </span>
                                @endif
                            </div>

                            
                            <form action="{{ route('planning.absent') }}" method="POST" onsubmit="return confirm('Le client est absent ? Une facture sera générée.');">
                                @csrf
                                <input type="hidden" name="idreservation" value="{{ $rdv->idreservation }}">
                                <input type="hidden" name="idclient" value="{{ $detail->idclient }}">
                                <input type="hidden" name="idprestation" value="{{ $detail->idprestation }}">
                                
                                <button type="submit" class="w-full bg-white hover:bg-yellow-50 text-yellow-600 border border-gray-200 hover:border-yellow-200 font-semibold py-2 px-4 rounded-lg text-sm transition-all shadow-sm flex items-center justify-center gap-2 group-hover:shadow">
                                    <i class="fas fa-user-times"></i> Client Absent
                                </button>
                            </form>

                            @php
                                $created = session('facture_created');
                            @endphp

                            @if($created && (int)$created['idreservation'] === (int)$rdv->idreservation)
                                <a class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-all shadow-sm"
                                   href="{{ route('factures.show', $created['numfacture']) }}">
                                    <i class="fa-solid fa-file-invoice"></i> Voir la facture
                                </a>

                                <div class="text-xs text-gray-600 mt-2 text-center">
                                    Frais : {{ $created['fraisPercent'] }}% — {{ $created['motif'] }} ({{ $created['montant'] }}€)
                                </div>
                            @endif

                            <form action="{{ route('planning.annuler') }}" method="POST" onsubmit="return confirm('Confirmer l\'absence de l\'intervenant ? Le RDV sera annulé et un mail envoyé.');">
                                @csrf
                                <input type="hidden" name="idreservation" value="{{ $rdv->idreservation }}">
                                <input type="hidden" name="idclient" value="{{ $detail->idclient }}">
                                
                                <button type="submit" class="w-full bg-white hover:bg-red-50 text-red-600 border border-gray-200 hover:border-red-200 font-semibold py-2 px-4 rounded-lg text-sm transition-all shadow-sm flex items-center justify-center gap-2">
                                    <i class="fas fa-ban"></i> Annuler RDV
                                </button>
                            </form>

                            
                            @if(!$factureDuJour && $rdv->statut === 'VALIDE')
                                <form action="{{ route('planning.facturer.rdv') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="idreservation" value="{{ $rdv->idreservation }}">
                                    <button type="submit"
                                            class="w-full sm:w-auto inline-flex items-center justify-center px-3 py-1.5 rounded-md border border-amber-500 text-amber-700 text-sm font-medium hover:bg-amber-50">
                                        <i class="fa-solid fa-file-invoice mr-1"></i>
                                        <span>Facturer ce rendez-vous</span>
                                    </button>
                                </form>
                            @elseif($factureDuJour)
                                <a href="{{ route('factures.show', $factureDuJour->numfacture) }}"
                                   class="w-full sm:w-auto inline-flex items-center justify-center px-3 py-1.5 rounded-md border border-blue-600 text-blue-700 text-sm font-medium hover:bg-blue-50">
                                    <i class="fa-solid fa-file-invoice mr-1"></i>
                                    <span>Voir la facture</span>
                                </a>
                            @endif

                        </div>
                    </div>
                    @endforeach
                @empty
                    <div class="flex flex-col items-center justify-center py-24 text-center bg-gray-50">
                        <div class="bg-white p-6 rounded-full shadow-sm mb-4">
                            <i class="fas fa-calendar-times text-5xl text-gray-300"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700">Aucun rendez-vous</h3>
                        <p class="text-gray-500 mt-2 max-w-sm">
                            Le planning est vide pour cette date, ou tous les rendez-vous ont été traités.
                        </p>
                    </div>
                @endforelse
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-24 text-center bg-gray-50">
                <div class="bg-white p-6 rounded-full shadow-sm mb-4">
                    <i class="fas fa-coffee text-5xl text-gray-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700">Aucun rendez-vous à traiter</h3>
                <p class="text-gray-500 mt-2 max-w-sm">
                    Profitez-en pour vous reposer ! ☕
                </p>
            </div>
        @endif
    </div>
</div>

<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function () {
        const bouton = document.getElementById('ouvrir-toutes-factures');
        if (!bouton) return;

        let urls = [];
        try {
            urls = JSON.parse(bouton.dataset.urls || '[]');
        } catch (e) {
            urls = [];
        }

        bouton.addEventListener('click', function () {
            if (!urls.length) return;
            urls.forEach(function (url) {
                window.open(url, '_blank');
            });
        });
    });
</script>
@endsection