@extends($isSecretaire ? 'layouts.secretaire' : 'layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">

    @if($errors->any() && !old('heure_resa'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex items-start" role="alert">
            <i class="fas fa-exclamation-circle mt-1 mr-3"></i>
            <div>
                <p class="font-bold">Attention</p>
                <p>{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-xl p-6 mb-8 border border-gray-100">
        <form action="{{ $isSecretaire ? route('secretaire.agenda') : route('pro.agenda.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-4">
                <label for="employe_id" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                    Agenda de
                </label>
                <div class="relative">
                    <select name="employe_id" id="employe_id" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-sm cursor-pointer">
                        @forelse($employes as $emp)
                            <option value="{{ $emp->idemploye }}" {{ isset($selectedEmploye) && $selectedEmploye->idemploye == $emp->idemploye ? 'selected' : '' }}>
                                {{ $emp->personne->prenompersonne }} {{ $emp->personne->nompersonne }}
                            </option>
                        @empty
                            <option value="">Aucun employé disponible</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="md:col-span-5 flex items-end gap-2">
                @php
                    $prevDay = \Carbon\Carbon::parse($dateStr)->subDay()->format('Y-m-d');
                    $nextDay = \Carbon\Carbon::parse($dateStr)->addDay()->format('Y-m-d');
                @endphp

                <a href="{{ request()->fullUrlWithQuery(['date' => $prevDay]) }}" class="bg-white border border-gray-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 font-bold py-3 px-5 rounded-lg transition shadow-sm" title="Jour précédent">
                    <i class="fas fa-chevron-left"></i>
                </a>

                <div class="flex-grow">
                    <label for="date" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                        Date affichée
                    </label>
                    <input type="date" name="date" id="date" value="{{ $dateStr }}" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 py-3 px-4 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm font-medium cursor-pointer">
                </div>

                <a href="{{ request()->fullUrlWithQuery(['date' => $nextDay]) }}" class="bg-white border border-gray-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 font-bold py-3 px-5 rounded-lg transition shadow-sm" title="Jour suivant">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>

            <div class="md:col-span-3">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-all transform hover:-translate-y-0.5">
                    <i class="fas fa-sync-alt mr-2"></i> Actualiser
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gradient-to-r from-indigo-50 via-white to-white px-8 py-5 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <span class="text-indigo-600 text-3xl"><i class="far fa-calendar-alt"></i></span>
                {{ \Carbon\Carbon::parse($dateStr)->locale('fr')->isoFormat('dddd D MMMM') }}
            </h3>
            
            @if($selectedEmploye && $selectedEmploye->personne)
                <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-full border border-gray-200 shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                        {{ substr($selectedEmploye->personne->prenompersonne, 0, 1) }}
                    </div>
                    <span class="text-sm font-medium text-gray-600">
                        {{ $selectedEmploye->personne->prenompersonne }} {{ $selectedEmploye->personne->nompersonne }}
                    </span>
                </div>
            @endif
        </div>

        @if(isset($selectedEmploye) && count($creneauxDuJour) > 0)
            <div class="divide-y divide-gray-100">
                @foreach($creneauxDuJour as $creneau)
                    @php
                        $bgClass = '';
                        $borderClass = '';
                        $textClass = '';
                        
                        if ($creneau['etat'] == 'libre') {
                            $bgClass = 'hover:bg-indigo-50/30';
                            $textClass = 'text-gray-700';
                        } elseif ($creneau['etat'] == 'absent') {
                            $bgClass = 'bg-red-50';
                            $borderClass = 'border-l-4 border-red-500';
                            $textClass = 'text-red-800';
                        } elseif ($creneau['etat'] == 'annule') {
                            $bgClass = 'bg-gray-100';
                            $borderClass = 'border-l-4 border-gray-400';
                            $textClass = 'text-gray-500 line-through'; 
                        } else {
                            $bgClass = 'bg-indigo-50/10';
                            $borderClass = 'border-l-4 border-indigo-500';
                            $textClass = 'text-indigo-900';
                        }
                    @endphp

                    <div class="group flex flex-col sm:flex-row items-stretch min-h-[5.5rem] transition-all duration-200 {{ $bgClass }}">
                        
                        <div class="w-full sm:w-32 flex-shrink-0 flex items-center justify-center sm:justify-start px-8 py-4 {{ $textClass }}">
                            <span class="text-2xl font-bold font-mono tracking-tight">
                                {{ \Carbon\Carbon::parse($creneau['heure_debut'])->format('H:i') }}
                            </span>
                        </div>

                        <div class="flex-grow flex items-center px-6 py-3 border-l-0 sm:border-l border-gray-100 {{ $borderClass }}">
                            @if($creneau['etat'] == 'libre')
                                <div class="flex items-center gap-3">
                                    <span class="flex h-3 w-3">
                                        <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-green-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                    </span>
                                    <span class="text-green-700 font-medium text-sm bg-green-50 px-3 py-1 rounded-full border border-green-100">
                                        Disponible
                                    </span>
                                </div>
                            @elseif($creneau['etat'] == 'absent')
                                <div class="w-full pl-3">
                                    @if($creneau['is_start'] ?? false)
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-red-700 text-lg flex items-center gap-2">
                                                 <i class="fas fa-user-times"></i> CLIENT ABSENT
                                            </span>
                                            <span class="text-red-600 text-sm">
                                                {{ $creneau['info_client'] }} - {{ $creneau['info_prest'] }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="h-full"></div>
                                    @endif
                                </div>
                            @elseif($creneau['etat'] == 'annule')
                                <div class="w-full pl-3">
                                    @if($creneau['is_start'] ?? false)
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-gray-500 text-lg flex items-center gap-2">
                                                 <i class="fas fa-ban"></i> RDV ANNULÉ
                                            </span>
                                            <span class="text-gray-400 text-sm">
                                                {{ $creneau['info_client'] }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="h-full"></div>
                                    @endif
                                </div>
                            @else
                                <div class="w-full pl-3">
                                    @if($creneau['is_start'] ?? false)
                                        <div class="flex flex-col gap-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                                    <i class="fas fa-user-circle text-gray-400"></i> {{ $creneau['info_client'] }}
                                                </span>
                                                @if($creneau['info_animal'])
                                                    <span class="bg-orange-100 text-orange-800 text-sm font-bold px-2 py-0.5 rounded-md border border-orange-200 flex items-center gap-1">
                                                        <i class="fas fa-paw"></i> {{ $creneau['info_animal'] }}
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="text-indigo-600 text-sm font-bold uppercase tracking-wide flex items-center gap-2">
                                                <i class="fas fa-cut"></i> {{ $creneau['info_prest'] }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="h-full"></div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="w-full sm:w-48 flex-shrink-0 flex items-center justify-center sm:justify-end px-8 py-3">
                            @if($creneau['etat'] == 'libre')
                                <button type="button" onclick="openReservationModal('{{ $creneau['heure_debut'] }}')" class="w-full sm:w-auto bg-indigo-600 text-white hover:bg-indigo-700 font-bold py-2.5 px-5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <i class="fas fa-plus-circle"></i> Réserver
                                </button>
                            @elseif($creneau['etat'] == 'absent')
                                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500" title="Client Absent">
                                    <i class="fas fa-user-times"></i>
                                </div>
                            @elseif($creneau['etat'] == 'annule')
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500" title="Annulé">
                                    <i class="fas fa-ban"></i>
                                </div>
                            @else
                                @if($creneau['is_start'] ?? false)
                                    @if(isset($creneau['paiement']) && ($creneau['paiement'] === 'Payé' || $creneau['paiement'] === 'Réglée'))
                                        <span class="inline-flex items-center justify-center px-4 py-2 bg-green-100 border border-green-200 rounded-lg text-green-700 font-bold text-sm select-none cursor-not-allowed shadow-sm">
                                            <i class="fas fa-check-circle mr-2"></i> Payé
                                        </span>
                                    @else
                                        <button type="button" onclick="openModificationModal({{ json_encode($creneau) }})" class="w-full sm:w-auto bg-orange-600 text-white hover:bg-orange-700 font-bold py-2.5 px-5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2 whitespace-nowrap">
                                            <i class="fas fa-edit"></i> Modif RDV
                                        </button>
                                    @endif
                                @else
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-400" title="Validé">
                                        <i class="fas fa-check"></i>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-24 text-center bg-gray-50">
                <div class="bg-white p-6 rounded-full shadow-sm mb-4">
                    <i class="fas fa-coffee text-5xl text-gray-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700">Aucune disponibilité</h3>
                <p class="text-gray-500 mt-2 max-w-sm">
                    @if(empty($employes))
                        Vous devez créer un employé pour voir le planning.
                    @else
                        Journée passée ou non travaillée.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

@if(isset($selectedEmploye))
<div id="modalBackdrop" class="fixed inset-0 bg-gray-900/70 backdrop-blur-sm hidden z-40 transition-opacity duration-300" onclick="closeModal()"></div>

<div id="reservationModal" class="fixed inset-0 hidden z-50 flex items-center justify-center p-4 sm:p-6">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl h-[90vh] flex flex-col overflow-hidden animate-fade-in-up">
        
        <div class="bg-indigo-700 px-8 py-5 flex justify-between items-center shrink-0">
            <div class="text-white">
                <h3 class="text-2xl font-bold flex items-center gap-3">
                    <i class="far fa-calendar-check"></i> 
                    <span id="modalTitle">Nouvelle Réservation</span>
                </h3>
                <p class="text-indigo-200 text-sm mt-1">
                    <i class="fas fa-clock mr-1"></i> 
                    <span id="modalDisplayDate" class="font-medium"></span> à <span id="modalDisplayHeure" class="font-bold text-white text-lg"></span>
                    avec {{ $selectedEmploye->personne->prenompersonne }}
                </p>
            </div>
            <button onclick="closeModal()" class="text-white/60 hover:text-white bg-white/10 hover:bg-white/20 rounded-full w-10 h-10 flex items-center justify-center transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        @if($errors->any())
            <div class="mx-6 mt-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm flex items-start shrink-0">
                <i class="fas fa-exclamation-triangle mt-1 mr-3 text-red-600"></i>
                <div>
                    <p class="font-bold text-red-800">Impossible de réserver</p>
                    <p class="text-sm text-red-700">{{ $errors->first() }}</p>
                </div>
            </div>
        @endif

        <form action="{{ $isSecretaire ? route('secretaire.agenda.store') : route('pro.agenda.store') }}" method="POST" id="resaForm" class="flex flex-col md:flex-row flex-grow overflow-hidden">
            @csrf
            <input type="hidden" name="_method" id="inputMethod" value="POST">
            <input type="hidden" name="idreservation" id="inputResaId">
            <input type="hidden" name="employe_id" value="{{ $selectedEmploye->idemploye }}">
            <input type="hidden" name="date_resa" value="{{ $dateStr }}">
            <input type="hidden" name="heure_resa" id="inputHeureResa">
            
            <input type="hidden" name="client_id" id="selected_client_id" required>
            
            <div id="prestationsInputsContainer">
            </div>

            <div class="w-full md:w-1/2 flex flex-col border-r border-gray-200 bg-gray-50/50">
                <div id="divStatut" class="p-5 border-b border-gray-200 bg-white hidden">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                        Statut du rendez-vous
                    </label>
                    <select name="statut" id="inputStatut" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3 bg-gray-50">
                        <option value="VALIDE">Confirmé</option>
                        <option value="ANNULE">Annulé</option>
                        <option value="ABSENT">Client Absent</option>
                    </select>
                </div>

                <div class="p-5 border-b border-gray-200 bg-white">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                        1. Rechercher un Client
                    </label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                        <input type="text" id="searchClientInput" onkeyup="filterClients()" 
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                            placeholder="Nom, prénom, téléphone..." autocomplete="off">
                    </div>
                </div>

                <div class="flex-grow overflow-y-auto p-2 space-y-2" id="clientListContainer">
                    @foreach($clients as $cli)
                        <div class="client-item p-4 rounded-lg border border-gray-200 bg-white hover:border-indigo-300 hover:shadow-md cursor-pointer transition-all group"
                             id="client-item-{{ $cli->idclient }}"
                             onclick="selectClient('{{ $cli->idclient }}', '{{ addslashes($cli->personne->nompersonne) }} {{ addslashes($cli->personne->prenompersonne) }}', this)"
                             data-search="{{ strtolower($cli->personne->nompersonne . ' ' . $cli->personne->prenompersonne . ' ' . $cli->telclient) }}"
                             data-client-name="{{ $cli->personne->nompersonne }} {{ $cli->personne->prenompersonne }}">
                            
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold text-gray-800 group-hover:text-indigo-700">
                                        {{ $cli->personne->nompersonne }} {{ $cli->personne->prenompersonne }}
                                    </h4>
                                    <p class="text-sm text-gray-500">
                                        <i class="fas fa-phone-alt text-xs mr-1 opacity-50"></i> {{ $cli->telclient ?? 'Pas de numéro' }}
                                    </p>
                                </div>
                                <div class="check-icon hidden text-indigo-600 bg-indigo-50 rounded-full w-8 h-8 flex items-center justify-center">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div id="noClientFound" class="hidden p-8 text-center text-gray-400">
                        Aucun client trouvé.
                    </div>
                </div>
            </div>

            <div class="w-full md:w-1/2 flex flex-col bg-white">
                
                <div id="animalSection" class="p-5 border-b border-gray-200 opacity-50 pointer-events-none transition-all duration-300">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                        2. Choisir l'Animal
                    </label>
                    <select name="animal_id" id="animalSelect" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-3 bg-gray-50">
                        <option value="">-- Sélectionnez un client d'abord --</option>
                    </select>
                </div>

                <div class="flex-grow flex flex-col overflow-hidden">
                    <div class="p-5 pb-2">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide">
                                3. Choisir les Prestations (Multi-séléction)
                            </label>
                            <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full font-bold" id="countServices">0 séléctionné(s)</span>
                        </div>
                        <div class="relative">
                            <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                            <input type="text" id="searchPrestInput" onkeyup="filterPrestations()" 
                                class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                placeholder="Rechercher un soin..." autocomplete="off">
                        </div>
                    </div>

                    <div class="flex-grow overflow-y-auto p-2 space-y-2 pb-20" id="prestListContainer">
                        @foreach($prestations as $p)
                            <div class="prest-item p-3 rounded-lg border border-gray-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/30 cursor-pointer transition-all group"
                                 id="prest-item-{{ $p->idprestation }}"
                                 onclick="togglePrestation('{{ $p->idprestation }}', '{{ addslashes($p->nomprestation) }}', '{{ $p->prixht }}', '{{ $p->dureeenminute }}', this)"
                                 data-search="{{ strtolower($p->nomprestation) }}"
                                 data-price="{{ $p->prixht }}"
                                 data-duration="{{ $p->dureeenminute }}"
                                 data-name="{{ $p->nomprestation }}">
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-sm group-hover:text-indigo-700">
                                            {{ $p->nomprestation }}
                                        </h4>
                                        <div class="flex gap-3 mt-1 text-xs text-gray-500">
                                            <span class="bg-gray-100 px-2 py-0.5 rounded"><i class="far fa-clock"></i> {{ $p->dureeenminute }} min</span>
                                            <span class="font-bold text-gray-700">{{ $p->prixht }} € HT</span>
                                        </div>
                                    </div>
                                    <div class="prest-check hidden text-indigo-600">
                                        <i class="fas fa-check-circle text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div id="noPrestFound" class="hidden p-6 text-center text-gray-400 text-sm">
                            Aucune prestation trouvée.
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-200 bg-gray-50 flex justify-between items-center shrink-0">
                    <div class="text-sm">
                        <p class="text-gray-500">Total estimé :</p>
                        <p class="text-xl font-bold text-indigo-700" id="resumePrix">0.00 €</p>
                        <p class="text-xs text-gray-500 font-medium" id="resumeDuree"></p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" onclick="closeModal()" class="px-5 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-100 transition">
                            Annuler
                        </button>
                        <button type="submit" id="btnConfirm" disabled class="px-8 py-3 bg-gray-300 text-white font-bold rounded-xl shadow-sm transition-all cursor-not-allowed">
                            Confirmer
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
<script nonce="{{ $cspNonce }}">
    const displayDate = "{{ \Carbon\Carbon::parse($dateStr)->format('d/m/Y') }}";
    const storeRoute = "{{ $isSecretaire ? route('secretaire.agenda.store') : route('pro.agenda.store') }}";
    const updateRoute = "{{ $isSecretaire ? route('secretaire.agenda.update') : route('pro.agenda.update') }}";
    
    let selectedPrestations = new Map();

    function updateSubmitButton() {
        const client = document.getElementById('selected_client_id').value;
        const btn = document.getElementById('btnConfirm');

        if(client && selectedPrestations.size > 0) {
            btn.disabled = false;
            btn.classList.remove('bg-gray-300', 'cursor-not-allowed');
            btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'hover:shadow-lg', 'transform', 'hover:-translate-y-0.5');
        } else {
            btn.disabled = true;
            btn.classList.add('bg-gray-300', 'cursor-not-allowed');
            btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'hover:shadow-lg', 'transform', 'hover:-translate-y-0.5');
        }
    }


    function resetSelection() {
        document.getElementById('searchClientInput').value = '';
        document.getElementById('searchPrestInput').value = '';
        document.getElementById('selected_client_id').value = '';
        
        selectedPrestations.clear();
        updateHiddenPrestationsInputs();

        document.querySelectorAll('.client-item').forEach(el => {
            el.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            el.querySelector('.check-icon').classList.add('hidden');
            el.classList.remove('hidden'); 
        });

        document.querySelectorAll('.prest-item').forEach(el => {
            el.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-1', 'ring-indigo-300');
            el.querySelector('.prest-check').classList.add('hidden');
            el.classList.remove('hidden'); 
        });

        document.getElementById('animalSelect').innerHTML = '<option value="">-- Sélectionnez un client d\'abord --</option>';
        document.getElementById('animalSection').classList.add('opacity-50', 'pointer-events-none');
        document.getElementById('resumePrix').innerText = "0.00 €";
        document.getElementById('resumeDuree').innerText = "";
        document.getElementById('countServices').innerText = "0 séléctionné(s)";
        
        updateSubmitButton();
    }

    function resetFormForCreation() {
        document.getElementById('inputResaId').value = '';
        document.getElementById('inputMethod').value = 'POST';
        document.getElementById('resaForm').action = storeRoute;
        document.getElementById('modalTitle').innerText = 'Nouvelle Réservation';
        document.getElementById('btnConfirm').innerText = 'Confirmer';
        // Hide status field for creation
        document.getElementById('divStatut').classList.add('hidden');
        resetSelection();
    }

    function closeModal() {
        document.getElementById('modalBackdrop').classList.add('hidden');
        document.getElementById('reservationModal').classList.add('hidden');
        resetFormForCreation();
    }

    function openReservationModal(heure) {
        resetFormForCreation();
        document.getElementById('inputHeureResa').value = heure;
        document.getElementById('modalDisplayHeure').innerText = heure.substring(0, 5);
        document.getElementById('modalDisplayDate').innerText = displayDate;
        
        document.getElementById('modalBackdrop').classList.remove('hidden');
        document.getElementById('reservationModal').classList.remove('hidden');
    }
    
    function openModificationModal(creneau) {
        resetSelection();

        document.getElementById('modalTitle').innerText = 'Modifier Réservation N°' + creneau.idreservation;
        document.getElementById('btnConfirm').innerText = 'Sauvegarder';
        document.getElementById('inputResaId').value = creneau.idreservation;
        document.getElementById('inputMethod').value = 'PUT';
        document.getElementById('resaForm').action = updateRoute;
        
        // Afficher le champ statut et sélectionner la valeur actuelle
        document.getElementById('divStatut').classList.remove('hidden');
        document.getElementById('inputStatut').value = creneau.statut || 'VALIDE';
        
        document.getElementById('inputHeureResa').value = creneau.heure_debut;
        document.getElementById('modalDisplayHeure').innerText = creneau.heure_debut.substring(0, 5);
        document.getElementById('modalDisplayDate').innerText = displayDate;
        
        document.getElementById('selected_client_id').value = creneau.idclient;
        let clientEl = document.getElementById('client-item-' + creneau.idclient);
        if(clientEl) {
            document.querySelectorAll('.client-item').forEach(el => {
                el.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
                el.querySelector('.check-icon').classList.add('hidden');
            });
            clientEl.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            clientEl.querySelector('.check-icon').classList.remove('hidden');
            clientEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        fetchAnimaux(creneau.idclient, creneau.idanimal);
        
        // Pré-sélection des prestations (Multi)
        if (creneau.prestation_ids && Array.isArray(creneau.prestation_ids)) {
            creneau.prestation_ids.forEach(id => {
                let pEl = document.getElementById('prest-item-' + id);
                if (pEl) {
                    togglePrestation(
                        String(id), 
                        pEl.getAttribute('data-name'), 
                        pEl.getAttribute('data-price'), 
                        pEl.getAttribute('data-duration'), 
                        pEl
                    );
                    pEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        }
        
        document.getElementById('modalBackdrop').classList.remove('hidden');
        document.getElementById('reservationModal').classList.remove('hidden');
        
        updateSubmitButton();
    }

    function filterClients() {
        let input = document.getElementById('searchClientInput').value.toLowerCase();
        let items = document.querySelectorAll('.client-item');
        let visibleCount = 0;

        items.forEach(item => {
            if(item.getAttribute('data-search').includes(input)) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        const noResult = document.getElementById('noClientFound');
        visibleCount === 0 ? noResult.classList.remove('hidden') : noResult.classList.add('hidden');
    }

    function selectClient(id, name, element) {
        document.getElementById('selected_client_id').value = id;
        document.querySelectorAll('.client-item').forEach(el => {
            el.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            el.querySelector('.check-icon').classList.add('hidden');
        });
        if(element) {
            element.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            element.querySelector('.check-icon').classList.remove('hidden');
        }
        fetchAnimaux(id, null);
        updateSubmitButton();
    }

    function fetchAnimaux(clientId, preselectedAnimalId) {
        const select = document.getElementById('animalSelect');
        const section = document.getElementById('animalSection');

        select.innerHTML = '<option>Chargement...</option>';
        
        let baseUrl = "{{ request()->is('secretaire*') ? '/secretaire/agenda/client/' : '/pro/agenda/client/' }}";
        fetch(baseUrl + clientId + '/animaux')
            .then(res => res.json())
            .then(data => {
                select.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(a => {
                        let opt = document.createElement('option');
                        opt.value = a.idanimal;
                        opt.text = a.nomanimal;
                        
                        if(preselectedAnimalId && a.idanimal == preselectedAnimalId) {
                            opt.selected = true; 
                        } else if (!preselectedAnimalId && data.length === 1) {
                            opt.selected = true;
                        }

                        select.appendChild(opt);
                    });
                } else {
                    select.innerHTML = '<option value="">Aucun animal trouvé</option>';
                }
                section.classList.remove('opacity-50', 'pointer-events-none');
            })
            .catch(err => {
                console.error(err);
                select.innerHTML = '<option>Erreur chargement</option>';
            });
    }

    function filterPrestations() {
        let input = document.getElementById('searchPrestInput').value.toLowerCase();
        let items = document.querySelectorAll('.prest-item');
        let visibleCount = 0;

        items.forEach(item => {
            if(item.getAttribute('data-search').includes(input)) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        const noResult = document.getElementById('noPrestFound');
        visibleCount === 0 ? noResult.classList.remove('hidden') : noResult.classList.add('hidden');
    }

    function togglePrestation(id, name, price, duration, element) {
        id = String(id); 
        
        if (selectedPrestations.has(id)) {
            selectedPrestations.delete(id);
            if(element) {
                element.classList.remove('border-indigo-500', 'bg-indigo-50', 'ring-1', 'ring-indigo-300');
                element.querySelector('.prest-check').classList.add('hidden');
            }
        } else {
            selectedPrestations.set(id, { name: name, price: parseFloat(price), duration: parseInt(duration) });
            if(element) {
                element.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-1', 'ring-indigo-300');
                element.querySelector('.prest-check').classList.remove('hidden');
            }
        }
        
        updateHiddenPrestationsInputs();
        updateSummary();
        updateSubmitButton();
    }

    function updateHiddenPrestationsInputs() {
        const container = document.getElementById('prestationsInputsContainer');
        container.innerHTML = '';
        
        selectedPrestations.forEach((val, id) => {
            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'prestation_ids[]';
            input.value = id;
            container.appendChild(input);
        });
    }

    function updateSummary() {
        let totalPrice = 0;
        let totalDuration = 0;

        selectedPrestations.forEach(item => {
            totalPrice += item.price;
            totalDuration += item.duration;
        });

        document.getElementById('resumePrix').innerText = totalPrice.toFixed(2) + " € HT";
        document.getElementById('resumeDuree').innerText = "Durée estimée : " + totalDuration + " min";
        document.getElementById('countServices').innerText = selectedPrestations.size + " séléctionné(s)";
    }


    window.onload = function() {
        @if($errors->any() && old('heure_resa'))
            
            let oldResaId = '{{ old('idreservation') }}';
            if (oldResaId) {
                document.getElementById('inputResaId').value = oldResaId;
                document.getElementById('inputMethod').value = 'PUT';
                document.getElementById('resaForm').action = updateRoute;
                document.getElementById('modalTitle').innerText = 'Modifier Réservation N°' + oldResaId;
                document.getElementById('btnConfirm').innerText = 'Sauvegarder';
            } else {
                document.getElementById('inputMethod').value = 'POST';
                document.getElementById('resaForm').action = storeRoute;
            }

            openReservationModal('{{ old('heure_resa') }}');

            let oldClientId = '{{ old('client_id') }}';
            if(oldClientId) {
                let clientEl = document.getElementById('client-item-' + oldClientId);
                if(clientEl) {
                    document.getElementById('selected_client_id').value = oldClientId;
                    clientEl.classList.add('border-indigo-500', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
                    clientEl.querySelector('.check-icon').classList.remove('hidden');
                    
                    let oldAnimalId = '{{ old('animal_id') }}';
                    fetchAnimaux(oldClientId, oldAnimalId); 
                }
            }

            let oldPrestIds = @json(old('prestation_ids', []));
            if(Array.isArray(oldPrestIds)) {
                oldPrestIds.forEach(id => {
                    let prestEl = document.getElementById('prest-item-' + id);
                    if (prestEl) {
                        togglePrestation(
                            String(id), 
                            prestEl.getAttribute('data-name'), 
                            prestEl.getAttribute('data-price'), 
                            prestEl.getAttribute('data-duration'), 
                            prestEl
                        );
                    }
                });
            }
        @endif
    }
</script>

<style nonce="{{ $cspNonce }}">
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.3s ease-out forwards;
    }
</style>
@endsection