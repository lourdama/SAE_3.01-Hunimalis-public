@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
<style nonce="{{ $cspNonce }}">
    .iti { width: 100%; }
    .iti input.border-red-500 { border-color: #ef4444 !important; }
</style>

<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gray-50">
    <div class="sm:mx-auto sm:w-full sm:max-w-2xl">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Inscription Professionnel
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Rejoignez le réseau Hunimalis et développez votre activité.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border-t-4 border-indigo-600">
            
            <form class="space-y-6" action="{{ route('professionnel.store') }}" method="POST" id="proForm">
                @csrf

                <div class="bg-gray-50 p-4 rounded-md mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Identité du Responsable</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Civilité</label>
                            <select name="civilite" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="Monsieur" {{ old('civilite') == 'Monsieur' ? 'selected' : '' }}>Monsieur</option>
                                <option value="Madame" {{ old('civilite') == 'Madame' ? 'selected' : '' }}>Madame</option>
                            </select>
                        </div>
                        
                        <div class="hidden md:block"></div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                            <input type="text" name="nompro" value="{{ old('nompro') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase 
                                @error('nompro') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('nompro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prénom</label>
                            <input type="text" name="prenompro" value="{{ old('prenompro') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm capitalize
                                @error('prenompro') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('prenompro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-md mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informations de l'Établissement</h3>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom de l'établissement</label>
                            <input type="text" name="nometablissement" value="{{ old('nometablissement') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                                @error('nometablissement') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('nometablissement') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone Professionnel</label>
                            <input type="tel" id="phone" value="{{ old('telpro') }}"
                                class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-indigo-500 
                                @error('telpro') border-red-500 text-red-900 @else border-gray-300 @enderror" 
                                placeholder="04 50 00 00 00">
                            
                            <input type="hidden" name="telpro" id="telpro_full" value="{{ old('telpro') }}">
                            
                            <p id="phone-error" class="text-red-500 text-xs mt-1 hidden">Numéro de téléphone invalide.</p>
                            @error('telpro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Numéro SIRET</label>
                            <input type="text" name="siretpro" value="{{ old('siretpro') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                                @error('siretpro') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('siretpro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Numéro TVA (Optionnel)</label>
                            <input type="text" name="numtva" value="{{ old('numtva') }}" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">RIB (IBAN)</label>
                            <input type="text" name="ribpro" value="{{ old('ribpro') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                                @error('ribpro') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('ribpro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-md mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Localisation</h3>
                    
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700">Rue</label>
                        <input type="text" name="adresserue" value="{{ old('adresserue') }}" required 
                            class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                            @error('adresserue') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror" 
                            placeholder="Commencez à taper l'adresse...">
                        @error('adresserue') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Code Postal</label>
                            <input type="text" name="adressecp" value="{{ old('adressecp') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                                @error('adressecp') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('adressecp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Ville</label>
                            <input type="text" name="adresseville" value="{{ old('adresseville') }}" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase
                                @error('adresseville') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                            @error('adresseville') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-md mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Compte de Connexion</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Adresse Email</label>
                        <input type="email" name="emailpro" value="{{ old('emailpro') }}" required 
                            class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                            @error('emailpro') border-red-500 text-red-900 placeholder-red-300 @else border-gray-300 @enderror">
                        @error('emailpro') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                            <input type="password" name="password" required 
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm
                                @error('password') border-red-500 @else border-gray-300 @enderror">
                            <p class="text-xs text-gray-500 mt-1">Min. 12 caractères, Maj, Min, Chiffre, Spécial.</p>
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Confirmer mot de passe</label>
                            <input type="password" name="password_confirmation" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                            Déjà inscrit ? Se connecter
                        </a>
                    </div>

                    <button type="submit" class="w-full sm:w-auto flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Valider l'inscription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script nonce="{{ $cspNonce }}" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    
    const addressInput = document.querySelector('input[name="adresserue"]');
    const cpInput = document.querySelector('input[name="adressecp"]');
    const cityInput = document.querySelector('input[name="adresseville"]');

    if (addressInput) {
        let list = document.createElement('ul');
        list.style.cssText = "position:absolute; z-index:1000; background:white; border:1px solid #ccc; width:100%; max-height:200px; overflow-y:auto; list-style:none; padding:0; margin:0; left:0; top:100%;";
        addressInput.parentNode.style.position = "relative";
        addressInput.parentNode.appendChild(list);

        addressInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length > 3) {
                fetch(`https://api-adresse.data.gouv.fr/search/?q=${query}&limit=5`)
                    .then(r => r.json())
                    .then(data => {
                        list.innerHTML = '';
                        data.features.forEach(feature => {
                            let li = document.createElement('li');
                            li.textContent = feature.properties.label;
                            li.style.cssText = "padding:8px; cursor:pointer; border-bottom:1px solid #eee;";
                            li.addEventListener('click', () => {
                                addressInput.value = feature.properties.name;
                                cpInput.value = feature.properties.postcode;
                                cityInput.value = feature.properties.city;
                                list.innerHTML = '';
                            });
                            list.appendChild(li);
                        });
                    });
            } else {
                list.innerHTML = '';
            }
        });
        document.addEventListener('click', (e) => {
            if (e.target !== addressInput) list.innerHTML = '';
        });
    }

    const phoneInput = document.querySelector("#phone");
    const phoneError = document.querySelector("#phone-error");
    const hiddenPhoneInput = document.querySelector("#telpro_full");
    const form = document.querySelector("#proForm");

    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "fr",
        preferredCountries: ["fr", "ch", "be", "ca"],
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    form.addEventListener('submit', function(e) {
        if (phoneInput.value.trim()) {
            if (iti.isValidNumber()) {
                hiddenPhoneInput.value = iti.getNumber();
                phoneError.classList.add('hidden');
                phoneInput.classList.remove('border-red-500');
            } else {
                e.preventDefault();
                phoneError.classList.remove('hidden');
                phoneInput.classList.add('border-red-500');
                phoneInput.focus();
            }
        }
    });

    phoneInput.addEventListener('keyup', function() {
        phoneError.classList.add('hidden');
        phoneInput.classList.remove('border-red-500');
    });
});
</script>
@endsection