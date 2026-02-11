@extends('layouts.app')

@section('header', 'Configuration des Postes')

@section('content')
<div class="flex flex-col md:flex-row gap-6">
    
    <div class="w-full md:w-1/3">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Ajouter un poste</h3>
            <form action="{{ route('postes.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Intitulé du poste</label>
                    <input type="text" name="nomposte" placeholder="Ex: Assistant Vétérinaire" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                    <i class="fas fa-plus-circle mr-2"></i> Créer
                </button>
            </form>
        </div>
    </div>

    <div class="w-full md:w-2/3">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-gray-700 font-bold">Liste des postes existants</h3>
            </div>
            
            <table class="min-w-full leading-normal">
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($postes as $poste)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-3">
                                    <i class="fas fa-briefcase text-sm"></i>
                                </div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $poste->nomposte }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-500">
                            <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs">
                                Actif
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($postes->isEmpty())
            <div class="p-6 text-center text-gray-500">
                Aucun poste défini.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection