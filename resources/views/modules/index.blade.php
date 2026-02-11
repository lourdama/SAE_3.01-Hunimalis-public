@extends('layouts.app')

@section('header', 'Gestion des Abonnements')

@section('content')
<script nonce="{{ $cspNonce }}">
    function updateSummary() {
        let totalMonthly = 0;
        let selectedNames = [];
        
        const checkboxes = document.querySelectorAll('.module-checkbox:checked');
        
        checkboxes.forEach((checkbox) => {
            totalMonthly += parseFloat(checkbox.dataset.price);
            selectedNames.push(checkbox.dataset.name);
        });

        document.getElementById('total-monthly').innerText = totalMonthly.toFixed(2) + ' €';
        document.getElementById('total-yearly').innerText = (totalMonthly * 12).toFixed(2) + ' €';
        
        document.getElementById('selected-count').innerText = selectedNames.length;

        const summaryBox = document.getElementById('summary-card');
        if (selectedNames.length > 0) {
            summaryBox.classList.remove('opacity-50', 'pointer-events-none');
            summaryBox.classList.add('opacity-100');
        } else {
            summaryBox.classList.add('opacity-50', 'pointer-events-none');
            summaryBox.classList.remove('opacity-100');
        }
    }
</script>

<div class="flex flex-col lg:flex-row gap-6">

    <div class="w-full lg:w-1/2 flex flex-col gap-6">
        
        <form action="{{ route('modules.subscribe') }}" method="POST" id="subscribeForm">
            @csrf
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-indigo-50 flex justify-between items-center">
                    <h3 class="text-indigo-800 font-bold">Ajouter des modules</h3>
                    <span class="text-xs text-indigo-500 font-semibold uppercase">Disponible</span>
                </div>
                
                @if($availableModules->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        <i class="fas fa-check-circle text-4xl text-green-400 mb-3"></i><br>
                        Vous possédez déjà tous les modules disponibles !
                    </div>
                @else
                    <table class="min-w-full leading-normal">
                        <tbody class="divide-y divide-gray-200">
                            @foreach($availableModules as $module)
                            <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="document.getElementById('mod_{{ $module->idmodule }}').click()">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input type="checkbox" 
                                                   name="modules[]" 
                                                   value="{{ $module->idmodule }}" 
                                                   id="mod_{{ $module->idmodule }}"
                                                   data-price="{{ $module->prixht }}"
                                                   data-name="{{ $module->libellemodule }}"
                                                   class="module-checkbox w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500"
                                                   onclick="event.stopPropagation(); updateSummary()">
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900">
                                                {{ $module->libellemodule }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Taxe: {{ $module->taxeapplicable }}%
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="block text-gray-800 font-bold">{{ number_format($module->prixht, 2) }} €</span>
                                    <span class="text-xs text-gray-500">HT / mois</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </form>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-green-50 flex justify-between items-center">
                <h3 class="text-green-800 font-bold">Mes modules actifs</h3>
                <i class="fas fa-check-circle text-green-600"></i>
            </div>
            
            @if($myModules->isEmpty())
                <div class="p-6 text-center text-sm text-gray-500">
                    Aucun abonnement actif pour le moment.
                </div>
            @else
                <div class="grid grid-cols-1 divide-y">
                    @foreach($myModules as $myMod)
                    <div class="p-4 flex justify-between items-center hover:bg-gray-50">
                        <div class="flex items-center">
                             <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-3">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                            <span class="font-medium text-gray-700">{{ $myMod->libellemodule }}</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-xs bg-green-100 text-green-800 py-1 px-2 rounded">Actif</span>

                            <form action="{{ route('modules.unsubscribe', $myMod->idmodule) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir résilier ce module ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-100 hover:bg-red-200 text-red-700 py-1 px-3 rounded font-semibold transition duration-150">
                                    <i class="fas fa-times-circle mr-1"></i> Résilier
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <div class="w-full lg:w-1/2 flex flex-col gap-6">

        <div id="summary-card" class="bg-white border-2 border-indigo-100 shadow-lg rounded-xl overflow-hidden opacity-50 pointer-events-none transition-all duration-300">
            <div class="bg-gray-900 text-white text-center py-3 font-bold tracking-wider">
                RÉCAPITULATIF
            </div>
            <div class="p-6 text-center">
                <p class="text-gray-500 text-sm mb-2">Vous avez sélectionné <span id="selected-count" class="font-bold text-indigo-600">0</span> module(s)</p>
                
                <div class="flex justify-center items-center gap-4 mb-6">
                    <div class="text-center">
                        <span id="total-monthly" class="block text-3xl font-bold text-gray-800">0.00 €</span>
                        <span class="text-xs text-gray-500 uppercase">Par mois (HT)</span>
                    </div>
                    <div class="h-8 w-px bg-gray-300"></div>
                    <div class="text-center">
                        <span id="total-yearly" class="block text-3xl font-bold text-indigo-600">0.00 €</span>
                        <span class="text-xs text-indigo-500 uppercase">Par an (HT)</span>
                    </div>
                </div>

                <div class="bg-gray-50 rounded p-4 mb-6 text-left">
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Activation immédiate</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Facturation mensuelle ou annuelle</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Support technique inclus</li>
                    </ul>
                </div>

                
                <div class="mb-6 text-left border-t border-gray-100 pt-4">
                    <label class="inline-flex items-start cursor-pointer">
                        <div class="flex items-center h-5">
                            <input type="checkbox" id="cgv-checkbox" class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer transition">
                        </div>
                        <span class="ml-2 text-sm text-gray-700 select-none">
                            J'ai lu et j'accepte les <a href="{{ route('legal.cgv') }}" target="_blank" class="text-indigo-600 font-bold hover:underline">Conditions Générales de Vente</a> et les conditions d'abonnement.
                        </span>
                    </label>
                </div>

                
                <button type="submit" id="subscribe-btn" form="subscribeForm" disabled
                        class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg shadow-md transform transition opacity-50 cursor-not-allowed">
                    SOUSCRIRE MAINTENANT
                </button>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden border-l-4 border-blue-500">
            <div class="p-4 bg-blue-50 flex justify-between items-center border-b border-blue-100">
                <h3 class="text-blue-800 font-bold">Ma Cotisation Actuelle</h3>
                <i class="fas fa-file-invoice-dollar text-blue-500 text-xl"></i>
            </div>
            
            <div class="p-6 grid grid-cols-2 gap-4">
                
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="block text-gray-500 text-xs uppercase font-semibold">Mensuel (HT)</span>
                    <span class="block text-xl font-bold text-gray-800">{{ number_format($currentTotalHT, 2) }} €</span>
                </div>
        
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="block text-gray-500 text-xs uppercase font-semibold">Mensuel (TTC)</span>
                    <span class="block text-xl font-bold text-blue-600">{{ number_format($currentTotalTTC, 2) }} €</span>
                </div>
        
                <div class="col-span-2 mt-2 pt-4 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Annuel Estimé (HT) :</span>
                    <span class="font-bold text-gray-900">{{ number_format($currentTotalHT * 12, 2) }} €</span>
                </div>
            </div>
        </div>

    </div>
</div>


<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('cgv-checkbox');
        const btn = document.getElementById('subscribe-btn');

        if(checkbox && btn) {
            checkbox.checked = false; // Reset au chargement

            checkbox.addEventListener('change', function() {
                if(this.checked) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    btn.classList.add('hover:bg-indigo-700', 'hover:-translate-y-1');
                } else {
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.classList.remove('hover:bg-indigo-700', 'hover:-translate-y-1');
                }
            });
        }
    });
</script>
@endsection