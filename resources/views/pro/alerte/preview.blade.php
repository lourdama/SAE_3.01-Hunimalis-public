@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-magic mr-2 text-indigo-600"></i> Personnalisation & Prévisualisation
        </h2>
    
        <a href="{{ route('pro.alertes.race.form', ['race' => $targetRace ?? '']) }}" class="text-gray-500 hover:text-gray-700 font-semibold">
            <i class="fas fa-times mr-1"></i> Annuler
        </a>
    </div>

    <form action="{{ route('pro.alertes.send') }}" method="POST" id="mainForm">
        @csrf
        
        <input type="hidden" name="race" value="{{ $targetRace ?? '' }}">
        
        @foreach($animaux as $animal)
            <input type="hidden" name="animal_ids[]" value="{{ $animal->idanimal }}">
        @endforeach

        <div class="flex flex-col lg:flex-row gap-6">
            
            
            <div class="w-full lg:w-1/3">
                <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100 h-full flex flex-col">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-700">Destinataires</h3>
                    </div>
                    
                    <div class="overflow-y-auto flex-grow" style="max-height: 600px;">
                        <ul class="divide-y divide-gray-100">
                            @foreach($animaux as $animal)
                                <li class="cursor-pointer hover:bg-indigo-50 transition p-3 client-item"
                                    onclick="updatePreview(this)"
                                    data-prenom="{{ $animal->client->personne->prenompersonne ?? 'Client' }}"
                                    data-nom="{{ $animal->client->personne->nompersonne ?? '' }}"
                                    data-animal="{{ $animal->nomanimal }}"
                                    data-email="{{ $animal->client->personne->email ?? ($animal->client->email ?? '') }}"
                                    data-race="{{ $animal->race->raceanimal ?? 'Non spécifiée' }}"
                                    data-espece="{{ strtolower($animal->espece->espece ?? 'animal') }}">
                                    
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <i class="fas fa-paw text-gray-400"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-gray-900">
                                                {{ $animal->client->personne->prenompersonne ?? '' }} 
                                                {{ $animal->client->personne->nompersonne ?? '' }}
                                            </p>
                                            <p class="text-xs text-indigo-600 font-semibold">
                                                {{ $animal->nomanimal }} 
                                                <span class="text-gray-400">({{ $animal->espece->espece ?? '?' }})</span>
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            
            <div class="w-full lg:w-2/3 flex flex-col gap-6">
                
                <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-pen-nib mr-2 text-indigo-600"></i> Rédiger le message
                    </h3>
                    
                    <div class="bg-blue-50 text-blue-800 text-xs p-3 rounded mb-4">
                        <strong>Variables :</strong> 
                        <code class="bg-white px-1 rounded font-bold">{NOM_ANIMAL}</code> 
                        <code class="bg-white px-1 rounded font-bold">{NOM_CLIENT}</code> 
                        <code class="bg-white px-1 rounded font-bold">{RACE}</code>
                        <code class="bg-white px-1 rounded font-bold">{ESPECE}</code>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Objet</label>
                            <input type="text" id="inputSujet" name="sujet" 
                                   value="Sécurité et prévention concernant votre {ESPECE} {NOM_ANIMAL}" 
                                   oninput="refreshSimulation()"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Contenu</label>
                            
                            
                            <textarea id="inputMessage" name="message_perso" rows="10" 
                                      oninput="refreshSimulation()"
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono text-sm">Bonjour {NOM_CLIENT},

En tant que professionnel de santé animale, je me permets de vous contacter au sujet de votre {ESPECE}, {NOM_ANIMAL}.

Compte tenu de sa race ({RACE}) ou de son caractère, nous tenons à vous rappeler les règles essentielles de sécurité et de prévention :

- Vous êtes responsable de la maîtrise de votre animal en toutes circonstances pour éviter tout incident.
- Veillez à prévenir tout risque d'agression (morsures, griffures) envers les personnes ou autres animaux.
- Assurez-vous d'être en conformité avec la réglementation locale concernant la détention de cette espèce.
- Vérifiez que votre assurance responsabilité civile couvre bien les dommages que pourrait causer {NOM_ANIMAL}.

La sécurité est l'affaire de tous.

Cordialement,

L'équipe Hunimalis</textarea>
                        </div>
                    </div>
                </div>

                
                <div class="bg-gray-800 rounded-xl p-6 shadow-xl text-white">
                    <h3 class="text-sm font-bold text-gray-300 mb-4 uppercase tracking-wider flex justify-between">
                        <span><i class="fas fa-eye mr-2"></i> Simulation</span>
                        <span id="previewEmailBadge" class="bg-gray-600 text-xs px-2 py-1 rounded normal-case">Cliquez à gauche</span>
                    </h3>
                    
                    <div class="bg-white text-gray-800 rounded-lg overflow-hidden shadow-inner">
                        <div class="bg-gray-100 border-b border-gray-200 p-3 text-sm">
                            <p><span class="text-gray-500 font-semibold w-16 inline-block">À :</span> <span id="previewEmail" class="text-indigo-600">...</span></p>
                            <p class="mt-1"><span class="text-gray-500 font-semibold w-16 inline-block">Objet :</span> <strong id="previewSujet">...</strong></p>
                        </div>
                        <div class="p-6 text-sm leading-relaxed whitespace-pre-wrap" id="previewCorps">Sélectionnez un client à gauche...</div>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" onclick="return confirm('Envoyer cet avertissement de sécurité ?')" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-8 rounded-lg shadow-lg text-lg w-full lg:w-auto">
                        <i class="fas fa-paper-plane mr-2"></i> Envoyer les {{ $animaux->count() }} e-mails
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script nonce="{{ $cspNonce }}">
    let currentClient = { nom: "...", animal: "...", race: "...", espece: "...", email: "..." };

    function updatePreview(element) {
        document.querySelectorAll('.client-item').forEach(el => el.classList.remove('bg-indigo-100', 'border-l-4', 'border-indigo-500'));
        element.classList.add('bg-indigo-100', 'border-l-4', 'border-indigo-500');

        currentClient.nom = element.getAttribute('data-prenom') + ' ' + element.getAttribute('data-nom');
        currentClient.animal = element.getAttribute('data-animal');
        currentClient.email = element.getAttribute('data-email');
        currentClient.race = element.getAttribute('data-race');
        currentClient.espece = element.getAttribute('data-espece');

        document.getElementById('previewEmailBadge').innerText = "Aperçu pour " + currentClient.nom;
        document.getElementById('previewEmail').innerText = currentClient.email;
        
        refreshSimulation();
    }

    function refreshSimulation() {
        let sujetRaw = document.getElementById('inputSujet').value;
        let corpsRaw = document.getElementById('inputMessage').value;

        document.getElementById('previewSujet').innerText = replaceVariables(sujetRaw);
        document.getElementById('previewCorps').innerText = replaceVariables(corpsRaw);
    }

    function replaceVariables(text) {
        return text
            .replace(/{NOM_ANIMAL}/g, currentClient.animal)
            .replace(/{NOM_CLIENT}/g, currentClient.nom)
            .replace(/{RACE}/g, currentClient.race)
            .replace(/{ESPECE}/g, currentClient.espece);
    }
</script>
@endsection