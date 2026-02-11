@extends('layouts.app')

@section('header', 'Nouveau Client')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
<style nonce="{{ $cspNonce }}">
    .iti { width: 100%; } 
</style>

<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Informations du Propriétaire</h2>

    <form method="POST" action="{{ route('clients.store') }}" id="clientForm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nom</label>
                <input type="text" name="nompersonne" value="{{ old('nompersonne') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 uppercase @error('nompersonne') border-red-500 @else border-gray-300 @enderror" placeholder="DUPONT" required>
                @error('nompersonne') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Prénom</label>
                <input type="text" name="prenompersonne" value="{{ old('prenompersonne') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 capitalize @error('prenompersonne') border-red-500 @else border-gray-300 @enderror" placeholder="Jean" required>
                @error('prenompersonne') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-bold text-gray-700">Téléphone Mobile</label>
            <input type="tel" id="phone" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 border-gray-300" placeholder="06 12 34 56 78" required max="20" min="10">
            
            <input type="hidden" name="telclient" id="telclient_full" value="{{ old('telclient') }}">
            
            <p id="phone-error" class="text-red-500 text-xs mt-1 hidden">Numéro de téléphone invalide.</p>
            @error('telclient') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mt-8 mb-4 border-b pb-2">Identifiants de Connexion</h3>
        
        <div class="mb-4">
            <label class="block mb-2 text-sm font-bold text-gray-700">Adresse Email (Login)</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @else border-gray-300 @enderror" placeholder="client@email.com" required>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Mot de passe</label>
                <input type="password" name="password" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('password') border-red-500 @else border-gray-300 @enderror" required>
                <p class="text-xs text-gray-500 mt-1">12 caractères minimum (Norme RGPD).</p>
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" required>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mt-8 mb-4 border-b pb-2">Adresse Postale</h3>

        <div class="mb-4">
            <label class="block mb-2 text-sm font-bold text-gray-700">Rue</label>
            <input type="text" name="adresserue" value="{{ old('adresserue') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('adresserue') border-red-500 @else border-gray-300 @enderror" placeholder="12 rue des Fleurs">
            @error('adresserue') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Code Postal</label>
                <input type="text" name="adressecp" value="{{ old('adressecp') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('adressecp') border-red-500 @else border-gray-300 @enderror" placeholder="75000">
                @error('adressecp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-700">Ville</label>
                <input type="text" name="adresseville" value="{{ old('adresseville') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 uppercase @error('adresseville') border-red-500 @else border-gray-300 @enderror" placeholder="PARIS">
                @error('adresseville') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end mt-8">
            <a href="{{ route('clients.index') }}" class="mr-4 px-4 py-2 text-gray-500 hover:text-gray-700 font-medium">Annuler</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow transition">
                Créer le client
            </button>
        </div>
    </form>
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
    const hiddenPhoneInput = document.querySelector("#telclient_full");
    const form = document.querySelector("#clientForm");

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