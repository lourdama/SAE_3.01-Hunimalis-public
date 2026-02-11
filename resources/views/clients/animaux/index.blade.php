@extends('layouts.app')

@section('header')
    <div class="flex justify-between items-center">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center">
            <i class="fas fa-paw text-indigo-600 mr-3"></i> {{ __('Mes Animaux') }}
        </h2>
    </div>
@endsection

@section('content')
<div class="container mx-auto px-4 pb-12">

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r shadow-sm mb-8 flex items-center animate-fade-in-down">
            <i class="fas fa-check-circle mr-3 text-xl"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-amber-50 border-l-4 border-amber-400 p-4 mb-8 rounded-r shadow-sm flex items-start">
        <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-amber-500 text-xl mt-0.5"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-bold text-amber-800">Comment ajouter un animal ?</h3>
            <p class="text-sm text-amber-700 mt-1">
                Pour garantir la fiabilité des informations médicales, la création d'une fiche animal doit être effectuée par un professionnel (Vétérinaire ou Toiletteur) lors de votre rendez-vous. Vous pourrez ensuite consulter et modifier ses informations ici.
            </p>
        </div>
    </div>

    @if($animaux->isEmpty())
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center border border-gray-100 flex flex-col items-center">
            <div class="bg-indigo-50 w-28 h-28 rounded-full flex items-center justify-center mb-6 shadow-inner">
                <i class="fas fa-dog text-5xl text-indigo-300"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun animal enregistré</h3>
            <p class="text-gray-500 max-w-md">Vous n'avez pas encore de compagnon associé. Si cela est une erreur, contactez le support.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($animaux as $animal)
                <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden group border border-gray-100 flex flex-col transform hover:-translate-y-1">
                    
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        @if(isset($animal->photo_path) && $animal->photo_path)
                            <img src="{{ asset('storage/' . $animal->photo_path) }}" 
                                 alt="{{ $animal->nomanimal }}" 
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gray-50 text-gray-300">
                                <i class="fas fa-camera text-6xl mb-2 opacity-50"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-2 rounded-full shadow-md">
                            @if($animal->sexe)
                                @if(Str::contains(Str::lower($animal->sexe->sexeanimal), 'femelle'))
                                    <i class="fas fa-venus text-pink-500 text-lg" title="Femelle"></i>
                                @elseif(Str::contains(Str::lower($animal->sexe->sexeanimal), 'mâle'))
                                    <i class="fas fa-mars text-blue-500 text-lg" title="Mâle"></i>
                                @else
                                    <i class="fas fa-genderless text-gray-500 text-lg"></i>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-3xl font-black text-gray-800 leading-none tracking-tight">{{ $animal->nomanimal }}</h3>
                                <div class="bg-gray-100 px-3 py-1 rounded-lg text-sm font-bold text-gray-500 shadow-sm">
                                    {{ $animal->age }}
                                </div>
                            </div>
                            
                            <div class="flex items-center text-sm text-gray-500 font-medium mb-4">
                                <span class="text-indigo-600 mr-2">{{ $animal->espece ? $animal->espece->espece : 'Espèce inconnue' }}</span>
                                <span class="w-1 h-1 bg-gray-300 rounded-full mx-2"></span>
                                <span>{{ $animal->race ? $animal->race->raceanimal : 'Race inconnue' }}</span>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @if($animal->sterilise)
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        <i class="fas fa-check-circle mr-1"></i> Stérilisé
                                    </span>
                                @endif
                                @if($animal->marchesautorisee)
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        <i class="fas fa-walking mr-1"></i> Balades OK
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-6 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <div class="flex flex-col items-center justify-center p-2">
                                <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Poids</span>
                                <span class="text-xl font-black text-gray-700">{{ $animal->poids }} <span class="text-sm font-medium text-gray-400">kg</span></span>
                            </div>
                            <div class="flex flex-col items-center justify-center p-2 border-l border-gray-200">
                                <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Taille</span>
                                <span class="text-xl font-black text-gray-700">{{ $animal->taille }} <span class="text-sm font-medium text-gray-400">cm</span></span>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('client.animaux.edit', $animal->idanimal ?? $animal->id) }}" class="w-full group bg-white border-2 border-indigo-100 hover:border-indigo-600 hover:bg-indigo-600 text-indigo-600 hover:text-white text-center font-bold py-3 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fas fa-pen text-sm"></i> 
                                <span>Modifier la fiche</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection