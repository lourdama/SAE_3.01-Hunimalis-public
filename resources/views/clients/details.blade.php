@extends('layouts.app')

@section('content')
    <script nonce="{{ $cspNonce }}" src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script> 
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style nonce="{{ $cspNonce }}">
        .prestation-card.selected {
            border-color: #2563eb;
            background-color: #eff6ff;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1), 0 2px 4px -1px rgba(37, 99, 235, 0.06);
        }
        .prestation-card.selected .check-icon {
            display: block;
        }
        .prestation-card .check-icon {
            display: none;
        }
        [x-cloak] { display: none !important; }
    </style>

    <script nonce="{{ $cspNonce }}">
        function fuzzyMatch(term, text) {
            term = term.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            text = text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            
            if (text.includes(term)) return true;
            
            const words = text.split(" ");
            const tolerance = term.length > 5 ? 2 : 1;
            
            for (let word of words) {
                if (word.length < 3) continue;
                if(word.length === 0) continue;
                const matrix = [];
                for(let i=0; i<=term.length; i++) matrix[i] = [i];
                for(let j=0; j<=word.length; j++) matrix[0][j] = j;
                for(let i=1; i<=term.length; i++){
                    for(let j=1; j<=word.length; j++){
                        if(term.charAt(i-1) == word.charAt(j-1)){
                            matrix[i][j] = matrix[i-1][j-1];
                        } else {
                            matrix[i][j] = Math.min(matrix[i-1][j-1]+1, matrix[i][j-1]+1, matrix[i-1][j]+1);
                        }
                    }
                }
                if (matrix[term.length][word.length] <= tolerance) return true;
            }
            return false;
        }
    </script>

    
    <div class="container mx-auto px-4 py-8" x-data="{ 
        showModal: {{ $errors->any() ? 'true' : 'false' }}, 
        selectedAnimalId: '{{ old('idanimal') }}',
        selectedSpeciesId: null,
        searchQuery: '',
        openModal() { this.showModal = true; },
        closeModal() { this.showModal = false; },
        updateSpecies(id, speciesId) {
            this.selectedAnimalId = id;
            this.selectedSpeciesId = speciesId;
            document.getElementById('idprestation').value = '';
            document.querySelectorAll('.prestation-card').forEach(el => el.classList.remove('selected'));
            document.getElementById('dateHeureSelection').classList.add('opacity-50', 'pointer-events-none');
            document.getElementById('date').value = '';
            const selectHeure = document.getElementById('heure');
            selectHeure.innerHTML = '<option value=\'\'>Sélectionnez une date</option>';
            selectHeure.disabled = true;
            document.getElementById('btnReserver').disabled = true;
        }
    }">
        
        <a href="{{ route('client.search') }}" class="inline-flex items-center text-gray-600 hover:text-blue-600 mb-6 transition font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Retourner à la recherche
        </a>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                <p class="font-bold">Succès</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                <p class="font-bold">Erreur</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 p-8 text-white">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $pro->nometablissement }}</h1>
                        <div class="flex items-center text-blue-100">
                            <span class="text-lg">Pro : {{ $pro->civilite }} {{ $pro->prenompro }} {{ $pro->nompro }}</span>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-3">
                        <div class="bg-green-500/20 border border-green-400 text-green-100 px-4 py-1 rounded-full text-sm font-semibold flex items-center">
                            Vérifié
                        </div>
                        @auth('client')
                        <button @click="openModal()" class="bg-white text-blue-700 hover:bg-blue-50 font-bold py-2 px-6 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center">
                            Prendre Rendez-vous
                        </button>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
                <div class="lg:col-span-1 bg-gray-50 p-8 border-b lg:border-b-0 lg:border-r border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Coordonnées</h2>
                    <div class="space-y-6 mb-8">
                        <p class="text-gray-800 font-medium">{{ $pro->adresserue }}<br>{{ $pro->adressecp }} {{ $pro->adresseville }}</p>
                        <p class="text-blue-700 font-bold">{{ $pro->telpro }}</p>
                    </div>
                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Horaires</h3>
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                            @if(empty($horairesSemaine))
                                <div class="p-4 text-center"><p class="text-sm text-gray-500 italic">Non communiqués.</p></div>
                            @else
                                <table class="w-full text-sm">
                                    <tbody>
                                        @foreach($horairesSemaine as $ligne)
                                            <tr class="border-b border-gray-100 last:border-0 {{ $ligne['isToday'] ? 'bg-blue-50' : '' }}">
                                                <td class="px-4 py-2 font-medium {{ $ligne['isToday'] ? 'text-blue-700' : 'text-gray-600' }} capitalize">{{ $ligne['jour'] }}</td>
                                                <td class="px-4 py-2 text-right">
                                                    @if($ligne['isClosed']) <span class="text-red-500 text-xs font-semibold">Fermé</span> @else {{ $ligne['horaires'] }} @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 p-8">
                    @guest('client')
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center mb-8">
                            <h3 class="text-lg font-bold text-blue-800 mb-2">Connectez-vous pour réserver</h3>
                            <a href="{{ route('client.login') }}" class="inline-block bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700 transition">Se connecter</a>
                        </div>
                    @endguest

                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">Catalogue des Prestations</h2>
                    @if($pro->prestations->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($pro->prestations as $prestation)
                                <div class="border rounded-lg p-4 hover:bg-gray-50 transition">
                                    <h4 class="font-bold text-gray-900">{{ $prestation->nomprestation }}</h4>
                                    <div class="flex justify-between mt-2 text-sm">
                                        <span class="text-gray-500">{{ $prestation->dureeenminute }} min</span>
                                        <span class="font-bold text-blue-600">{{ number_format($prestation->prix_ttc, 2) }} €</span>
                                    </div>
                                    @if($prestation->especes->isNotEmpty())
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach($prestation->especes as $esp)
                                                <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ $esp->espece }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">Aucune prestation disponible.</p>
                    @endif
                </div>
            </div>
        </div>

        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2 flex justify-between items-center">
                            Prendre Rendez-vous
                            <button @click="closeModal()" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </h3>
                        
                        <form action="{{ route('client.details.reservation.store') }}" method="POST" id="reservationForm">
                            @csrf
                            <input type="hidden" name="idpro" value="{{ $pro->idpro }}">
                            <input type="hidden" name="idclient" value="{{ Auth::guard('client')->id() }}">
                            <input type="hidden" name="idprestation" id="idprestation" required>

                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-2">1. Pour quel animal ?</label>
                                @if(isset($animaux) && $animaux->count() > 0)
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach($animaux as $animal)
                                            <div @click="updateSpecies('{{ $animal->idanimal }}', '{{ $animal->idespece }}')"
                                                 :class="selectedAnimalId == '{{ $animal->idanimal }}' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-gray-200 hover:bg-gray-50'"
                                                 class="cursor-pointer rounded-lg border p-3 flex flex-col items-center justify-center transition">
                                                <span class="font-bold text-gray-800">{{ $animal->nomanimal }}</span>
                                                <span class="text-xs text-gray-500">{{ $animal->espece->espece ?? '?' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="idanimal" :value="selectedAnimalId">
                                @else
                                    <p class="text-red-500 text-sm">Aucun animal enregistré.</p>
                                @endif
                            </div>

                            <div class="mb-6" x-show="selectedAnimalId" x-transition>
                                <label class="block text-sm font-bold text-gray-700 mb-2">2. Choisissez une prestation</label>
                                
                                <div class="mb-3 relative">
                                    <input type="text" x-model="searchQuery" placeholder="Rechercher (ex: Bain, Coupe...)" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 pl-10">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>

                                <div class="max-h-60 overflow-y-auto grid grid-cols-1 gap-2 border rounded-md p-2 bg-gray-50">
                                    @foreach($pro->prestations as $prestation)
                                        <div class="prestation-item prestation-card bg-white p-3 rounded border cursor-pointer hover:border-blue-300 transition relative"
                                             data-name="{{ strtolower($prestation->nomprestation) }}"
                                             data-species-ids="{{ json_encode($prestation->especes->pluck('idespece')->toArray()) }}"
                                             x-show="
                                                (searchQuery === '' || fuzzyMatch(searchQuery, $el.dataset.name)) &&
                                                (JSON.parse($el.dataset.speciesIds).length === 0 || JSON.parse($el.dataset.speciesIds).includes(parseInt(selectedSpeciesId)))
                                             "
                                             onclick="selectPrestation(this, {{ $prestation->idprestation }})">
                                            
                                            <div class="check-icon absolute top-3 right-3 text-blue-600">
                                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            </div>
                                            <div class="font-bold text-gray-800">{{ $prestation->nomprestation }}</div>
                                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                                <span class="text-xs text-gray-500">{{ $prestation->dureeenminute }} min</span>
                                                <span class="text-xs font-bold text-blue-600">{{ number_format($prestation->prix_ttc, 2) }} €</span>
                                                @if($prestation->especes->isNotEmpty())
                                                    <div class="flex gap-1 ml-auto">
                                                        @foreach($prestation->especes as $esp)
                                                            <span class="text-[9px] bg-blue-100 text-blue-800 px-1.5 py-0.5 rounded">{{ $esp->espece }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    <div x-show="false" class="text-center text-sm text-gray-500 py-2 hidden">
                                        Aucune prestation trouvée.
                                    </div>
                                </div>
                            </div>

                            <div id="dateHeureSelection" class="grid grid-cols-1 md:grid-cols-2 gap-4 opacity-50 pointer-events-none transition-opacity duration-300">
                                <div>
                                    <label for="date" class="block text-sm font-bold text-gray-700 mb-1">Date</label>
                                    <input type="date" name="date" id="date" min="{{ date('Y-m-d') }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                                </div>

                                <div>
                                    <label for="heure" class="block text-sm font-bold text-gray-700 mb-1">Heure</label>
                                    <select name="heure" id="heure" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" disabled>
                                        <option value="">Sélectionnez une date</option>
                                    </select>
                                    <div id="loadingSlots" class="hidden mt-1 text-xs text-blue-600 flex items-center">
                                        <svg class="animate-spin h-3 w-3 mr-1" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Calcul...
                                    </div>
                                    <div id="noSlots" class="hidden mt-1 text-xs text-red-600 font-medium">
                                        Complet.
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" @click="closeModal()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-2 px-4 rounded-lg">Annuler</button>
                                <button type="submit" id="btnReserver" class="bg-green-600 text-white hover:bg-green-700 font-bold py-2 px-6 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                    Confirmer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script nonce="{{ $cspNonce }}">
        function selectPrestation(element, id) {
            document.querySelectorAll('.prestation-card').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            document.getElementById('idprestation').value = id;
            
            const zoneDate = document.getElementById('dateHeureSelection');
            zoneDate.classList.remove('opacity-50', 'pointer-events-none');
            
            if(document.getElementById('date').value) {
                fetchSlots();
            }
        }

        const inputDate = document.getElementById('date');
        const selectHeure = document.getElementById('heure');
        const loadingSlots = document.getElementById('loadingSlots');
        const noSlots = document.getElementById('noSlots');
        const btnReserver = document.getElementById('btnReserver');
        const idPro = document.querySelector('input[name="idpro"]').value;

        function fetchSlots() {
            const idPrestation = document.getElementById('idprestation').value;
            const dateVal = inputDate.value;

            selectHeure.innerHTML = '<option value="">-- Chargement --</option>';
            selectHeure.disabled = true;
            btnReserver.disabled = true;
            noSlots.classList.add('hidden');

            if (!idPrestation || !dateVal) return;

            loadingSlots.classList.remove('hidden');
            
            fetch('{{ route("client.details.dispo") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    idpro: idPro,
                    idprestation: idPrestation,
                    date: dateVal
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errData => { throw errData });
                }
                return response.json();
            })
            .then(data => {
                loadingSlots.classList.add('hidden');
                
                if (data.error) {
                    selectHeure.innerHTML = '<option value="">' + data.error + '</option>';
                } else if (data.creneaux && data.creneaux.length > 0) {
                    selectHeure.disabled = false;
                    selectHeure.innerHTML = '<option value="">-- Choisir un horaire --</option>';
                    data.creneaux.forEach(time => {
                        const option = document.createElement('option');
                        option.value = time;
                        option.text = time;
                        selectHeure.appendChild(option);
                    });
                } else {
                    noSlots.classList.remove('hidden');
                    selectHeure.innerHTML = '<option value="">Complet</option>';
                }
            })
            .catch(error => {
                console.error(error);
                loadingSlots.classList.add('hidden');
                let msg = 'Vérifiez la date';
                if(error && error.message) msg = error.message;
                if(error && error.error) msg = error.error;
                selectHeure.innerHTML = '<option value="">' + msg + '</option>';
            });
        }

        inputDate.addEventListener('change', fetchSlots);
        selectHeure.addEventListener('change', function() {
            btnReserver.disabled = (this.value === "");
        });
    </script>
@endsection