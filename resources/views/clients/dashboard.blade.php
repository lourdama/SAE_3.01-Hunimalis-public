@extends('layouts.app')

@section('header')
    <h2 class="font-bold text-xl text-gray-800 leading-tight">
        {{ __('Mon Tableau de Bord') }}
    </h2>
@endsection

@section('content')
<div class="space-y-8">
    
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-8 text-white overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none" 
             style="background-image: radial-gradient(#fff 2px, transparent 2px); background-size: 30px 30px;">
        </div>
        <div class="relative z-10 flex justify-between items-center">
            <div>
                <h3 class="text-3xl font-black mb-2">Bonjour, {{ Auth::guard('client')->user()->personne->prenompersonne }} !</h3>
                <p class="text-indigo-100 text-lg">Ravi de vous revoir. Vos compagnons vont bien ?</p>
            </div>
            <div class="hidden md:block bg-white/10 p-4 rounded-full backdrop-blur-md border border-white/20">
                <i class="fas fa-paw text-4xl"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <a href="{{ route('client.animaux.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 group-hover:scale-110 transition-all">
                <i class="fas fa-dog text-6xl text-green-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-dog text-xl"></i>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Mes Animaux</p>
                <h4 class="text-3xl font-black text-gray-800 mt-1">
                    {{ Auth::guard('client')->user()->animaux->count() }}
                </h4>
                <div class="mt-4 flex items-center text-sm font-bold text-green-600">
                    Gérer <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('client.rendezvous.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 group-hover:scale-110 transition-all">
                <i class="fas fa-calendar-alt text-6xl text-pink-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-pink-600 mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Rendez-vous</p>
                <h4 class="text-3xl font-black text-gray-800 mt-1">
                    {{ Auth::guard('client')->user()->rendezVous->filter(function($r) {
                        if (!$r->reservation) return false;
                        $status = mb_strtolower($r->reservation->statut);
                        $isUpcoming = \Carbon\Carbon::parse($r->reservation->datereservation)->gte(now()->startOfDay());
                        $isValidStatus = !str_contains($status, 'annul') && !str_contains($status, 'absent') && !str_contains($status, 'termin');
                        return $isUpcoming && $isValidStatus;
                    })->count() }} <span class="text-base font-medium text-gray-400">à venir</span>
                </h4>
                <div class="mt-4 flex items-center text-sm font-bold text-pink-600">
                    Voir l'agenda <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('client.orders.index') }}" class="group bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 group-hover:scale-110 transition-all">
                <i class="fas fa-shopping-bag text-6xl text-orange-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-receipt text-xl"></i>
                </div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Dernière Commande</p>
                <h4 class="text-xl font-bold text-gray-800 mt-1 truncate">
                    Suivi & Factures
                </h4>
                <div class="mt-6 flex items-center text-sm font-bold text-orange-600">
                    Historique <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-6 flex items-center text-lg">
                <i class="fas fa-rocket text-indigo-500 mr-3"></i> Accès Rapide
            </h3>
            <div class="space-y-4">
                <a href="{{ route('client.search') }}" class="flex items-center p-4 rounded-xl border border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition group">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-800 group-hover:text-indigo-700">Trouver un Pro</span>
                        <span class="text-xs text-gray-500">Vétérinaire ou Toiletteur à proximité</span>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-gray-300 group-hover:text-indigo-500 transition-transform group-hover:translate-x-1"></i>
                </a>
                
                <a href="{{ route('client.shop') }}" class="flex items-center p-4 rounded-xl border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 transition group">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 mr-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <div>
                        <span class="block font-bold text-gray-800 group-hover:text-emerald-700">La Boutique</span>
                        <span class="text-xs text-gray-500">Croquettes, jouets et accessoires</span>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-gray-300 group-hover:text-emerald-500 transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <div class="bg-yellow-50 rounded-2xl shadow-sm p-8 border border-yellow-100 relative overflow-hidden">
            <div class="absolute -right-6 -top-6 text-yellow-100/80 text-9xl opacity-100 pointer-events-none transform rotate-12">
                <i class="fas fa-lightbulb"></i>
            </div>
            
            <div class="relative z-10 h-full flex flex-col justify-between">
                <div>
                    <h3 class="font-black text-yellow-800 mb-3 text-xl flex items-center">
                        <i class="fas fa-life-ring mr-2"></i> Besoin d'aide ?
                    </h3>
                    <p class="text-yellow-900/80 text-sm font-medium leading-relaxed mb-6">
                        Notre guide interactif est là pour vous accompagner. Apprenez comment télécharger une facture, modifier votre adresse ou gérer vos animaux en quelques clics.
                    </p>
                </div>
                
                <div class="flex items-center text-yellow-800 text-sm font-bold bg-white/80 backdrop-blur px-4 py-3 rounded-xl border border-yellow-200/50 shadow-sm w-fit">
                    <i class="fas fa-arrow-down mr-3 animate-bounce text-yellow-600 text-lg"></i> 
                    Cliquez sur le bouton "Aide" en bas à droite
                </div>
            </div>
        </div>
    </div>
</div>
@endsection