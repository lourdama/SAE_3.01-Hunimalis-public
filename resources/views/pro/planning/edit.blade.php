@extends('layouts.app')

@section('header')
    Modification des horaires : {{ $pro->nometablissement }}
@endsection

@section('content')
<div class="max-w-full mx-auto">
    
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6 bg-indigo-50 border-b border-indigo-100 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-indigo-900">Horaires d'ouverture</h2>
                <p class="text-indigo-600 text-sm">Définissez les créneaux ouverts au public. Les créneaux vides seront considérés comme fermés.</p>
            </div>
            <a href="{{ route('planning.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                <i class="fas fa-times mr-2"></i> Annuler
            </a>
        </div>

        <form action="{{ route('planning.update') }}" method="POST">
            @csrf
            <input type="hidden" name="pro_id" value="{{ $pro->idpro }}">
            
            <div class="overflow-x-auto p-6">
                <table class="w-full border-collapse select-none">
                    <thead>
                        <tr>
                            <th class="p-3 border bg-gray-50 w-24 text-gray-500 text-xs uppercase tracking-wider">
                                Heure
                            </th>
                            @foreach($jours as $jour)
                            <th class="p-3 border bg-gray-50 min-w-[120px]">
                                <div class="flex flex-col items-center">
                                    <span class="font-bold text-gray-800">{{ $jour->joursemaine }}</span>
                                    <button type="button" class="mt-2 text-xs text-indigo-600 hover:text-indigo-800 hover:underline toggle-col" data-col="{{ $jour->idjoursemaine }}">
                                        Journée entière
                                    </button>
                                </div>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($creneaux as $creneau)
                        <tr>
                            <td class="p-2 border bg-gray-50 font-mono text-center text-gray-600 font-semibold cursor-pointer hover:bg-gray-100 toggle-row">
                                {{ \Carbon\Carbon::parse($creneau->heuredebut)->format('H:i') }}
                                <span class="text-gray-400 text-xs block">
                                    {{ \Carbon\Carbon::parse($creneau->heurefin)->format('H:i') }}
                                </span>
                            </td>

                            @foreach($jours as $jour)
                                @php
                                    $isChecked = isset($planningActuel[$jour->idjoursemaine][$creneau->idcreneau]);
                                @endphp
                                <td class="border p-0 relative h-10 hover:bg-indigo-50 transition-colors">
                                    <label class="absolute inset-0 flex items-center justify-center cursor-pointer w-full h-full">
                                        <input type="checkbox" 
                                               name="slots[{{ $jour->idjoursemaine }}][{{ $creneau->idcreneau }}]" 
                                               class="slot-checkbox hidden"
                                               {{ $isChecked ? 'checked' : '' }}>
                                        
                                        <div class="slot-visual w-full h-full flex items-center justify-center transition-all duration-200 {{ $isChecked ? 'bg-indigo-500 text-white' : 'bg-transparent text-transparent' }}">
                                            @if($isChecked)
                                                <i class="fas fa-check text-xs"></i>
                                            @else
                                                <i class="fas fa-plus text-gray-200 opacity-0 group-hover:opacity-100"></i>
                                            @endif
                                        </div>
                                    </label>
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-between items-center border-t border-gray-200">
                <div class="text-xs text-gray-500">
                    <i class="fas fa-lightbulb text-yellow-500 mr-1"></i> Astuce : Cliquez sur une heure (à gauche) pour l'ouvrir toute la semaine.
                </div>
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition shadow-md">
                    <i class="fas fa-save mr-2"></i> Enregistrer les horaires
                </button>
            </div>
        </form>
    </div>
</div>

<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    
    function updateVisual(checkbox) {
        const visual = checkbox.nextElementSibling;
        if (checkbox.checked) {
            visual.classList.remove('bg-transparent', 'text-transparent');
            visual.classList.add('bg-indigo-500', 'text-white');
            visual.innerHTML = '<i class="fas fa-check text-xs"></i>';
        } else {
            visual.classList.add('bg-transparent', 'text-transparent');
            visual.classList.remove('bg-indigo-500', 'text-white');
            visual.innerHTML = '';
        }
    }

    const checkboxes = document.querySelectorAll('.slot-checkbox');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            updateVisual(this);
        });
    });

    document.querySelectorAll('.toggle-col').forEach(btn => {
        btn.addEventListener('click', function() {
            const colId = this.dataset.col;
            const colCheckboxes = document.querySelectorAll(`input[name^="slots[${colId}]"]`);
            
            let allChecked = true;
            colCheckboxes.forEach(cb => { if(!cb.checked) allChecked = false; });

            colCheckboxes.forEach(cb => {
                cb.checked = !allChecked;
                updateVisual(cb);
            });
        });
    });

    document.querySelectorAll('.toggle-row').forEach(cell => {
        cell.addEventListener('click', function() {
            const row = this.parentElement;
            const rowCheckboxes = row.querySelectorAll('.slot-checkbox');
            
            let allChecked = true;
            rowCheckboxes.forEach(cb => { if(!cb.checked) allChecked = false; });

            rowCheckboxes.forEach(cb => {
                cb.checked = !allChecked;
                updateVisual(cb);
            });
        });
    });
});
</script>
@endsection