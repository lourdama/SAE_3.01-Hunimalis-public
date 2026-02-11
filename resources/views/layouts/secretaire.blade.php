<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hunimalis - Secrétariat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
    
        
        
        <aside class="w-64 bg-gray-900 text-white flex flex-col transition-all duration-300 fixed h-full overflow-y-auto">
            <div class="h-16 flex items-center justify-center border-b border-gray-800">
                <h1 class="text-xl font-bold text-indigo-400">
                    HUNIMALIS <span class="text-xs text-gray-500 block text-center font-normal">Secrétariat</span>
                </h1>
            </div>
            
            <nav class="flex-1 px-2 py-4 space-y-2">
                
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Gestion</p>

                <a href="{{ route('secretaire.agenda') }}" 
                   class="flex items-center px-4 py-2 rounded-md group transition-colors {{ request()->routeIs('secretaire.agenda') ? 'text-white bg-gray-800' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-calendar-alt w-6 text-center mr-2"></i> Agenda & RDV
                </a>

                <a href="{{ route('secretaire.commandes.create') }}" 
                   class="flex items-center px-4 py-2 rounded-md group transition-colors {{ request()->routeIs('secretaire.commandes.create') ? 'text-white bg-gray-800' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-plus-circle w-6 text-center mr-2"></i> Nouvelle Vente
                </a>

                <a href="{{ route('secretaire.commandes.index') }}" 
                   class="flex items-center px-4 py-2 rounded-md group transition-colors {{ request()->routeIs('secretaire.commandes.index') || request()->routeIs('secretaire.commandes.show') ? 'text-white bg-gray-800' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-box-open w-6 text-center mr-2"></i> Commandes
                </a>
                
                <a href="{{ route('secretaire.produits.index') }}" 
                   class="flex items-center px-4 py-2 rounded-md group transition-colors {{ request()->routeIs('secretaire.produits*') ? 'text-white bg-gray-800' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-boxes w-6 text-center mr-2"></i> Produits & Stocks
                </a>

                
                <a href="{{ route('secretaire.rgpd.index') }}" 
                   class="flex items-center px-4 py-2 rounded-md group transition-colors {{ request()->routeIs('secretaire.rgpd.*') ? 'text-white bg-gray-800' : 'text-white bg-red-900/20 text-red-400 hover:bg-gray-800' }}">
                    <i class="fas fa-user-shield w-6 text-center mr-2"></i> Demandes RGPD
                </a>

            </nav>

            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-red-400 hover:text-red-300 hover:bg-gray-800 px-4 py-2 rounded-md transition-colors">
                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        
        <div class="flex-1 flex flex-col ml-64"> 
            <header class="h-16 bg-white shadow flex items-center justify-between px-8">
                <div class="text-xl font-semibold text-gray-800">
                    @if(request()->routeIs('secretaire.commandes.create') || request()->routeIs('secretaire.commandes.edit'))
                        Enregistrement de Commande
                    @elseif(request()->routeIs('secretaire.commandes*'))
                        Gestion des Commandes
                    @elseif(request()->routeIs('secretaire.produits*'))
                        Gestion des Produits
                    @elseif(request()->routeIs('secretaire.rgpd*'))
                        Confidentialité & RGPD
                    @else
                        Agenda Secrétariat
                    @endif
                </div>
                <div class="flex items-center space-x-4">
                    @if(Auth::guard('employe')->check())
                        <div class="text-right">
                            <span class="block text-gray-800 font-medium">
                                {{ Auth::guard('employe')->user()->personne->prenompersonne }} {{ Auth::guard('employe')->user()->personne->nompersonne }}
                            </span>
                            <span class="block text-xs text-gray-500">
                                {{ Auth::guard('employe')->user()->professionnel->nompro }} ({{ Auth::guard('employe')->user()->poste->nomposte ?? 'Employé' }})
                            </span>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                            {{ substr(Auth::guard('employe')->user()->personne->prenompersonne, 0, 1) }}
                        </div>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-8 overflow-y-auto">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex items-center animate-pulse">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>