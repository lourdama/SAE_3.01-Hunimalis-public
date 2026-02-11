@extends('layouts.service_clientele')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-8">
    Espace Service Clientèle – Demandes de création de compte
</h1>

@if(session('success'))
    <div class="mb-4 px-4 py-2 rounded bg-green-100 text-green-800 text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded-lg border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-700">
            Comptes professionnels en attente de traitement
        </h2>
    </div>

    @if($prosEnAttente->isEmpty())
        <div class="p-6 text-center text-gray-400 text-sm">
            Aucune nouvelle demande de création de compte.
        </div>
    @else
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Établissement</th>
                    <th class="px-4 py-2 text-left">Contact</th>
                    <th class="px-4 py-2 text-left">Téléphone</th>
                    <th class="px-4 py-2 text-center">Décision Service Clientèle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($prosEnAttente as $pro)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">
                        {{ $pro->nometablissement }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-800 text-sm">
                            {{ $pro->civilite }} {{ $pro->prenompro }} {{ $pro->nompro }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $pro->emailpro }}
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $pro->telpro }}
                    </td>
                    
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <form action="{{ route('sc.validation.valider', $pro->idpro) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                                    <i class="fas fa-check-circle mr-1"></i> Valider le compte
                                </button>
                            </form>

                            <form action="{{ route('sc.validation.refuser', $pro->idpro) }}" method="POST"
                                  onsubmit="return confirm('Confirmer le refus définitif de ce compte ?');">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-md bg-red-600 text-white hover:bg-red-700">
                                    <i class="fas fa-ban mr-1"></i> Refuser
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
