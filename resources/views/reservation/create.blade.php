@extends('layouts.app')

@section('header', 'Prendre Rendez-vous')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    
    <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-gray-100 mb-8">
        <div class="bg-indigo-600 px-6 py-6 text-white text-center">
            <h2 class="text-2xl font-bold mb-1">📅 Demande de Rendez-vous</h2>
            <p class="opacity-90">Chez <span class="font-bold">{{ $pro->nometablissement }}</span></p>
        </div>

        <div class="p-8">
            
            <form action="{{ route('client.reservation.create', $pro->idpro) }}" method="GET" class="mb-8 border-b pb-8">
                <h3 class="text-lg font-bold text-gray-700 mb-4">1. Vérifier les disponibilités</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Prestation</label>
                        <select name="idprestation" class="w-full bg-gray-50 border border-gray-300 rounded py-2 px-3 focus:ring-2 focus:ring-indigo-500" required>
                            <option value="" disabled selected>-- Choisir un soin --</option>
                            @foreach($pro->prestations as $prestation)
                                <option value="{{ $prestation->idprestation }}" 
                                    {{ request('idprestation') == $prestation->idprestation ? 'selected' : '' }}>
                                    {{ $prestation->nomprestation }} ({{ $prestation->dureeenminute }} min)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Date souhaitée</label>
                        <input type="date" name="date_rdv" value="{{ request('date_rdv') }}" 
                               min="{{ date('Y-m-d') }}"
                               class="w-full bg-gray-50 border border-gray-300 rounded py-2 px-3 focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <div class="mt-4 text-right">
                    <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded hover:bg-indigo-700 transition">
                        🔍 Voir les créneaux
                    </button>
                </div>
            </form>

            @if(isset($messageInfo) && $messageInfo)
                <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4 mb-6">
                    <p class="font-bold">Information :</p>
                    <p>{{ $messageInfo }}</p>
                </div>
            @endif

            @if(isset($creneauxParEmploye) && count($creneauxParEmploye) > 0)
                
                <h3 class="text-lg font-bold text-gray-700 mb-4">2. Choisissez un créneau</h3>
                
                <div class="grid grid-cols-1 gap-6 mb-8">
                    @foreach($creneauxParEmploye as $groupe)
                        <div class="border rounded-lg p-4 bg-gray-50">
                            <div class="flex items-center mb-3">
                                <div class="bg-blue-100 text-blue-800 font-bold rounded-full w-8 h-8 flex items-center justify-center mr-3">
                                    {{ substr($groupe['employe']->prenom, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $groupe['employe']->prenom }} {{ $groupe['employe']->nom }}</h4>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @foreach($groupe['slots'] as $heure)
                                    <button type="button" 
                                            onclick="choisirCreneau('{{ $groupe['employe']->idemploye }}', '{{ $heure }}')"
                                            class="bg-white border border-green-500 text-green-600 font-mono py-2 px-3 rounded hover:bg-green-600 hover:text-white transition font-bold text-sm">
                                        {{ $heure }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="zone-confirmation" class="hidden bg-green-50 border border-green-200 rounded-xl p-6 shadow-inner">
                    <h3 class="text-xl font-bold text-green-800 mb-4 flex items-center">
                        ✅ Confirmer le Rendez-vous
                    </h3>
                    
                    <form action="{{ route('client.reservation.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="idpro" value="{{ $pro->idpro }}">
                        <input type="hidden" name="idprestation" value="{{ request('idprestation') }}">
                        <input type="hidden" name="date_rdv" value="{{ request('date_rdv') }}">
                        
                        <input type="hidden" name="heure_rdv" id="input-heure">
                        <input type="hidden" name="idemploye" id="input-employe">

                        <div class="mb-4 text-gray-800">
                            Vous avez sélectionné un créneau à <span id="span-heure" class="font-bold text-xl">--:--</span>.
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Pour quel animal ?</label>
                            <select name="idanimal" class="w-full border-gray-300 rounded p-2 bg-white" required>
                                <option value="" disabled selected>-- Choisir --</option>
                                @foreach($animaux as $animal)
                                    <option value="{{ $animal->idanimal }}">{{ $animal->nomanimal }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Remarques (optionnel)</label>
                            <textarea name="remarques" rows="2" class="w-full border-gray-300 rounded p-2 bg-white"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 shadow-md transition transform hover:scale-105">
                            Confirmer la réservation
                        </button>
                    </form>
                </div>

                <script nonce="{{ $cspNonce }}">
                    function choisirCreneau(idEmploye, heure) {
                        document.getElementById('input-employe').value = idEmploye;
                        document.getElementById('input-heure').value = heure;
                        
                        document.getElementById('span-heure').innerText = heure;
                        
                        const zone = document.getElementById('zone-confirmation');
                        zone.classList.remove('hidden');
                        
                        zone.scrollIntoView({ behavior: 'smooth' });
                    }
                </script>

            @endif

        </div>
    </div>
</div>
@endsection