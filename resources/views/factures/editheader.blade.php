@extends('layouts.app')

@section('header', 'Configuration de la Facture')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<style nonce="{{ $cspNonce }}">
    .iti { width: 100%; }
    .address-suggestions li:hover { background-color: #f3f4f6; color: #4f46e5; }
    /* Style pour indiquer visuellement le chargement */
    .loading-field { opacity: 0.6; cursor: wait; background-color: #f9fafb; }
    
    /* Style pour l'erreur */
    input.input-error { border-color: #ef4444; background-color: #fef2f2; }
    
    /* Bouton désactivé */
    button:disabled { opacity: 0.5; cursor: not-allowed; background-color: #9ca3af !important; }
</style>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('factures.index') }}" class="text-indigo-600 font-bold hover:underline flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux factures
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            <p class="font-bold">Oups ! Il y a des erreurs :</p>
            <ul class="list-disc ml-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Informations de l'entreprise</h2>
        </div>
        
        <form action="{{ route('factures.header.update') }}" method="POST" enctype="multipart/form-data" class="p-6" id="proForm">
            @csrf
            @method('PUT')

            
            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <label class="block text-sm font-bold text-gray-700 mb-3">Logo de l'entreprise</label>
                <div class="flex items-start gap-6">
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-32 h-32 bg-white border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center overflow-hidden shadow-sm relative">
                            <img id="logoPreview" 
                                 src="{{ $logoUrl ?? '' }}" 
                                 alt="Aperçu" 
                                 class="max-w-full max-h-full object-contain {{ empty($logoUrl) ? 'hidden' : '' }}">
                            
                            <div id="logoPlaceholder" class="text-gray-400 text-center {{ !empty($logoUrl) ? 'hidden' : '' }}">
                                <i class="fas fa-image text-3xl mb-1"></i><br>
                                <span class="text-xs">Aucun logo</span>
                            </div>
                        </div>

                        <button type="button" id="btnDeleteLogo" class="text-red-600 text-xs font-bold hover:underline {{ empty($logoUrl) ? 'hidden' : '' }}">
                            <i class="fas fa-trash"></i> Supprimer le logo
                        </button>
                        <input type="hidden" name="delete_logo" id="inputDeleteLogo" value="0">
                    </div>

                    <div class="flex-1">
                        <input type="file" name="logo" id="logoInput" accept="image/png, image/jpeg, image/jpg, image/webp"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                        <p class="text-xs text-gray-500 mt-2">Formats : PNG, JPG. Max 2Mo.</p>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nom de l'établissement *</label>
                    <input type="text" name="nometablissement" id="nometablissement" value="{{ old('nometablissement', $pro->nometablissement) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">SIRET * (14 chiffres)</label>
                    
                    <input type="text" name="siretpro" id="siretInput" 
                           value="{{ old('siretpro', $pro->siretpro) }}" 
                           data-original="{{ $pro->siretpro }}"
                           maxlength="14" minlength="14" 
                           pattern="\d{14}"
                           title="Le SIRET doit contenir exactement 14 chiffres."
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" 
                           required placeholder="Ex: 12345678900012">
                    
                    
                    <p id="siret-error" class="text-xs text-red-600 mt-1 hidden font-bold"><i class="fas fa-exclamation-circle"></i> Ce numéro de SIRET est introuvable.</p>
                    <p id="siret-info" class="text-xs text-gray-500 mt-1">Remplissage automatique des infos au 14ème chiffre.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email (Facture) *</label>
                    <input type="email" name="emailpro" value="{{ old('emailpro', $pro->emailpro) }}" 
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" 
                           required
                           pattern="[^@\s]+@[^@\s]+\.[^@\s]+"
                           title="L'adresse email doit contenir un '@' et un point (ex: contact@domaine.com)">
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Téléphone</label>
                    <input type="tel" id="phone" 
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" 
                           value="{{ old('telpro', $pro->telpro) }}"
                           pattern="^[\d\+\s\-]{10,20}$"
                           title="Le numéro de téléphone doit comporter au moins 10 chiffres.">
                    
                    <input type="hidden" name="telpro" id="telpro_full" value="{{ old('telpro', $pro->telpro) }}">
                    <span id="phone-error" class="hidden text-red-500 text-xs mt-1 block">Numéro invalide</span>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Numéro TVA Intracommunautaire</label>
                <input type="text" name="numtva" value="{{ old('numtva', $pro->numtva) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border">
            </div>

            <div class="border-t pt-6 mt-6">
                <h3 class="text-lg font-bold mb-4 text-gray-700 flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-indigo-500"></i> Adresse Postale
                </h3>
                
                <div class="mb-4 relative">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Rue *</label>
                    <input type="text" name="adresserue" id="adresserue" value="{{ old('adresserue', $pro->adresserue) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" required placeholder="Tapez votre adresse..." autocomplete="off">
                </div>

                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Code Postal *</label>
                        <input type="text" name="adressecp" id="adressecp" value="{{ old('adressecp', $pro->adressecp) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" required readonly>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ville *</label>
                        <input type="text" name="adresseville" id="adresseville" value="{{ old('adresseville', $pro->adresseville) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" required readonly>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" id="btnSubmit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-md transition-all transform hover:scale-105">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>

<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    
    // --- 0. ANTI-ENTRÉE (Empêcher l'envoi auto) ---
    const proForm = document.getElementById('proForm');
    // Sélection du bouton de soumission
    const btnSubmit = document.getElementById('btnSubmit');

    proForm.addEventListener('keydown', function(event) {
        if(event.key === 'Enter') {
            event.preventDefault(); // On stop l'action par défaut (l'envoi)
            return false;
        }
    });

    // --- FONCTION UTILITAIRE : Joli Texte (Title Case) ---
    function toTitleCase(str) {
        if (!str) return '';
        return str.toLowerCase().split(' ').map(function(word) {
            return (word.charAt(0).toUpperCase() + word.slice(1));
        }).join(' ');
    }

    // --- 1. GESTION LOGO ---
    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');
    const logoPlaceholder = document.getElementById('logoPlaceholder');
    const btnDelete = document.getElementById('btnDeleteLogo');
    const inputDelete = document.getElementById('inputDeleteLogo');

    if(logoInput) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    logoPreview.src = event.target.result;
                    logoPreview.classList.remove('hidden');
                    if(logoPlaceholder) logoPlaceholder.classList.add('hidden');
                    if(btnDelete) btnDelete.classList.remove('hidden');
                    inputDelete.value = "0"; 
                }
                reader.readAsDataURL(file);
            }
        });
    }

    if(btnDelete) {
        btnDelete.addEventListener('click', function() {
            logoPreview.src = "";
            logoPreview.classList.add('hidden');
            if(logoPlaceholder) logoPlaceholder.classList.remove('hidden');
            logoInput.value = "";
            inputDelete.value = "1";
            this.classList.add('hidden');
        });
    }

    // --- 2. API ADRESSE ---
    const addressInput = document.getElementById('adresserue');
    const cpInput = document.getElementById('adressecp');
    const cityInput = document.getElementById('adresseville');

    if (addressInput) {
        let list = document.createElement('ul');
        list.className = "address-suggestions";
        list.style.cssText = "position:absolute; z-index:1000; background:white; border:1px solid #ccc; width:100%; max-height:200px; overflow-y:auto; list-style:none; padding:0; margin:0; left:0; top:100%; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);";
        addressInput.parentNode.style.position = "relative";
        addressInput.parentNode.appendChild(list);

        addressInput.addEventListener('input', function() {
            const query = this.value;
            // On ne lance pas si c'est le remplissage auto (via classe loading-field)
            if (query.length > 3 && !addressInput.classList.contains('loading-field')) {
                fetch(`https://api-adresse.data.gouv.fr/search/?q=${query}&limit=5`)
                    .then(r => r.json())
                    .then(data => {
                        list.innerHTML = '';
                        data.features.forEach(feature => {
                            let li = document.createElement('li');
                            li.textContent = feature.properties.label;
                            li.style.cssText = "padding:10px; cursor:pointer; border-bottom:1px solid #eee; font-size:14px;";
                            li.addEventListener('click', () => {
                                addressInput.value = feature.properties.name;
                                cpInput.value = feature.properties.postcode;
                                cityInput.value = feature.properties.city;
                                list.innerHTML = '';
                            });
                            list.appendChild(li);
                        });
                    });
            } else { list.innerHTML = ''; }
        });
        document.addEventListener('click', (e) => { if (e.target !== addressInput) list.innerHTML = ''; });
    }

    // --- 3. TELEPHONE ---
    const phoneInput = document.querySelector("#phone");
    const phoneError = document.querySelector("#phone-error");
    const hiddenPhoneInput = document.querySelector("#telpro_full");

    if (phoneInput) {
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "fr",
            preferredCountries: ["fr", "ch", "be"],
            separateDialCode: true,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });

        proForm.addEventListener('submit', function(e) {
            if (phoneInput.value.trim()) {
                if (iti.isValidNumber()) {
                    hiddenPhoneInput.value = iti.getNumber();
                    phoneError.classList.add('hidden');
                    phoneInput.classList.remove('border-red-500');
                } else {
                    e.preventDefault();
                    phoneInput.setCustomValidity("Le numéro de téléphone est invalide.");
                    phoneInput.reportValidity();
                    phoneError.classList.remove('hidden');
                    phoneInput.classList.add('border-red-500');
                    phoneInput.focus();
                }
            }
        });
        phoneInput.addEventListener('keyup', () => {
            phoneInput.setCustomValidity("");
            phoneError.classList.add('hidden');
            phoneInput.classList.remove('border-red-500');
        });
    }

    // --- 4. AUTO-REMPLISSAGE VIA SIRET + SÉCURITÉ ---
    const siretInput = document.getElementById('siretInput');
    const nameInput = document.getElementById('nometablissement');
    const siretError = document.getElementById('siret-error');
    const siretInfo = document.getElementById('siret-info');
    
    // On récupère le SIRET qui est déjà en BDD pour ne pas le bloquer
    const originalSiret = siretInput.getAttribute('data-original');
    
    if(siretInput) {
        siretInput.addEventListener('input', function() {
            // Nettoyage des espaces pour compter les vrais chiffres
            let siret = this.value.replace(/\s/g, '');
            
            // Si le champ n'est pas complet, on nettoie les erreurs mais on n'appelle pas l'API
            if(siret.length < 14) {
               siretInput.classList.remove('input-error');
               siretError.classList.add('hidden');
               siretInfo.classList.remove('hidden');
               btnSubmit.disabled = false; // On laisse le bouton actif tant que ce n'est pas fini
               return;
            }

            // On déclenche DÈS QUE la longueur fait 14 chiffres
            if(siret.length === 14 && /^\d+$/.test(siret)) {
                
                // CAS SPECIAL : Si c'est le SIRET d'origine (déjà en BDD), on autorise sans appeler l'API
                if(siret === originalSiret) {
                    btnSubmit.disabled = false;
                    siretInput.classList.remove('input-error');
                    siretError.classList.add('hidden');
                    siretInfo.classList.remove('hidden');
                    return;
                }

                // Indicateur visuel de chargement
                siretInput.classList.add('loading-field');
                nameInput.classList.add('loading-field');
                if(addressInput) addressInput.classList.add('loading-field');

                fetch(`https://recherche-entreprises.api.gouv.fr/search?q=${siret}`)
                    .then(response => response.json())
                    .then(data => {
                        // On retire le chargement
                        siretInput.classList.remove('loading-field');
                        nameInput.classList.remove('loading-field');
                        if(addressInput) addressInput.classList.remove('loading-field');

                        // VÉRIFICATION : Est-ce qu'on a trouvé une entreprise ?
                        if(data.results && data.results.length > 0) {
                            
                            // OUI -> SIRET VALIDE -> ON REMPLIT ET ON ACTIVE LE BOUTON
                            btnSubmit.disabled = false;
                            siretInput.classList.remove('input-error');
                            siretError.classList.add('hidden');
                            siretInfo.classList.remove('hidden');

                            const company = data.results[0];
                            
                            // 1. Remplir le NOM (Formaté)
                            if(nameInput) nameInput.value = toTitleCase(company.nom_complet);

                            // 2. Remplir l'ADRESSE (Siège) (TA LOGIQUE EXACTE CONSERVÉE)
                            const siege = company.siege;
                            if(siege) {
                                if(addressInput) {
                                    let street = (siege.numero_voie || '') + ' ' + (siege.type_voie || '') + ' ' + (siege.libelle_voie || '');
                                    addressInput.value = toTitleCase(street.trim());
                                }
                                if(cpInput) cpInput.value = siege.code_postal;
                                if(cityInput) cityInput.value = toTitleCase(siege.libelle_commune);
                            }
                        } else {
                            // NON -> SIRET INTROUVABLE -> ON BLOQUE LE BOUTON
                            btnSubmit.disabled = true;
                            siretInput.classList.add('input-error');
                            siretError.classList.remove('hidden'); // Affiche "SIRET introuvable"
                            siretInfo.classList.add('hidden');
                        }
                    })
                    .catch(err => {
                        console.error("Erreur API Siret", err);
                        // En cas d'erreur technique, on débloque par sécurité
                        siretInput.classList.remove('loading-field');
                        nameInput.classList.remove('loading-field');
                        if(addressInput) addressInput.classList.remove('loading-field');
                        btnSubmit.disabled = false;
                    });
            }
        });
    }

});
</script>
@endsection