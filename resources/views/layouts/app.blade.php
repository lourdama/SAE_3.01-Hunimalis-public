<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hunimalis - Gestion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        
        @if(Auth::guard('web')->check() || Auth::guard('client')->check())
        <aside class="w-64 bg-gray-900 text-white flex flex-col transition-all duration-300 fixed h-full overflow-y-auto z-30">
            <div class="h-16 flex items-center justify-center border-b border-gray-800">
                <h1 class="text-2xl font-bold text-indigo-400">HUNIMALIS</h1>
            </div>
            
            <nav class="flex-1 px-2 py-4 space-y-2">
                
                
                @auth('web')
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md group">
                    <i class="fas fa-home w-6 text-center mr-2"></i> Tableau de bord
                </a>
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Gestion RH</p>
                <a href="{{ route('employes.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-users w-6 text-center mr-2"></i> Employés
                </a>
                <a href="{{ route('postes.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-briefcase w-6 text-center mr-2"></i> Postes
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Abonnement</p>
                <a href="{{ route('modules.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-euro w-6 text-center mr-2"></i> Modules
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Activité</p>

                <a href="{{ route('planning.index') }}" 
                    class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('planning.index', 'planning.edit', 'planning.update') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-clock w-6 text-center mr-2"></i> Planning Ouverture
                </a>
                <a href="{{ route('planning.rdv') }}" 
                    class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('planning.rdv') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-calendar-check w-6 text-center mr-2"></i> Planning Rendez-vous
                </a>
                <a href="{{ route('clients.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-address-book w-6 text-center mr-2"></i> Clients
                </a>
                <a href="{{ route('animaux.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-paw w-6 text-center mr-2"></i> Animaux
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('categories.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-layer-group w-6 text-center mr-2"></i> Familles de Soins
                </a>
                <a href="{{ route('prestations.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-cut w-6 text-center mr-2"></i> Prestations
                </a>
                <a href="{{ route('factures.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-file-invoice-dollar w-6 text-center mr-2"></i> Factures
                </a>
                <a href="{{ route('produits.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-box-open w-6 text-center mr-2"></i> Stocks & Produits
                </a>
                <a href="{{ route('codespromo.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('codepromo.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-tags w-6 text-center mr-2"></i> Codes Promo
                </a>

                <p class="px-4 mt-4 text-xs font-semibold text-gray-500 uppercase">
                    Analyse & Décision
                </p>
                <a href="{{ route('bi.index') }}"
                class="flex items-center px-4 py-2 text-gray-300 hover:bg-indigo-800 hover:text-white rounded-md">
                    <i class="fas fa-chart-pie w-6 text-center mr-2"></i>
                    Suivi des ventes
                </a>

                <p class="px-4 mt-4 text-xs font-semibold text-gray-500 uppercase">
                    Administration
                </p>
                <a href="{{ route('pro.validation.rendezvous.create') }}"
                class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-check-circle w-6 text-center mr-2"></i>
                    Valider ma société
                </a>

                <p class="px-4 mt-4 text-xs font-semibold text-gray-500 uppercase">
                    Réglages
                </p>
                <a href="{{ route('pro.security.edit') }}"
                class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md">
                    <i class="fas fa-user-cog w-6 text-center mr-2"></i>
                    Réglages du compte
                </a>
                <a href="{{ route('dpo.index') }}" 
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-red-50 hover:text-red-700 transition-colors duration-200 {{ request()->routeIs('dpo.*') ? 'bg-red-50 text-red-700 border-r-4 border-red-600' : '' }}">
                        
                        
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        
                        <span class="mx-3 font-medium">Espace DPO (RGPD)</span>
                </a>
                @endauth

               
               @auth('client')
                
                
                <a href="{{ route('client.dashboard') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md group {{ request()->routeIs('client.dashboard') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-home w-6 text-center mr-2"></i> Tableau de bord
                </a>

                <a href="{{ route('client.profil.show') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.profil.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-id-card w-6 text-center mr-2"></i> Mon profil
                </a>
                
                <a href="{{ route('client.animaux.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.animaux.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-paw w-6 text-center mr-2"></i> Mes animaux
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Trouver</p>
                
                
                <a href="{{ route('client.search') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.search') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-map-marked-alt w-6 text-center mr-2"></i> Carte & Pros
                </a>

                
                <a href="{{ route('client.shop') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.shop') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-store w-6 text-center mr-2"></i> Tous les produits
                </a>

                <p class="px-4 text-xs font-semibold text-gray-500 uppercase mt-4">Mon Activité</p>

                
                <a href="{{ route('client.rendezvous.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.rendezvous.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-calendar-alt w-6 text-center mr-2"></i> Mes Rendez-vous
                </a>

                
                <a href="{{ route('client.orders.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.orders.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-box w-6 text-center mr-2"></i> Mes Commandes
                </a>

                
                <a href="{{ route('client.cart.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md {{ request()->routeIs('client.cart.*') ? 'bg-gray-800 text-white' : '' }}">
                    <i class="fas fa-shopping-cart w-6 text-center mr-2"></i> 
                    <span class="flex-1">Mon Panier</span>
                    @if(session('cart'))
                        <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full ml-2">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>
                @endauth
            </nav>

            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-red-400 hover:text-red-300 hover:bg-gray-800 px-4 py-2 rounded-md">
                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>
        @endif

        <div class="flex-1 flex flex-col min-h-screen @if(Auth::guard('web')->check() || Auth::guard('client')->check()) ml-64 @endif"> 
            
            @if(Auth::guard('web')->check() || Auth::guard('client')->check())
            <header class="h-16 bg-white shadow flex items-center justify-between px-8 sticky top-0 z-20">
                <div class="text-xl font-semibold text-gray-800">
                    @yield('header')
                </div>
                <div class="flex items-center space-x-4">
                    @auth('web')
                    <span class="text-gray-600 font-medium">{{ Auth::user()->prenompro }} {{ Auth::user()->nompro }}</span>
                    <span class="text-gray-400 text-sm">({{ Auth::user()->nometablissement }})</span>
                    @endauth
                    
                    @auth('client')
                    <span class="text-gray-600 font-medium">{{ Auth::guard('client')->user()->personne->prenompersonne }} {{ Auth::guard('client')->user()->personne->nompersonne }}</span>
                    @endauth
                </div>
            </header>
            @endif

            <main class="flex-1 p-8 overflow-y-auto">
                
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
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

            
            
            
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <div class="md:flex md:items-center md:justify-between">
                        <div class="flex justify-center space-x-6 md:order-2">
                            <a href="{{ route('legal.conditions') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">
                                Politique de Confidentialité
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('legal.cgv') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">
                                CGV & CGU
                            </a>
                            <span class="text-gray-300">|</span>
                            <button onclick="openCookieModal()" class="text-sm text-gray-500 hover:text-indigo-600 transition focus:outline-none">
                                Gestion des cookies
                            </button>
                        </div>
                        <div class="mt-8 md:mt-0 md:order-1">
                            <p class="text-center text-sm text-gray-600">
                                &copy; {{ date('Y') }} Hunimalis. Tous droits réservés.
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    @auth('client')
        <x-guide-hub />
    @endauth

    <x-chatbot />
    
    
    

    
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-white shadow-[0_-4px_20px_rgba(0,0,0,0.1)] z-40 p-6 hidden transform transition-transform duration-500 translate-y-full border-t border-gray-100">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-2xl">🍪</span>
                    <h3 class="text-lg font-bold text-gray-900">Gestion de vos préférences</h3>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Nous utilisons des cookies strictement nécessaires au fonctionnement du site (sécurité, panier). Pour l'affichage de la carte interactive, nous utilisons OpenStreetMap qui nécessite votre accord pour charger les tuiles cartographiques.
                    <a href="{{ route('legal.conditions') }}" target="_blank" class="underline text-indigo-600 hover:text-indigo-800 ml-1">En savoir plus.</a>
                </p>
            </div>
            <div class="flex gap-3 shrink-0 w-full md:w-auto flex-col md:flex-row">
                <button onclick="openCookieModal()" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors w-full md:w-auto">
                    Paramétrer
                </button>
                <button onclick="saveConsent('refuse_all')" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-indigo-600 rounded hover:bg-indigo-700 shadow-sm transition-colors w-full md:w-auto">
                    Tout refuser
                </button>
                <button onclick="saveConsent('accept_all')" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-indigo-600 rounded hover:bg-indigo-700 shadow-sm transition-colors w-full md:w-auto">
                    Tout accepter
                </button>
            </div>
        </div>
    </div>

    
    <div id="cookie-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            
            <div class="p-6 border-b border-gray-100 flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Paramétrer vos préférences</h2>
                    <p class="text-gray-500 text-sm mt-1">Gérez vos consentements pour les services tiers.</p>
                </div>
                <button onclick="closeCookieModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-6">
                
                
                <div class="flex items-start justify-between">
                    <div class="pr-4">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-900">Cookies techniques</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200 uppercase tracking-wide">Obligatoire</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Indispensables pour la connexion, la sécurité (CSRF) et le paiement sécurisé (Stripe).</p>
                    </div>
                    <div class="relative inline-flex items-center cursor-not-allowed opacity-60">
                        <div class="w-11 h-6 bg-indigo-600 rounded-full"></div>
                        <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform translate-x-5"></div>
                    </div>
                </div>

                <hr class="border-gray-100">

                
                <div class="flex items-start justify-between">
                    <div class="pr-4">
                        <h3 class="font-semibold text-gray-900">Cartographie (OpenStreetMap)</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Nécessaire pour afficher la carte interactive et localiser les professionnels.
                            <br><span class="text-xs italic text-gray-400">Note : Aucune donnée de navigation n'est stockée par Hunimalis, mais votre IP est visible par OpenStreetMap lors du chargement des cartes.</span>
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="consent-maps" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

            </div>

            <div class="p-6 border-t border-gray-100 flex justify-end gap-3 bg-gray-50 rounded-b-lg">
                <button onclick="closeCookieModal()" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                    Annuler
                </button>
                <button onclick="saveConsent('custom')" class="px-6 py-2 text-sm font-medium text-white bg-indigo-600 rounded hover:bg-indigo-700 shadow-sm">
                    Enregistrer
                </button>
            </div>
        </div>
    </div>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const consent = localStorage.getItem('hunimalis_consent');
            if (!consent) {
                const banner = document.getElementById('cookie-banner');
                banner.classList.remove('hidden');
                setTimeout(() => banner.classList.remove('translate-y-full'), 500);
            } else {
                // Application des choix au chargement (ex: initialiser la carte si 'maps' est true)
                const choices = JSON.parse(consent);
                if(choices.maps) {
                    // Si on a un callback défini pour charger la carte, on l'appelle
                    if(typeof window.initMap === 'function') {
                        window.initMap();
                    }
                }
            }
        });

        function openCookieModal() {
            // Pré-cocher les cases selon l'existant
            const consent = localStorage.getItem('hunimalis_consent');
            if(consent) {
                const choices = JSON.parse(consent);
                document.getElementById('consent-maps').checked = choices.maps;
            }
            document.getElementById('cookie-modal').classList.remove('hidden');
        }

        function closeCookieModal() {
            document.getElementById('cookie-modal').classList.add('hidden');
        }

        function saveConsent(type) {
            let preferences = {
                technical: true,
                maps: false,
                timestamp: new Date().toISOString()
            };

            if (type === 'accept_all') {
                preferences.maps = true;
            } else if (type === 'refuse_all') {
                preferences.maps = false;
            } else if (type === 'custom') {
                preferences.maps = document.getElementById('consent-maps').checked;
            }

            localStorage.setItem('hunimalis_consent', JSON.stringify(preferences));

            // UI Feedback
            const banner = document.getElementById('cookie-banner');
            const modal = document.getElementById('cookie-modal');
            modal.classList.add('hidden');
            banner.classList.add('translate-y-full');
            setTimeout(() => banner.classList.add('hidden'), 500);

            // Recharger la page pour appliquer les changements (ex: afficher la carte)
            window.location.reload();
        }
    </script>

</body>
</html>