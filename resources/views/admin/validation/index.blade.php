    @extends('layouts.admin')

    @section('content')

    <h1 class="text-3xl font-bold text-gray-800 mb-8">Tableau de bord Validation</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        
        <div>
            <h2 class="text-lg font-bold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3 uppercase">
                1. Demandes de RDV à confirmer
            </h2>
            <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                @if($demandesRdv->isEmpty())
                    <div class="p-6 text-center text-gray-400 text-sm">Aucune nouvelle demande de date.</div>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach($demandesRdv as $rdv)
                        <li class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <span class="font-bold text-gray-800">{{ $rdv->professionnel->nometablissement }}</span>
                                <span class="text-xs font-mono bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                    {{ \Carbon\Carbon::parse($rdv->daterdv)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($rdv->heurerdv)->format('H:i') }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 mb-3 italic">"{{ $rdv->commentaire ?? 'Pas de commentaire' }}"</p>
                            <div class="flex space-x-2">
                                <form action="{{ route('admin.validation.date.confirm', $rdv->idvalidation) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 rounded">
                                        Confirmer Date
                                    </button>
                                </form>
                                <form action="{{ route('admin.validation.date.reject', $rdv->idvalidation) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-600 text-xs font-bold py-2 px-3 rounded">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div>
            <h2 class="text-lg font-bold text-gray-700 mb-4 border-l-4 border-purple-500 pl-3 uppercase">
                2. Visites à clôturer (Décision Finale)
            </h2>
            <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                @if($visitesEnAttente->isEmpty())
                    <div class="p-6 text-center text-gray-400 text-sm">Aucune visite en attente de décision.</div>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach($visitesEnAttente as $rdv)
                        <li class="p-4 hover:bg-gray-50 border-l-4 border-purple-500">
                            <div class="flex justify-between items-center mb-3">
                                <div>
                                    <span class="font-bold text-gray-800 block">{{ $rdv->professionnel->nometablissement }}</span>
                                    <span class="text-xs text-gray-500">
                                        Visite du {{ \Carbon\Carbon::parse($rdv->daterdv)->format('d/m/Y') }}
                                    </span>
                                </div>
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-bold">
                                    Confirmé
                                </span>
                            </div>
                            <div class="flex space-x-3">
                                <form action="{{ route('admin.validation.pro.accept', $rdv->idvalidation) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 rounded shadow-sm">
                                        <i class="fas fa-check-circle mr-1"></i> ACCEPTER PRO
                                    </button>
                                </form>
                                <form action="{{ route('admin.validation.pro.refuse', $rdv->idvalidation) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 rounded shadow-sm">
                                        <i class="fas fa-ban mr-1"></i> REFUSER PRO
                                    </button>
                                </form>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

    </div>

    <div>
        <h2 class="text-lg font-bold text-gray-700 mb-4 border-l-4 border-gray-500 pl-3 uppercase">
            Annuaire Global des Professionnels
        </h2>
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Établissement</th>
                        <th class="px-4 py-2 text-left">Contact</th>
                        <th class="px-4 py-2 text-center">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($professionnels as $pro)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $pro->nometablissement }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $pro->emailpro }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($pro->statut_validation == 'Validé')
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">Validé</span>
                            @elseif($pro->statut_validation == 'Refusé')
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">Refusé</span>
                            @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">En attente</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @endsection