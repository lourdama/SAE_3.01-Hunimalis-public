@extends('layouts.app')

@section('header')
    <div class="flex items-center gap-4">
        <a href="{{ route('client.animaux.index') }}" class="w-10 h-10 rounded-full bg-white text-gray-500 shadow-sm flex items-center justify-center hover:bg-indigo-50 hover:text-indigo-600 transition group">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
        </a>
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            Modifier la fiche de <span class="text-indigo-600">{{ $animal->nomanimal }}</span>
        </h2>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto pb-16">

    @if(session('success'))
        <div class="mb-8 bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r shadow-sm flex items-center">
            <i class="fas fa-check-circle text-2xl mr-4"></i>
            <div>
                <span class="font-bold block">Succès !</span>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-r shadow-sm">
            <div class="font-bold text-red-800 mb-2 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i> Veuillez corriger les erreurs :
            </div>
            <ul class="list-disc list-inside text-red-700 text-sm ml-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <div class="xl:col-span-2 space-y-8">
            <form method="POST" action="{{ route('client.animaux.update', $animal->idanimal) }}" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                @csrf
                @method('PUT') 

                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-8 py-5 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg flex items-center">
                        <i class="fas fa-pen-nib bg-white/20 p-2 rounded-lg mr-3"></i> Informations Modifiables
                    </h3>
                    <span class="bg-white/10 text-white border border-white/20 text-xs px-3 py-1 rounded-full uppercase tracking-wider font-semibold">Propriétaire</span>
                </div>

                <div class="p-8 space-y-10">
                    
                    <div class="relative">
                        <h4 class="text-gray-800 font-bold text-lg mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm mr-3">1</span>
                            Identité & Physique
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pl-11">
                            
                            <div class="md:col-span-2 flex items-center gap-6">
                                <div class="relative w-24 h-24 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 group">
                                    @if($animal->photo_path)
                                        <img src="{{ asset('storage/' . $animal->photo_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <i class="fas fa-camera text-2xl"></i>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer" onclick="document.getElementById('photoInput').click()">
                                        <i class="fas fa-edit text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Photo de profil</label>
                                    <input type="file" name="photo" id="photoInput" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer" accept="image/*">
                                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF (Max 2Mo)</p>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nom de l'animal</label>
                                <input name="nomanimal" value="{{ old('nomanimal', $animal->nomanimal) }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm bg-gray-50 focus:bg-white transition" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Date de naissance</label>
                                @php
                                    $dateVal = $animal->datenaissanceanimal ? \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('Y-m-d') : '';
                                @endphp
                                <input type="date" name="datenaissanceanimal" value="{{ old('datenaissanceanimal', $dateVal) }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Sexe</label>
                                <div class="relative">
                                    <select name="idsexe" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm appearance-none">
                                        <option value="">-- Sélectionner --</option>
                                        @foreach($sexes as $s)
                                            <option value="{{ $s->idsexe }}" {{ (string)old('idsexe', $animal->idsexe) === (string)$s->idsexe ? 'selected' : '' }}>
                                                {{ $s->sexeanimal }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Poids</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="poids" value="{{ old('poids', $animal->poids) }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm pl-4">
                                    <span class="absolute right-4 top-3.5 text-gray-400 text-sm font-bold bg-gray-100 px-2 rounded">kg</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Taille</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="taille" value="{{ old('taille', $animal->taille) }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm pl-4">
                                    <span class="absolute right-4 top-3.5 text-gray-400 text-sm font-bold bg-gray-100 px-2 rounded">cm</span>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Corpulence</label>
                                <select name="idcorpulence" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-3 shadow-sm">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($corpulences as $c)
                                        <option value="{{ $c->idcorpulence }}" {{ (string)old('idcorpulence', $animal->idcorpulence) === (string)$c->idcorpulence ? 'selected' : '' }}>
                                            {{ $c->corpulence }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="relative">
                        <h4 class="text-gray-800 font-bold text-lg mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm mr-3">2</span>
                            Caractéristiques Visuelles
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pl-11">
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Aspect du pelage</label>
                                <select name="idaspectpelage" class="w-full rounded-xl border-gray-300 shadow-sm py-3">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($aspectsPelage as $ap)
                                        <option value="{{ $ap->idaspectpelage }}" {{ (string)old('idaspectpelage', $animal->idaspectpelage) === (string)$ap->idaspectpelage ? 'selected' : '' }}>
                                            {{ $ap->aspectpelage }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Couleur des yeux</label>
                                <select name="idcouleursyeux" class="w-full rounded-xl border-gray-300 shadow-sm py-3">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($couleursYeux as $cy)
                                        <option value="{{ $cy->idcouleursyeux }}" {{ (string)old('idcouleursyeux', $animal->idcouleursyeux) === (string)$cy->idcouleursyeux ? 'selected' : '' }}>
                                            {{ $cy->couleuryeux }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Couleur Principale</label>
                                <select name="idcouleurprincipale" class="w-full rounded-xl border-gray-300 shadow-sm py-3">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($couleurs as $col)
                                        <option value="{{ $col->idcouleuranimal }}" {{ (string)old('idcouleurprincipale', $animal->idcouleurprincipale) === (string)$col->idcouleuranimal ? 'selected' : '' }}>
                                            {{ $col->couleuranimal }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Couleur Secondaire</label>
                                <select name="idcouleursecondaire" class="w-full rounded-xl border-gray-300 shadow-sm py-3">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($couleurs as $col)
                                        <option value="{{ $col->idcouleuranimal }}" {{ (string)old('idcouleursecondaire', $animal->idcouleursecondaire) === (string)$col->idcouleuranimal ? 'selected' : '' }}>
                                            {{ $col->couleuranimal }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100">

                    <div class="relative">
                        <h4 class="text-gray-800 font-bold text-lg mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-sm mr-3">3</span>
                            Comportement & Autorisations
                        </h4>
                        
                        <div class="pl-11 grid grid-cols-1 md:grid-cols-2 gap-4">
                            
                            <label class="group flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition shadow-sm hover:shadow-md">
                                <span class="text-gray-700 font-bold flex items-center"><i class="fas fa-notes-medical text-gray-400 mr-3 group-hover:text-indigo-500 transition"></i> Stérilisé</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="sterilise" class="sr-only peer" {{ old('sterilise', $animal->sterilise) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </div>
                            </label>

                            <label class="group flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition shadow-sm hover:shadow-md">
                                <span class="text-gray-700 font-bold flex items-center"><i class="fas fa-walking text-gray-400 mr-3 group-hover:text-green-500 transition"></i> Promenades</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="marchesautorisee" class="sr-only peer" {{ old('marchesautorisee', $animal->marchesautorisee) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                </div>
                            </label>

                            <label class="group flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition shadow-sm hover:shadow-md">
                                <span class="text-gray-700 font-bold flex items-center"><i class="fas fa-camera text-gray-400 mr-3 group-hover:text-blue-500 transition"></i> Photos</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="photosautorisee" class="sr-only peer" {{ old('photosautorisee', $animal->photosautorisee) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                                </div>
                            </label>

                            <label class="group flex items-center justify-between p-4 border border-red-100 rounded-xl hover:bg-red-50 cursor-pointer transition shadow-sm">
                                <span class="text-gray-700 font-bold flex items-center"><i class="fas fa-tooth text-red-400 mr-3"></i> Griffeur / Mordeur</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="griffeurmordeur" class="sr-only peer" {{ old('griffeurmordeur', $animal->griffeurmordeur) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-500"></div>
                                </div>
                            </label>

                            <label class="group flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer transition shadow-sm">
                                <span class="text-gray-700 font-bold flex items-center"><i class="fas fa-cut text-gray-400 mr-3 group-hover:text-orange-500 transition"></i> Dégriffé</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="degriffe" class="sr-only peer" {{ old('degriffe', $animal->degriffe) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-500"></div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-8 py-5 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('client.animaux.index') }}" class="text-gray-500 hover:text-gray-800 font-bold text-sm transition">Annuler</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-indigo-300/50 transition transform hover:-translate-y-0.5 flex items-center">
                        <i class="fas fa-save mr-2"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>

        <div class="xl:col-span-1">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden sticky top-6">
                <div class="bg-gray-900 px-6 py-5 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg">Données Professionnelles</h3>
                    <i class="fas fa-lock text-gray-500 text-xl"></i>
                </div>

                <div class="p-6 space-y-6 text-sm">
                    <div class="bg-amber-50 text-amber-800 p-4 rounded-xl text-xs border border-amber-100 font-medium flex items-start">
                        <i class="fas fa-info-circle mr-2 mt-0.5 text-amber-600"></i>
                        <span>Ces informations sont gérées par les vétérinaires/toiletteurs et ne sont pas modifiables par le client.</span>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-gray-100 pb-3 items-center">
                            <span class="text-gray-500"><i class="fas fa-thermometer-half w-5 text-center mr-2"></i> Température</span>
                            <span class="font-bold bg-gray-100 px-2 py-1 rounded">{{ $animal->temperature ?? '—' }}</span>
                        </div>
                        
                        <div class="flex justify-between border-b border-gray-100 pb-3 items-center">
                            <span class="text-gray-500"><i class="fas fa-soap w-5 text-center mr-2"></i> Hygiène</span>
                            <span class="font-bold text-gray-800">{{ $animal->hygiene?->niveauhygiene ?? '—' }}</span>
                        </div>
                        
                        <div class="flex justify-between border-b border-gray-100 pb-3 items-center">
                            <span class="text-gray-500"><i class="fas fa-brain w-5 text-center mr-2"></i> Caractère</span>
                            <span class="font-bold text-gray-800">{{ $animal->traitCaractere?->traitdecaractere ?? '—' }}</span>
                        </div>

                        <div>
                            <span class="block text-gray-500 mb-2 font-bold"><i class="fas fa-users w-5 text-center mr-2"></i> Sociabilité</span>
                            <div class="bg-gray-50 rounded-xl p-3 space-y-2 border border-gray-100">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Mâles</span> 
                                    <span class="font-semibold text-indigo-600 bg-white px-2 rounded shadow-sm">{{ $animal->sociabiliteMales?->sociabilitemales ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Femelles</span> 
                                    <span class="font-semibold text-pink-600 bg-white px-2 rounded shadow-sm">{{ $animal->sociabiliteFemelles?->sociabilitefemelles ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Humains</span> 
                                    <span class="font-semibold text-green-600 bg-white px-2 rounded shadow-sm">{{ $animal->sociabiliteHumains?->sociabilitehumains ?? '—' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <span class="text-gray-500 block mb-1"><i class="fas fa-sticky-note w-5 text-center mr-2"></i> Notes internes</span>
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 text-gray-600 italic text-xs leading-relaxed">
                                "{{ $animal->comportement ?? 'Aucune note particulière.' }}"
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection