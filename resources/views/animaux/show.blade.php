@extends('layouts.app')

@section('header', 'Dossier Animal')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="bg-white rounded-xl shadow-md p-6 mb-6 flex flex-col md:flex-row justify-between items-center border-l-8 border-indigo-600">
        <div class="flex items-center w-full md:w-auto">
            <div class="h-20 w-20 bg-indigo-50 rounded-full flex items-center justify-center text-4xl text-indigo-600 mr-6 shadow-inner border border-indigo-100">
                @if($animal->espece->espece == 'Chat') <i class="fas fa-cat"></i>
                @elseif($animal->espece->espece == 'Chien') <i class="fas fa-dog"></i>
                @elseif($animal->espece->espece == 'Lapin') <i class="fas fa-paw"></i> 
                @else <i class="fas fa-paw"></i> @endif
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800">{{ $animal->nomanimal }}</h1>
                <div class="flex items-center text-gray-500 mt-1 space-x-2 text-sm font-medium">
                    <span class="bg-gray-100 px-2 py-0.5 rounded border border-gray-200">{{ $animal->espece->espece }}</span>
                    <span>&bull;</span>
                    <span>{{ $animal->race->raceanimal ?? 'Non spécifié' }}</span>
                    <span>&bull;</span>
                    <span>{{ $animal->age }}</span>
                </div>
            </div>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <a href="{{ route('clients.show', $animal->idclient) }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm font-semibold flex items-center">
                <i class="fas fa-user mr-2"></i> Propriétaire
            </a>
            <a href="{{ route('animaux.edit', $animal->idanimal) }}" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-md font-semibold flex items-center">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden min-h-[500px]">
        
        <div class="border-b border-gray-200 bg-gray-50">
            <nav class="flex" aria-label="Tabs">
                <button onclick="openTab(event, 'infos')" id="defaultTab" class="tab-btn w-1/4 py-4 text-center border-b-4 font-bold text-sm focus:outline-none border-indigo-600 text-indigo-700 bg-white">
                    <i class="fas fa-info-circle mr-2"></i> Informations
                </button>
                <button onclick="openTab(event, 'sante')" class="tab-btn w-1/4 py-4 text-center border-b-4 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fas fa-heartbeat mr-2"></i> Santé & Courbes
                </button>
                <button onclick="openTab(event, 'apparence')" class="tab-btn w-1/4 py-4 text-center border-b-4 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fas fa-palette mr-2"></i> Apparence Physique
                </button>
                <button onclick="openTab(event, 'comportement')" class="tab-btn w-1/4 py-4 text-center border-b-4 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fas fa-brain mr-2"></i> Comportement
                </button>
            </nav>
        </div>

        <div class="p-8">
            
            <div id="infos" class="tab-content block animate-fade-in-down">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">
                            <i class="fas fa-id-card text-gray-400 mr-2"></i> Identité
                        </h3>
                        <dl class="space-y-4">
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500">Sexe</dt>
                                <dd class="text-sm font-semibold text-gray-900">{{ $animal->idsexe == 1 ? 'Mâle' : 'Femelle' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500">Date de naissance</dt>
                                <dd class="text-sm font-semibold text-gray-900">
                                    @if($animal->datenaissanceanimal)
                                        {{ \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('d/m/Y') }}
                                        <span class="text-gray-500 font-normal ml-1">({{ $animal->age }})</span>
                                    @else
                                        Inconnue
                                    @endif
                                </dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-sm text-gray-500">Croisement</dt>
                                <dd class="text-sm font-semibold text-gray-900">{{ $animal->idracecroisement ? 'Oui (Mixte)' : 'Non' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">
                            <i class="fas fa-check-circle text-gray-400 mr-2"></i> Autorisations
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex-shrink-0">
                                    @if($animal->photosautorisee) 
                                        <i class="fas fa-camera text-green-500 text-xl"></i>
                                    @else 
                                        <i class="fas fa-camera-slash text-red-400 text-xl"></i>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-bold text-gray-900">Photos</h4>
                                    <p class="text-xs text-gray-500">{{ $animal->photosautorisee ? 'Autorisées sur les réseaux' : 'Interdites' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex-shrink-0">
                                    @if($animal->marchesautorisee) 
                                        <i class="fas fa-walking text-green-500 text-xl"></i>
                                    @else 
                                        <i class="fas fa-ban text-red-400 text-xl"></i>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-bold text-gray-900">Promenades</h4>
                                    <p class="text-xs text-gray-500">{{ $animal->marchesautorisee ? 'Autorisées avec d\'autres' : 'Sorties individuelles uniquement' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <h4 class="text-sm font-bold text-gray-500 uppercase mb-3">Contact Propriétaire</h4>
                    <div class="bg-blue-50 rounded-lg p-4 flex items-start">
                        <div class="flex-shrink-0 pt-1">
                            <i class="fas fa-user-circle text-blue-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">{{ $animal->client->personne->nompersonne }} {{ $animal->client->personne->prenompersonne }}</p>
                            <p class="text-sm text-gray-600 mt-1"><i class="fas fa-phone-alt mr-1"></i> {{ $animal->client->telclient }}</p>
                            <p class="text-sm text-gray-600 mt-1"><i class="fas fa-envelope mr-1"></i> {{ $animal->client->email ?? 'Pas d\'email' }}</p>
                            <p class="text-sm text-gray-600"><i class="fas fa-map-marker-alt mr-1"></i> {{ $animal->client->adresseville }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sante" class="tab-content hidden animate-fade-in-down">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                            <div class="bg-gray-50 px-4 py-2 border-b border-gray-200">
                                <h4 class="text-xs font-bold text-gray-500 uppercase">Dernier relevé</h4>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Poids</span>
                                    <span class="font-bold text-indigo-600">{{ $animal->poids ?? '-' }} kg</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Taille</span>
                                    <span class="font-bold text-green-600">{{ $animal->taille ?? '-' }} cm</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Temp.</span>
                                    <span class="font-bold text-red-500">{{ $animal->temperature ?? '-' }} °C</span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-2 border-b border-gray-100">
                                <span class="text-sm text-gray-600">Stérilisé</span>
                                <span class="badge {{ $animal->sterilise ? 'text-green-700 bg-green-100' : 'text-gray-600 bg-gray-100' }} px-2 py-1 rounded text-xs font-bold">
                                    {{ $animal->sterilise ? 'OUI' : 'NON' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center p-2 border-b border-gray-100">
                                <span class="text-sm text-gray-600">Vermifuge</span>
                                <span class="badge {{ $animal->protectioninterne ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' }} px-2 py-1 rounded text-xs font-bold">
                                    {{ $animal->protectioninterne ? 'À JOUR' : 'NON' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center p-2">
                                <span class="text-sm text-gray-600">Anti-puces</span>
                                <span class="badge {{ $animal->protectionexterne ? 'text-green-700 bg-green-100' : 'text-red-700 bg-red-100' }} px-2 py-1 rounded text-xs font-bold">
                                    {{ $animal->protectionexterne ? 'À JOUR' : 'NON' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-3 space-y-6">
                        @if($historique->isEmpty())
                            <div class="h-64 flex flex-col items-center justify-center bg-gray-50 rounded border border-dashed border-gray-300 text-gray-400">
                                <i class="fas fa-chart-area text-4xl mb-2"></i>
                                <p class="text-sm">Aucun historique disponible.</p>
                                <p class="text-xs mt-1">Ajoutez une mesure via le bouton "Modifier".</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white border border-gray-100 rounded-lg p-4 shadow-sm">
                                    <h4 class="text-xs font-bold text-indigo-600 uppercase mb-2 flex items-center"><i class="fas fa-weight-hanging mr-2"></i> Courbe de Poids (kg)</h4>
                                    <div class="h-40"><canvas id="weightChart"></canvas></div>
                                </div>
                                <div class="bg-white border border-gray-100 rounded-lg p-4 shadow-sm">
                                    <h4 class="text-xs font-bold text-green-600 uppercase mb-2 flex items-center"><i class="fas fa-ruler-vertical mr-2"></i> Courbe de Taille (cm)</h4>
                                    <div class="h-40"><canvas id="sizeChart"></canvas></div>
                                </div>
                                <div class="bg-white border border-gray-100 rounded-lg p-4 shadow-sm md:col-span-2">
                                    <h4 class="text-xs font-bold text-red-600 uppercase mb-2 flex items-center"><i class="fas fa-thermometer-half mr-2"></i> Courbe de Température (°C)</h4>
                                    <div class="h-40"><canvas id="tempChart"></canvas></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div id="apparence" class="tab-content hidden animate-fade-in-down">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg text-center border border-indigo-100 hover:shadow-md transition">
                        <div class="inline-flex items-center justify-center w-12 h-12 mb-4 bg-white rounded-full text-indigo-500 shadow-sm">
                            <i class="fas fa-paint-brush text-xl"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-500 uppercase mb-2">Couleur Principale</h4>
                        <p class="text-xl font-extrabold text-gray-800">
                            {{ $animal->couleurPrincipale->couleuranimal ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-lg text-center border border-purple-100 hover:shadow-md transition">
                        <div class="inline-flex items-center justify-center w-12 h-12 mb-4 bg-white rounded-full text-purple-500 shadow-sm">
                            <i class="fas fa-cut text-xl"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-500 uppercase mb-2">Aspect Pelage</h4>
                        <p class="text-xl font-extrabold text-gray-800">
                            {{ $animal->aspectPelage->aspectpelage ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="bg-teal-50 p-6 rounded-lg text-center border border-teal-100 hover:shadow-md transition">
                        <div class="inline-flex items-center justify-center w-12 h-12 mb-4 bg-white rounded-full text-teal-500 shadow-sm">
                            <i class="fas fa-eye text-xl"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-500 uppercase mb-2">Couleur des Yeux</h4>
                        <p class="text-xl font-extrabold text-gray-800">
                            {{ $animal->couleursYeux->couleuryeux ?? 'Non renseigné' }}
                        </p>
                    </div>
                </div>
            </div>

            <div id="comportement" class="tab-content hidden animate-fade-in-down">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                            <h4 class="text-sm font-bold text-gray-800 mb-4">Trait de caractère principal</h4>
                            <p class="text-lg text-indigo-700 font-medium flex items-center">
                                <i class="fas fa-quote-left text-gray-300 mr-2"></i>
                                {{ DB::table('traitcaractere')->where('idtraitcaractere', $animal->idtraitcaractere)->value('traitdecaractere') ?? 'Non renseigné' }}
                            </p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-800 mb-3">Alertes & Comportements</h4>
                        @if($animal->griffeurmordeur)
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 flex items-start mb-4">
                                <div class="flex-shrink-0"><i class="fas fa-exclamation-triangle text-red-500"></i></div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-bold text-red-800">Attention : Risque morsure / griffure</h3>
                                    <div class="mt-1 text-sm text-red-700">Prudence lors des soins.</div>
                                </div>
                            </div>
                        @endif
                        @if($animal->behaviors->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($animal->behaviors as $behavior)
                                    @php
                                        $colorMap = ['danger' => 'red', 'warning' => 'yellow', 'success' => 'green', 'info' => 'blue'];
                                        $twColor = $colorMap[$behavior->color] ?? 'gray';
                                        $iconMap = ['danger' => 'fa-skull-crossbones', 'warning' => 'fa-exclamation', 'success' => 'fa-heart', 'info' => 'fa-info'];
                                        $icon = $iconMap[$behavior->color] ?? 'fa-circle';
                                    @endphp
                                    <div class="bg-{{ $twColor }}-50 border-l-4 border-{{ $twColor }}-500 p-3 flex items-start">
                                        <div class="flex-shrink-0 mt-0.5"><i class="fas {{ $icon }} text-{{ $twColor }}-500"></i></div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-{{ $twColor }}-800">{{ $behavior->name }}</p>
                                            @if($behavior->description)<p class="text-xs text-{{ $twColor }}-700 mt-0.5">{{ $behavior->description }}</p>@endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            @if(!$animal->griffeurmordeur)
                                <div class="bg-gray-50 border-l-4 border-gray-300 p-4 flex items-start">
                                    <div class="flex-shrink-0"><i class="fas fa-check text-gray-400"></i></div>
                                    <div class="ml-3"><p class="text-sm text-gray-600">Aucun comportement spécifique signalé.</p></div>
                                </div>
                            @endif
                        @endif
                        <div class="mt-6">
                            <label class="text-xs font-bold text-gray-500 uppercase">Code Note Comportement</label>
                            <div class="mt-1 flex items-center">
                                <span class="h-10 w-10 rounded-full bg-gray-800 text-white flex items-center justify-center font-bold text-xl shadow-lg">{{ $animal->comportement ?? '?' }}</span>
                                <span class="ml-3 text-sm text-gray-500 italic">Code interne établissement</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script nonce="{{ $cspNonce }}" src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script nonce="{{ $cspNonce }}">
    function openTab(evt, tabName) {
        document.querySelectorAll(".tab-content").forEach(el => el.classList.add("hidden"));
        document.querySelectorAll(".tab-content").forEach(el => el.classList.remove("block"));
        document.querySelectorAll(".tab-btn").forEach(btn => {
            btn.classList.remove("border-indigo-600", "text-indigo-700", "bg-white", "font-bold");
            btn.classList.add("border-transparent", "text-gray-500", "font-medium");
        });
        document.getElementById(tabName).classList.remove("hidden");
        document.getElementById(tabName).classList.add("block");
        evt.currentTarget.classList.remove("border-transparent", "text-gray-500", "font-medium");
        evt.currentTarget.classList.add("border-indigo-600", "text-indigo-700", "bg-white", "font-bold");
    }

    document.addEventListener('DOMContentLoaded', function() {
        const labels = {!! json_encode($chartLabels) !!};
        const ctxWeight = document.getElementById('weightChart');
        if(ctxWeight) {
            new Chart(ctxWeight, {
                type: 'line',
                data: { labels: labels, datasets: [{ label: 'Poids (kg)', data: {!! json_encode($chartPoids) !!}, borderColor: '#4F46E5', backgroundColor: 'rgba(79, 70, 229, 0.1)', tension: 0.3, fill: true }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: false } } }
            });
        }
        const ctxSize = document.getElementById('sizeChart');
        if(ctxSize) {
            new Chart(ctxSize, {
                type: 'line',
                data: { labels: labels, datasets: [{ label: 'Taille (cm)', data: {!! json_encode($chartTaille) !!}, borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', tension: 0.3, fill: true }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: false } } }
            });
        }
        const ctxTemp = document.getElementById('tempChart');
        if(ctxTemp) {
            new Chart(ctxTemp, {
                type: 'line',
                data: { labels: labels, datasets: [{ label: 'Température (°C)', data: {!! json_encode($chartTemp) !!}, borderColor: '#EF4444', backgroundColor: 'rgba(239, 68, 68, 0.05)', tension: 0.3, borderDash: [5, 5], fill: true }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: false } } }
            });
        }
    });
</script>

<style nonce="{{ $cspNonce }}">
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
</style>
@endsection