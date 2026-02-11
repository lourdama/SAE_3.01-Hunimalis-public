@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 flex items-center">
         Mes Rendez-vous
    </h1>

    @php
        $now = \Carbon\Carbon::now();
        $upcoming = $reservations->filter(function ($res) use ($now) {
            $date = \Carbon\Carbon::parse($res->reservation->datereservation . ' ' . $res->reservation->heurereservation);
            return $date->gte($now);
        })->sortBy('reservation.datereservation');

        $past = $reservations->filter(function ($res) use ($now) {
            $date = \Carbon\Carbon::parse($res->reservation->datereservation . ' ' . $res->reservation->heurereservation);
            return $date->lt($now);
        })->sortByDesc('reservation.datereservation');
    @endphp

    <div class="mb-12">
        <h2 class="text-xl font-bold text-indigo-700 mb-4 border-b border-indigo-100 pb-2">
            <i class="fas fa-calendar-alt mr-2"></i> À venir
        </h2>

        @if($upcoming->isEmpty())
            <div class="bg-indigo-50 rounded-xl p-8 text-center border border-indigo-100 flex flex-col items-center">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm text-indigo-300">
                    <i class="fas fa-calendar-times text-2xl"></i>
                </div>
                <p class="text-indigo-900 font-bold text-lg mb-1">Rien de prévu pour le moment</p>
                <p class="text-indigo-600/70 text-sm mb-6">Profitez-en pour planifier le prochain soin de votre compagnon.</p>
                <a href="{{ route('client.search') }}" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 transform hover:-translate-y-0.5">
                    <i class="fas fa-plus mr-2"></i> Prendre un rendez-vous
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($upcoming as $res)
                    @php
                        $status = $res->reservation->statut ?? 'Inconnu';
                        $statusColor = match($status) {
                            'Validé', 'Confirmé' => 'green',
                            'En attente' => 'yellow',
                            'Annulé' => 'red',
                            default => 'gray'
                        };
                        $statusLabel = match($status) {
                            'Validé', 'Confirmé' => 'Confirmé',
                            'En attente' => 'En attente',
                            'Annulé' => 'Annulé',
                            default => $status
                        };
                        $date = \Carbon\Carbon::parse($res->reservation->datereservation);
                    @endphp
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col relative group">
                        <div class="absolute top-0 left-0 w-1.5 h-full bg-{{ $statusColor }}-500"></div>
                        
                        <div class="p-6 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">{{ $date->format('F') }}</span>
                                    <span class="text-3xl font-black text-gray-800 leading-none">{{ $date->format('d') }}</span>
                                    <span class="text-sm font-medium text-indigo-600 mt-1">{{ substr($res->reservation->heurereservation, 0, 5) }}</span>
                                </div>
                                <span class="bg-{{ $statusColor }}-100 text-{{ $statusColor }}-700 text-[10px] font-bold px-2 py-1 rounded-full border border-{{ $statusColor }}-200 uppercase tracking-wide">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-bold text-gray-900 mb-1 leading-tight">
                                {{ $res->prestation->nomprestation ?? 'Soin inconnu' }}
                            </h3>
                            <p class="text-sm text-gray-500 mb-4 flex items-center">
                                <i class="fas fa-store mr-1.5 text-gray-300"></i>
                                {{ $res->prestation->professionnel->nometablissement ?? 'Hunimalis' }}
                            </p>

                            <div class="flex items-center bg-gray-50 p-3 rounded-xl border border-gray-100">
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm mr-3 text-indigo-400">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase">Pour</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $res->animal->nomanimal ?? 'Inconnu' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        <h2 class="text-xl font-bold text-gray-600 mb-4 border-b border-gray-200 pb-2">
            <i class="fas fa-history mr-2"></i> Historique
        </h2>

        @if($past->isEmpty())
            <p class="text-gray-500 italic text-sm ml-2">Aucun historique disponible.</p>
        @else
            <div class="bg-white shadow rounded-xl overflow-hidden border border-gray-100 opacity-75 hover:opacity-100 transition">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Prestation</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Animal</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($past as $res)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                @if($res->reservation)
                                    <div class="text-sm font-semibold">
                                        {{ \Carbon\Carbon::parse($res->reservation->datereservation)->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <div class="text-sm">
                                    {{ $res->prestation->nomprestation ?? 'Soin inconnu' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($res->animal)
                                    <span class="text-xs text-gray-500">
                                        {{ $res->animal->nomanimal }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                    Terminé
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection