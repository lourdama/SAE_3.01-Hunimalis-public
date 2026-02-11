@extends('layouts.app')

@section('header')
    <div class="flex items-center gap-2">
        <i class="fas fa-id-badge text-indigo-600 text-2xl"></i>
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Mon Profil & Galerie') }}
        </h2>
    </div>
@endsection

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

<style nonce="{{ $cspNonce }}">
    /* Custom Scrollbar pour la galerie */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #c7c7c7; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a0aec0; }
    
    /* Fix Tel Input */
    .iti { width: 100%; }
    .iti__flag { background-image: url("https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/img/flags.png"); }
    @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
      .iti__flag { background-image: url("https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/img/flags@2x.png"); }
    }
</style>

<div class="max-w-7xl mx-auto pb-12 space-y-6">

    
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-lg shadow-sm flex items-center animate-fade-in-down">
            <i class="fas fa-check-circle mr-3 text-xl"></i> 
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-lg shadow-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 h-full">
        
        
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">
                
                
                <div class="md:w-1/3 bg-gradient-to-br from-gray-900 to-gray-800 text-white p-8 flex flex-col justify-center relative overflow-hidden">
                    
                    <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none" 
                         style="background-image: radial-gradient(#6366f1 2px, transparent 2px); background-size: 30px 30px;">
                    </div>
                    
                    <div class="relative z-10 text-center md:text-left">
                        <div class="w-20 h-20 mx-auto md:mx-0 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 p-1 mb-4 shadow-lg shadow-indigo-500/30 relative group">
                            <div class="w-full h-full rounded-full bg-gray-800 flex items-center justify-center overflow-hidden cursor-pointer" onclick="document.getElementById('avatarInput').click()">
                                @if($client->photoprofil)
                                    <img src="{{ asset('storage/'.$client->photoprofil) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl font-bold">{{ substr($client->personne->prenompersonne, 0, 1) }}</span>
                                @endif
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-full">
                                    <i class="fas fa-camera text-white"></i>
                                </div>
                            </div>
                            <form id="avatarForm" action="{{ route('client.profil.photo.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                                @csrf
                                <input type="file" name="photo" id="avatarInput" onchange="document.getElementById('avatarForm').submit()" accept="image/*">
                            </form>
                        </div>

                        <h3 class="text-2xl font-bold tracking-tight">{{ $client->personne->prenompersonne }}</h3>
                        <h3 class="text-lg font-light uppercase tracking-widest text-indigo-300 mb-6">{{ $client->personne->nompersonne }}</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center bg-white/5 p-3 rounded-lg backdrop-blur-sm border border-white/10">
                                <i class="fas fa-envelope text-indigo-400 mr-3"></i>
                                <div class="overflow-hidden">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Email</p>
                                    <p class="text-sm truncate font-medium" title="{{ $client->email }}">{{ $client->email }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center bg-white/5 p-3 rounded-lg backdrop-blur-sm border border-white/10">
                                <i class="fas fa-calendar-day text-indigo-400 mr-3"></i>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Inscrit le</p>
                                    <p class="text-sm font-medium">
                                        {{ $client->created_at ? $client->created_at->format('d/m/Y') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="md:w-2/3 p-8 bg-white">
                    <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mr-3 text-sm">
                                <i class="fas fa-pen"></i>
                            </span>
                            Modifier mes coordonnées
                        </h3>
                    </div>

                    <form action="{{ route('client.profil.update') }}" method="POST" class="space-y-5" autocomplete="off" id="profilForm">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Prénom</label>
                                <input type="text" name="prenom" value="{{ old('prenom', $client->personne->prenompersonne) }}" 
                                       class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all font-medium text-gray-700">
                            </div>
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Nom</label>
                                <input type="text" name="nom" value="{{ old('nom', $client->personne->nompersonne) }}" 
                                       class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all font-medium text-gray-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Téléphone Mobile</label>
                            <input type="tel" id="phone" class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all" value="{{ old('tel', $client->telclient) }}">
                            <input type="hidden" name="tel" id="tel_full">
                            <div class="flex items-center gap-2 mt-2 ml-1 h-5">
                                <span id="valid-msg" class="hidden text-emerald-600 text-xs font-bold flex items-center"><i class="fas fa-check mr-1"></i> Numéro valide</span>
                                <span id="error-msg" class="hidden text-red-500 text-xs font-bold flex items-center"><i class="fas fa-times mr-1"></i> Numéro invalide</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200/60 relative group focus-within:ring-2 focus-within:ring-indigo-500/20 focus-within:border-indigo-500 transition-all">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-4 flex items-center">
                                <i class="fas fa-map-marker-alt text-red-400 mr-2"></i> Localisation
                            </h4>
                            
                            <div class="space-y-4">
                                <div class="relative z-20">
                                    <label class="block text-xs font-bold text-gray-500 mb-1 ml-1">Rechercher une adresse</label>
                                    <div class="relative">
                                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                                        <input type="text" id="address-input" name="rue" value="{{ old('rue', $client->adresserue) }}" 
                                               class="w-full pl-10 rounded-xl border-gray-200 focus:ring-0 focus:border-indigo-500 text-sm py-3 shadow-sm" 
                                               placeholder="Commencez à taper votre adresse...">
                                    </div>
                                    <ul id="address-suggestions" class="absolute z-50 w-full bg-white border border-gray-100 rounded-xl shadow-xl mt-2 max-h-60 overflow-y-auto hidden custom-scrollbar"></ul>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="col-span-1">
                                        <label class="block text-xs font-bold text-gray-500 mb-1 ml-1">CP</label>
                                        <input type="text" id="postal-input" name="cp" value="{{ old('cp', $client->adressecp) }}" 
                                               class="w-full rounded-xl border-gray-200 bg-white text-sm font-medium text-center">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-bold text-gray-500 mb-1 ml-1">Ville</label>
                                        <input type="text" id="city-input" name="ville" value="{{ old('ville', $client->adresseville) }}" 
                                               class="w-full rounded-xl border-gray-200 bg-white text-sm font-medium">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-indigo-200 transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                                <i class="fas fa-save mr-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-8 mt-6">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                        <i class="fas fa-user-shield text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Mes données personnelles</h3>
                        <p class="text-xs text-gray-500">Transparence et droit à l'oubli</p>
                    </div>
                </div>

                <div class="space-y-6">
                    
                    <div class="flex flex-col md:flex-row justify-between items-center bg-indigo-50/50 rounded-xl p-4 border border-indigo-100">
                        <div class="mb-4 md:mb-0">
                            <h4 class="font-bold text-gray-700 text-sm">Exporter mes données</h4>
                            <p class="text-xs text-gray-500 mt-1 max-w-sm">
                                Téléchargez une copie intégrale de toutes les informations que nous détenons à votre sujet (Profil, animaux, historique, factures).
                            </p>
                        </div>
                        <a href="{{ route('client.profil.export') }}" target="_blank" class="whitespace-nowrap px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-md transition-colors flex items-center">
                            <i class="fas fa-download mr-2"></i> Télécharger (JSON)
                        </a>
                    </div>

                    
                    <div class="flex flex-col md:flex-row justify-between items-center bg-red-50/50 rounded-xl p-4 border border-red-100">
                        <div class="mb-4 md:mb-0">
                            <h4 class="font-bold text-red-700 text-sm">Demander la suppression du compte</h4>
                            <p class="text-xs text-gray-500 mt-1 max-w-sm">
                                Conformément au RGPD, vous pouvez demander la suppression définitive de votre compte et de toutes vos données associées.
                            </p>
                        </div>
                        
                        
                        <form action="{{ route('client.profil.request_delete') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir envoyer cette demande officielle de suppression au secrétariat ?');">
                            @csrf
                            <button type="submit" class="whitespace-nowrap px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-bold rounded-lg transition-colors flex items-center cursor-pointer shadow-sm">
                                <i class="fas fa-paper-plane mr-2"></i> Envoyer la demande
                            </button>
                        </form>
                    </div>
                    
                    <p class="text-[10px] text-gray-400 italic text-center">
                        Note : Certaines données de facturation doivent légalement être conservées pendant une durée déterminée avant suppression définitive.
                    </p>
                </div>
            </div>

        </div>

        
        <div class="lg:col-span-1 flex flex-col h-full">
            <div class="bg-white shadow-xl rounded-2xl flex flex-col border border-gray-100 h-full overflow-hidden">
                
                
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center backdrop-blur-sm">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">Ma Galerie</h3>
                        <p class="text-xs text-gray-500">{{ $client->photos->count() }} photos</p>
                    </div>
                    <button type="button" class="group bg-white border border-indigo-100 hover:border-indigo-300 text-indigo-600 hover:text-indigo-700 p-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-300" onclick="openFilePicker()" title="Ajouter une photo">
                        <i class="fas fa-plus transform group-hover:rotate-90 transition-transform duration-300"></i>
                    </button>
                </div>

                
                @php
                    $firstPhoto = $client->photos->first();
                    $selectedPath = $firstPhoto ? asset('storage/'.$firstPhoto->cheminphoto) : null;
                    $selectedId = $firstPhoto ? $firstPhoto->idphotoclient : null;
                @endphp

                <div class="p-6 pb-2">
                    <div class="w-full aspect-square rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shadow-inner relative group">
                        @if($firstPhoto)
                            <img id="selectedPhoto" src="{{ $selectedPath }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            
                            
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex justify-between items-end">
                                <span class="text-white text-xs font-mono opacity-80" id="selectedMeta">IMG #{{ $selectedId }}</span>
                            </div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                                <div class="w-16 h-16 rounded-full bg-indigo-50 flex items-center justify-center mb-3">
                                    <i class="fas fa-images text-2xl text-indigo-300"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-500">La galerie est vide</span>
                                <button onclick="openFilePicker()" class="mt-2 text-xs text-indigo-600 font-bold hover:underline">Ajouter une première photo</button>
                            </div>
                        @endif
                    </div>
                </div>

                
                <div class="flex-1 overflow-y-auto px-6 pb-6 custom-scrollbar">
                    <div class="grid grid-cols-3 gap-3">
                        
                        <button type="button" class="aspect-square rounded-xl border-2 border-dashed border-gray-300 hover:border-indigo-500 hover:bg-indigo-50 flex flex-col items-center justify-center text-gray-400 group transition-all duration-200" onclick="openFilePicker()">
                            <i class="fas fa-cloud-upload-alt text-xl mb-1 group-hover:scale-110 transition-transform"></i>
                            <span class="text-[10px] font-bold uppercase">Ajouter</span>
                        </button>

                        @foreach($client->photos as $p)
                            <div class="relative group aspect-square rounded-xl overflow-hidden cursor-pointer shadow-sm hover:shadow-md transition-all duration-200 ring-2 ring-transparent hover:ring-indigo-400 ring-offset-1">
                                <img src="{{ asset('storage/'.$p->cheminphoto) }}" 
                                     class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110" 
                                     onclick="selectPhoto(this)"
                                     data-full="{{ asset('storage/'.$p->cheminphoto) }}"
                                     data-id="{{ $p->idphotoclient }}">
                                
                                
                                <form method="POST" action="{{ route('client.profil.photos.destroy', $p->idphotoclient) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cette photo ?');" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                                    @csrf @method('DELETE')
                                    <button class="bg-white text-red-500 hover:text-white hover:bg-red-500 rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-sm transition-colors">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                
                                
                                <div class="absolute inset-0 bg-indigo-900/0 group-hover:bg-indigo-900/10 pointer-events-none transition-colors"></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <form id="uploadForm" method="POST" action="{{ route('client.profil.photos.store') }}" enctype="multipart/form-data" class="hidden">
                    @csrf
                    <input id="photoInput" type="file" name="photo" accept="image/*">
                </form>
            </div>
        </div>
    </div>
</div>


<div id="cropModal" class="fixed inset-0 bg-gray-900/95 hidden items-center justify-center p-4 z-[100] backdrop-blur-sm transition-opacity">
    <div class="bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden flex flex-col max-h-[90vh] border border-gray-700 animate-scale-in">
        
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center bg-gray-800">
            <h3 class="font-bold text-lg text-white flex items-center">
                <i class="fas fa-crop-alt mr-2 text-indigo-400"></i> Recadrer l'image
            </h3>
            <button type="button" class="text-gray-400 hover:text-white transition-colors" onclick="closeCropModal()">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="relative bg-black flex-1 overflow-hidden flex items-center justify-center min-h-[300px]">
            <img id="cropImage" src="" class="max-w-full max-h-[60vh] block">
        </div>

        <div class="p-6 border-t border-gray-700 bg-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex gap-2">
                <button type="button" class="p-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors" onclick="zoomCrop(0.1)" title="Zoom avant"><i class="fas fa-search-plus"></i></button>
                <button type="button" class="p-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors" onclick="zoomCrop(-0.1)" title="Zoom arrière"><i class="fas fa-search-minus"></i></button>
                <button type="button" class="px-4 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 font-medium text-sm transition-colors" onclick="resetCrop()">Réinitialiser</button>
            </div>
            <button type="button" class="w-full md:w-auto px-8 py-3 bg-indigo-600 text-white font-bold rounded-lg shadow-lg hover:bg-indigo-500 hover:shadow-indigo-500/30 transition-all transform active:scale-95" onclick="applyCropAndUpload()">
                <i class="fas fa-check mr-2"></i> Valider & Téléverser
            </button>
        </div>
    </div>
</div>


<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script nonce="{{ $cspNonce }}">
    /* --- TÉLÉPHONE INTERNATIONAL --- */
    const input = document.querySelector("#phone");
    const errorMsg = document.querySelector("#error-msg");
    const validMsg = document.querySelector("#valid-msg");
    const fullPhoneInput = document.querySelector("#tel_full");

    const iti = window.intlTelInput(input, {
        preferredCountries: ['fr', 'be', 'ch', 'ca'],
        separateDialCode: true,
        initialCountry: "auto",
        geoIpLookup: function(callback) {
            fetch('https://ipinfo.io/json?token=YOUR_TOKEN', { headers: { 'Accept': 'application/json' }})
              .then((resp) => resp.json())
              .then((resp) => { callback(resp.country); })
              .catch(() => { callback('fr'); });
        },
    });

    const resetPhoneUI = () => {
        input.classList.remove("border-red-500", "focus:border-red-500");
        errorMsg.classList.add("hidden");
        validMsg.classList.add("hidden");
    };

    const validatePhone = () => {
        resetPhoneUI();
        if (input.value.trim()) {
            if (iti.isValidNumber()) {
                validMsg.classList.remove("hidden");
                fullPhoneInput.value = iti.getNumber();
            } else {
                input.classList.add("border-red-500", "focus:border-red-500");
                errorMsg.classList.remove("hidden");
                fullPhoneInput.value = input.value; 
            }
        }
    };

    input.addEventListener('blur', validatePhone);
    input.addEventListener('change', resetPhoneUI);
    input.addEventListener('keyup', () => { resetPhoneUI(); });

    document.getElementById('profilForm').addEventListener('submit', function() {
        fullPhoneInput.value = iti.getNumber();
    });


    /* --- AUTOCOMPLETION ADRESSE --- */
    const addressInput = document.getElementById('address-input');
    const suggestionsList = document.getElementById('address-suggestions');
    const postalInput = document.getElementById('postal-input');
    const cityInput = document.getElementById('city-input');
    let timeout = null;

    addressInput.addEventListener('input', function() {
        const query = this.value;
        if (query.length < 3) {
            suggestionsList.classList.add('hidden');
            return;
        }

        clearTimeout(timeout);
        timeout = setTimeout(() => {
            fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                .then(response => response.json())
                .then(data => {
                    suggestionsList.innerHTML = '';
                    if (data.features.length > 0) {
                        suggestionsList.classList.remove('hidden');
                        data.features.forEach(feature => {
                            const li = document.createElement('li');
                            li.className = 'px-4 py-3 hover:bg-indigo-50 cursor-pointer text-sm text-gray-700 border-b border-gray-50 last:border-0 transition-colors flex items-center';
                            li.innerHTML = `<i class="fas fa-map-pin text-gray-400 mr-3 text-xs"></i> ${feature.properties.label}`;
                            li.addEventListener('click', () => {
                                addressInput.value = feature.properties.name;
                                postalInput.value = feature.properties.postcode;
                                cityInput.value = feature.properties.city;
                                suggestionsList.classList.add('hidden');
                            });
                            suggestionsList.appendChild(li);
                        });
                    } else {
                        suggestionsList.classList.add('hidden');
                    }
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!addressInput.contains(e.target) && !suggestionsList.contains(e.target)) {
            suggestionsList.classList.add('hidden');
        }
    });


    /* --- GESTION IMAGES & CROPPER --- */
    let cropper = null;
    const photoInput = document.getElementById('photoInput');
    const cropModal = document.getElementById('cropModal');
    const cropImage = document.getElementById('cropImage');
    const uploadForm = document.getElementById('uploadForm');

    function openFilePicker() { photoInput.click(); }

    photoInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                cropImage.src = e.target.result;
                openCropModal();
            };
            reader.readAsDataURL(file);
        }
    });

    function openCropModal() {
        cropModal.classList.remove('hidden');
        cropModal.classList.add('flex');
        // Petit délai pour assurer que l'image est chargée dans le DOM
        setTimeout(() => {
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImage, {
                aspectRatio: 1, 
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                responsive: true,
                background: false,
                guides: true,
                highlight: true,
            });
        }, 100);
    }

    function closeCropModal() {
        cropModal.classList.add('hidden');
        cropModal.classList.remove('flex');
        if (cropper) { cropper.destroy(); cropper = null; }
        photoInput.value = '';
    }

    function zoomCrop(delta) { if(cropper) cropper.zoom(delta); }
    function resetCrop() { if(cropper) cropper.reset(); }

    function selectPhoto(btn) {
        const full = btn.getAttribute('data-full');
        const id = btn.getAttribute('data-id');
        const mainImg = document.getElementById('selectedPhoto');
        
        // Animation simple de changement
        mainImg.style.opacity = '0.5';
        setTimeout(() => {
            mainImg.src = full;
            mainImg.style.opacity = '1';
            document.getElementById('selectedMeta').innerText = 'IMG #' + id;
        }, 200);
    }

    function applyCropAndUpload() {
        if (!cropper) return;
        cropper.getCroppedCanvas({ width: 800, height: 800, fillColor: '#fff' }).toBlob((blob) => {
            const dt = new DataTransfer();
            dt.items.add(new File([blob], 'photo_cropped.jpg', { type: 'image/jpeg' }));
            photoInput.files = dt.files;
            uploadForm.submit();
        }, 'image/jpeg', 0.9);
    }
</script>
@endsection