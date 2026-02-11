<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hunimalis est la solution de gestion tout-en-un pour les professionnels du secteur animalier et les propriétaires d'animaux.">
    <meta name="theme-color" content="#4f46e5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hunimalis - Gestion pour professionnels</title>
    
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">

    <link rel="preload" as="image" href="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=75" fetchpriority="high">
    
    <style>
        body{margin:0;font-family:ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,sans-serif}
        .bg-white{background-color:#fff} .text-indigo-600{color:#4f46e5} .flex{display:flex} .hidden{display:none}
        .font-bold{font-weight:700} .h-16{height:4rem} .justify-between{justify-content:space-between}
        .items-center{align-items:center} .mx-auto{margin-left:auto;margin-right:auto} .max-w-7xl{max-width:80rem}
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white antialiased text-gray-900 flex flex-col min-h-screen">
    
    <header role="banner">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        
                        <span class="text-2xl font-bold text-indigo-600 tracking-tight">HUNIMALIS</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="hidden md:flex items-center space-x-2">
                            
                            <a href="{{ route('client.login') }}" class="group flex items-center text-gray-700 hover:text-indigo-600 font-bold px-3 py-2 rounded-md transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2 text-gray-400 group-hover:text-indigo-600 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                Espace Client
                            </a>
                            <span class="text-gray-300 select-none" aria-hidden="true">|</span>
                            
                            <a href="{{ route('login') }}" class="group flex items-center text-gray-700 hover:text-indigo-600 font-bold px-3 py-2 rounded-md transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2 text-gray-400 group-hover:text-indigo-600 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 00-1 1v1a1 1 0 002 0V3a1 1 0 00-1-1zM4 4h3a3 3 0 006 0h3a2 2 0 012 2v9a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zm2.5 7a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm2.45 4a2.5 2.5 0 10-4.9 0h4.9zM12 9a1 1 0 100 2h3a1 1 0 100-2h-3zm-1 4a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z" clip-rule="evenodd" />
                                    
                                    <path d="M8 11a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/> 
                                </svg>
                                Espace Pro
                            </a>
                        </div>
                        
                        <a href="{{ route('professionnel.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-bold ml-4 shadow-sm transition transform active:scale-95 duration-150">
                            Devenir Partenaire
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" role="main" class="flex-grow">
        <div class="relative flex flex-col lg:flex-row min-h-[calc(100vh-64px)] overflow-hidden">
            
            <div class="w-full lg:w-1/2 flex items-center justify-center py-12 px-6 sm:px-12 lg:py-24 bg-white z-20">
                <div class="max-w-xl w-full text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl leading-tight">
                        <span class="block">Gérez votre activité</span>
                        <span class="block text-indigo-600">animalière simplement</span>
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 sm:max-w-xl sm:mx-auto lg:mx-0 leading-relaxed">
                        La solution tout-en-un pour les toiletteurs, vétérinaires et professionnels du secteur. Offrez à vos clients un espace dédié pour le suivi de leurs animaux.
                    </p>
                    
                    <div class="mt-10">
                        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Se connecter à votre espace</h2>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            
                            
                            <a href="{{ route('login') }}" class="flex items-center justify-center px-8 py-4 bg-indigo-600 text-white font-bold rounded-lg shadow-md hover:bg-indigo-700 transition transform active:scale-95 duration-150">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                Professionnel
                            </a>
                            
                            
                            <a href="{{ route('client.login') }}" class="flex items-center justify-center px-8 py-4 border-2 border-indigo-100 text-indigo-700 bg-white font-bold rounded-lg hover:bg-indigo-50 transition transform active:scale-95 duration-150">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 512 512">
                                    
                                    <path d="M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.7-33.3-14.3-70.1 10.2-84.1s59.7.9 78.7 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54.2-47.3 78.7-33.3s29.1 51.7 10.2 84.1s-54.2 47.3-78.7 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z"/>
                                </svg>
                                Propriétaire
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 relative h-64 sm:h-72 md:h-96 lg:h-auto bg-gray-100">
                <picture>
                    <source media="(max-width: 640px)" srcset="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=75">
                    <img 
                        class="absolute inset-0 w-full h-full object-cover" 
                        src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=75" 
                        alt="Toilettage chien professionnel"
                        fetchpriority="high"
                        loading="eager"
                        decoding="sync"
                        width="800"
                        height="600"
                    >
                </picture>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 mt-auto z-30 relative">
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
                    <p class="text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} Hunimalis. Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <x-chatbot />

    
    
    

    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-white shadow-[0_-4px_20px_rgba(0,0,0,0.1)] z-40 p-6 hidden transform transition-transform duration-500 translate-y-full border-t border-gray-100">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-2xl" role="img" aria-label="cookie">🍪</span>
                    <h3 class="text-lg font-bold text-gray-900">Gestion de vos préférences</h3>
                </div>
                
                <p class="text-sm text-gray-600 leading-relaxed">
                    Nous utilisons des cookies strictement nécessaires au fonctionnement du site (sécurité, panier). Pour l'affichage de la carte interactive, nous utilisons OpenStreetMap qui nécessite votre accord pour charger les tuiles cartographiques.
                    <a href="{{ route('legal.conditions') }}" target="_blank" class="underline text-indigo-600 hover:text-indigo-800 ml-1">Lire les conditions générales.</a>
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

    
    <div id="cookie-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-100 flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Paramétrer vos préférences</h2>
                    <p class="text-gray-500 text-sm mt-1">Gérez vos consentements pour les services tiers.</p>
                </div>
                <button onclick="closeCookieModal()" class="text-gray-400 hover:text-gray-600" aria-label="Fermer">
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
                requestAnimationFrame(() => {
                    setTimeout(() => banner.classList.remove('translate-y-full'), 100);
                });
            }
        });

        function openCookieModal() {
            const consent = localStorage.getItem('hunimalis_consent');
            if(consent) {
                const choices = JSON.parse(consent);
                const mapCheckbox = document.getElementById('consent-maps');
                if(mapCheckbox) mapCheckbox.checked = choices.maps;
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
                const mapCheckbox = document.getElementById('consent-maps');
                if(mapCheckbox) preferences.maps = mapCheckbox.checked;
            }

            localStorage.setItem('hunimalis_consent', JSON.stringify(preferences));

            const banner = document.getElementById('cookie-banner');
            const modal = document.getElementById('cookie-modal');
            modal.classList.add('hidden');
            banner.classList.add('translate-y-full');
            setTimeout(() => banner.classList.add('hidden'), 500);

            window.location.reload();
        }
    </script>
    
</body>
</html>