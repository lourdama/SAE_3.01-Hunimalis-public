@extends('layouts.app') 

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style nonce="{{ $cspNonce }}">
        #suggestions-list {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            z-index: 9999;
            display: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        #suggestions-list li {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        #suggestions-list li:hover {
            background-color: #f3f4f6;
        }
        #map { z-index: 1; border-radius: 0.5rem; }
        
        /* Style pour le message de blocage RGPD */
        .map-blocked {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            background-color: #f3f4f6;
            color: #4b5563;
            text-align: center;
            padding: 2rem;
        }
    </style>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8 text-blue-900">Trouver un professionnel</h1>

        <div class="flex flex-col lg:flex-row gap-6">

            <div class="w-full lg:w-3/4">
                
                <div class="mb-6 relative z-50">
                    <form action="{{ route('client.search') }}" method="GET" class="flex gap-2" autocomplete="off">
                        <div class="w-full relative">
                            <input 
                                type="text" 
                                id="ville-input"
                                name="ville" 
                                value="{{ $searchQuery ?? '' }}"
                                placeholder="Ville ou Code Postal (ex: 74000)..." 
                                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 outline-none text-black"
                            >
                            <ul id="suggestions-list"></ul>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Rechercher
                        </button>
                    </form>
                </div>

                <div class="bg-white p-2 rounded-xl shadow-lg border border-gray-200 relative">
                    
                    <div id="map" style="height: 600px; width: 100%;"></div>
                </div>
            </div>

            <div class="w-full lg:w-1/4">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 h-full overflow-y-auto" style="max-height: 700px;">
                    
                    @if(isset($pros) && count($pros) > 0)
                        <h2 class="font-bold text-xl mb-4 text-gray-800">Résultats ({{ count($pros) }})</h2>
                        <div class="space-y-4">
                            @foreach($pros as $pro)
                            <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg hover:shadow-md transition group flex flex-col gap-3">
                                <div>
                                    <h3 class="font-bold text-blue-900">{{ $pro->nometablissement }}</h3>
                                    <p class="text-sm text-gray-600">{{ $pro->adresserue }}, {{ $pro->adresseville }}</p>
                                </div>
                                
                                <div class="flex gap-2 mt-auto">
                                    <a href="{{ route('client.details', ['id' => $pro->idpro]) }}" class="flex-1 text-center text-xs text-white bg-blue-600 px-3 py-2 rounded hover:bg-blue-700 transition">
                                        Prendre RDV
                                    </a>
                                    
                                    <a href="{{ route('client.shop', ['pro_id' => $pro->idpro]) }}" class="flex-1 text-center text-xs text-white bg-green-600 px-3 py-2 rounded hover:bg-green-700 transition">
                                        <i class="fas fa-shopping-basket mr-1"></i> Produits
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <h2 class="font-bold text-xl mb-4 text-gray-800">Informations</h2>
                        <p class="text-gray-600 text-sm">Aucun professionnel trouvé ou carte non chargée. Essayez une recherche.</p>
                        <div class="bg-blue-50 p-4 rounded-lg mt-6 text-blue-900">
                            <p class="font-bold">Besoin d'aide ?</p>
                            <p class="mt-1 text-xs">Contactez le support Hunimalis.</p>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

    <script nonce="{{ $cspNonce }}" src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script nonce="{{ $cspNonce }}">
        document.addEventListener('DOMContentLoaded', function() {
            
            // Fonction pour initialiser la carte (appelée soit au chargement, soit après consentement)
            window.initMap = function() {
                // Vérifie si la carte est déjà initialisée pour éviter les doublons
                if (L.DomUtil.get('map')._leaflet_id) return;

                // Nettoie le message de blocage s'il est présent
                document.getElementById('map').innerHTML = '';
                document.getElementById('map').classList.remove('map-blocked');

                var center = [{{ $centerPoint['lat'] }}, {{ $centerPoint['long'] }}];
                var zoom = {{ $zoomLevel }};
                var markersData = @json($markers); 

                var map = L.map('map').setView(center, zoom);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                markersData.forEach(function(data) {
                    var marker = L.marker([data.lat, data.long]).addTo(map);

                    if (data.popup) {
                        marker.bindPopup(data.popup);
                    }

                    if (data.title) {
                        marker.bindTooltip(data.title, {
                            permanent: false, 
                            direction: 'top',
                            offset: [0, -10],
                            opacity: 0.9
                        });
                    }
                });
            };

            // Fonction pour afficher le message de blocage
            function showMapBlockedMessage() {
                const mapDiv = document.getElementById('map');
                mapDiv.innerHTML = `
                    <div class="map-blocked h-full flex flex-col items-center justify-center bg-gray-100 rounded-lg text-gray-600">
                        <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        <h3 class="text-lg font-semibold mb-2">Carte désactivée</h3>
                        <p class="text-sm mb-4 max-w-md mx-auto">
                            Vous avez refusé les cookies liés à la cartographie (OpenStreetMap). 
                            Pour voir les professionnels sur la carte, vous devez accepter ce service.
                        </p>
                        <button onclick="openCookieModal()" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700 transition">
                            Autoriser la carte
                        </button>
                    </div>
                `;
            }

            // --- LOGIQUE PRINCIPALE ---
            // On utilise la fonction globale définie dans layouts/app.blade.php
            if (typeof window.isMapAllowed === 'function' && window.isMapAllowed()) {
                window.initMap();
            } else {
                showMapBlockedMessage();
            }

            // Gestion de l'autocomplétion (inchangée)
            const input = document.getElementById('ville-input');
            const list = document.getElementById('suggestions-list');

            if(input){
                input.addEventListener('input', function() {
                    const query = this.value;
                    if (query.length < 3) { list.style.display = 'none'; return; }

                    fetch(`{{ route('client.villes.autocomplete') }}?term=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            list.innerHTML = '';
                            if (data.length > 0) {
                                list.style.display = 'block';
                                data.forEach(city => {
                                    const li = document.createElement('li');
                                    li.textContent = city.label;
                                    li.onclick = function() {
                                        input.value = city.value; 
                                        list.style.display = 'none';
                                    };
                                    list.appendChild(li);
                                });
                            } else { list.style.display = 'none'; }
                        });
                });

                document.addEventListener('click', function(e) {
                    if (e.target !== input && e.target !== list) { list.style.display = 'none'; }
                });
            }
        });
    </script>
@endsection