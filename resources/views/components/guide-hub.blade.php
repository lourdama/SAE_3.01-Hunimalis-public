<div x-data="{ open: false }" x-cloak>
<div x-data="guideHunimalis()" class="relative z-50 font-sans text-gray-800">

    
    <button 
        @click="toggleHub()"
        class="fixed bottom-24 mb-2 right-6 mr-2 group flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 text-white rounded-full shadow-2xl hover:scale-110 transition-all duration-300 border-4 border-white z-50 focus:outline-none ring-4 ring-indigo-500/20"
        title="J'ai une question">
        
        <div class="relative w-full h-full flex items-center justify-center">
            <i x-show="!isOpen" class="fas fa-question text-3xl transform transition-transform duration-300 group-hover:rotate-12"></i>
            <i x-show="isOpen" class="fas fa-times text-2xl transform transition-transform duration-300 rotate-90 scale-110"></i>
        </div>

        <span x-show="!isOpen" class="absolute -top-2 -left-2 bg-yellow-400 text-yellow-900 text-[10px] font-black uppercase px-2 py-1 rounded-full border-2 border-white shadow-sm transform -rotate-12 animate-bounce">
            Aide
        </span>
    </button>

    
    <div 
        x-show="isOpen" 
        x-transition.opacity.duration.300ms
        class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-40"
        @click="closeHub()">
    </div>

    
    <div 
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-12 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-12 scale-95"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 md:p-6 pointer-events-none">
        
        <div class="bg-white w-full max-w-7xl h-[90vh] rounded-2xl shadow-2xl flex flex-col md:flex-row overflow-hidden pointer-events-auto border border-gray-200 ring-1 ring-black/5">
            
            
            <div class="w-full md:w-72 bg-gray-50 border-r border-gray-200 flex flex-col shrink-0">
                <div class="p-6 border-b border-gray-200 bg-white">
                    <h2 class="text-xl font-extrabold text-indigo-900 tracking-tight flex items-center gap-3">
                        <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600"><i class="fas fa-life-ring"></i></span>
                        Centre d'Aide
                    </h2>
                </div>

                <nav class="flex-1 overflow-y-auto p-4 space-y-1 custom-scrollbar">
                    <button @click="currentStep = 'intro'" :class="stepClass('intro')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-th-large group-hover:scale-110 transition-transform"></i></span> Menu Principal
                    </button>

                    <div class="mt-6 mb-2 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mon Compte</div>
                    <button @click="currentStep = 'profil'" :class="stepClass('profil')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-address-card group-hover:scale-110 transition-transform"></i></span> Mes Infos / Adresse
                    </button>
                    <button @click="currentStep = 'animaux'" :class="stepClass('animaux')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-dog group-hover:scale-110 transition-transform"></i></span> Mes Animaux
                    </button>

                    <div class="mt-6 mb-2 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Mes Actions</div>
                    <button @click="currentStep = 'search'" :class="stepClass('search')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-search-location group-hover:scale-110 transition-transform"></i></span> Trouver un Professionnel
                    </button>
                    <button @click="currentStep = 'rdv'" :class="stepClass('rdv')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-calendar-alt group-hover:scale-110 transition-transform"></i></span> Mes Rendez-vous
                    </button>
                    <button @click="currentStep = 'orders'" :class="stepClass('orders')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-file-invoice-dollar group-hover:scale-110 transition-transform"></i></span> Factures
                    </button>
                    <button @click="currentStep = 'shop'" :class="stepClass('shop')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-shopping-bag group-hover:scale-110 transition-transform"></i></span> Boutique
                    </button>

                    <div class="mt-6 mb-2 px-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Support</div>
                    <button @click="currentStep = 'chatbot'" :class="stepClass('chatbot')" class="w-full text-left px-4 py-3 rounded-xl text-sm font-bold transition-all flex items-center gap-3 group">
                        <span class="w-6 text-center"><i class="fas fa-robot group-hover:scale-110 transition-transform"></i></span> Assistant Virtuel
                    </button>
                </nav>
            </div>

            
            <div class="flex-1 flex flex-col bg-white h-full overflow-hidden relative">

            
                <button 
                    @click="closeHub()"
                    class="absolute top-6 right-6 z-50 w-10 h-10 bg-white text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full flex items-center justify-center transition-all shadow-sm border border-gray-100 hidden md:flex"
                    title="Fermer le guide">
                    <i class="fas fa-times text-xl"></i>
                </button>
                
                <div class="md:hidden p-4 border-b border-gray-100 flex justify-between items-center bg-indigo-50">
                    <span class="font-bold text-indigo-900">Aide</span>
                    <button @click="closeHub()" class="text-indigo-500 bg-white p-2 rounded-lg shadow-sm"><i class="fas fa-times"></i></button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 md:p-10 scroll-smooth bg-slate-50" id="guideContent">

                    
                    <div x-show="currentStep === 'intro'" class="animate-fade-in space-y-8">
                        <div class="text-center space-y-2 mb-10">
                            <h2 class="text-4xl font-black text-gray-900">Comment peut-on vous aider ?</h2>
                            <p class="text-gray-500 text-lg">Cliquez sur ce qui vous intéresse.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            
                            <button @click="currentStep = 'profil'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-indigo-500 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-truck-moving"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Je change d'adresse</h3>
                                <p class="text-gray-500 text-sm mt-2">Mettre à jour mes coordonnées pour les livraisons.</p>
                                <div class="mt-4 text-indigo-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>

                            <button @click="currentStep = 'animaux'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-pink-500 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-pink-100 rounded-xl flex items-center justify-center text-pink-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-dog"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Gérer mes animaux</h3>
                                <p class="text-gray-500 text-sm mt-2">Mettre à jour le poids ou la photo de mon chien/chat.</p>
                                <div class="mt-4 text-pink-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>

                            <button @click="currentStep = 'search'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-cyan-500 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-cyan-100 rounded-xl flex items-center justify-center text-cyan-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-search-location"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Trouver un Professionnel</h3>
                                <p class="text-gray-500 text-sm mt-2">Vétérinaire ou Toiletteur près de chez moi.</p>
                                <div class="mt-4 text-cyan-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>

                            <button @click="currentStep = 'orders'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-orange-500 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Mes Factures</h3>
                                <p class="text-gray-500 text-sm mt-2">Télécharger mes factures en PDF.</p>
                                <div class="mt-4 text-orange-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>

                            <button @click="currentStep = 'shop'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-green-700 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-green-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Acheter un produit</h3>
                                <p class="text-gray-500 text-sm mt-2">Nourriture, jouets et accessoires.</p>
                                <div class="mt-4 text-green-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>

                            <button @click="currentStep = 'chatbot'" class="group bg-white p-6 rounded-2xl border-2 border-transparent hover:border-yellow-500 hover:shadow-xl transition-all text-left relative overflow-hidden">
                                <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <h3 class="font-bold text-gray-900 text-lg">Assistant Virtuel</h3>
                                <p class="text-gray-500 text-sm mt-2">Une question ? Notre IA vous répond 24/7.</p>
                                <div class="mt-4 text-yellow-600 font-bold text-sm flex items-center">Voir comment faire <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i></div>
                            </button>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'profil'" class="animate-fade-in space-y-10 max-w-5xl mx-auto">
                        
                        @php 
                            $firstAnimal = Auth::guard('client')->user()->animaux->first();
                            $animalName = $firstAnimal ? $firstAnimal->nomanimal : 'votre animal';
                        @endphp

                        <div class="border-l-4 border-indigo-600 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Gestion du Profil et Vie Privée</h2>
                            <p class="text-gray-500 mt-2 text-lg">Maîtrisez vos informations personnelles et les souvenirs de vos compagnons.</p>
                        </div>

                        <div class="grid lg:grid-cols-2 gap-8 items-start">
                            
                            
                            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-xl space-y-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900">Mettre à jour l'adresse</h4>
                                </div>
                                
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Tapez votre rue dans le champ <strong>Adresse</strong>. Une liste officielle apparaîtra : cliquez sur votre adresse exacte pour que la <strong>Ville</strong> et le <strong>Code Postal</strong> se remplissent instantanément.
                                </p>

                                <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-100 relative overflow-hidden">
                                    <div class="text-[9px] font-black text-indigo-400 uppercase mb-2">Simulation de saisie</div>
                                    <div class="w-full border-b border-indigo-300 pb-1 text-xs font-bold text-gray-800">10 Rue de la P...</div>
                                    <div class="mt-2 bg-white rounded-lg p-2 shadow-sm border border-indigo-200 flex items-center gap-2">
                                        <i class="fas fa-check-circle text-indigo-600 text-xs"></i>
                                        <span class="text-[10px] font-bold text-gray-900">10 Rue de la Paix, 75002 Paris</span>
                                    </div>
                                    <i class="fas fa-mouse-pointer absolute right-4 bottom-4 text-indigo-600 animate-bounce"></i>
                                </div>

                                <a href="{{ route('client.profil.show') }}" class="flex items-center justify-center py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl hover:bg-indigo-700 transition transform hover:-translate-y-1">
                                Accéder à mon profil <i class="fas fa-user-edit ml-2 text-xs"></i>
                            </a>
                            </div>

                            
                            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-xl space-y-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100">
                                        <i class="fas fa-camera"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900">Album de {{ $animalName }}</h4>
                                </div>

                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Pour ajouter, cliquez sur le bouton <strong>Ajouter</strong> ou le <strong>Plus (+)</strong> en haut à droite. Pour supprimer, allez sur l'image et cliquez sur la <strong>corbeille</strong> en haut à droite de l'image, puis validez par <strong>OK</strong>.
                                </p>

                                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Galerie Photo</span>
                                        <div class="w-6 h-6 bg-indigo-600 text-white rounded flex items-center justify-center text-[10px] shadow-md"><i class="fas fa-plus"></i></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="relative aspect-square rounded-xl overflow-hidden border-2 border-white shadow-sm group">
                                            <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?w=200" class="w-full h-full object-cover">
                                            
                                            <div class="absolute top-1 right-1 bg-red-500 text-white w-6 h-6 rounded-lg flex items-center justify-center shadow-lg cursor-pointer transform hover:scale-110 transition">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                            </div>
                                        </div>
                                        
                                        <a href="{{ route('client.profil.show') }}" class="aspect-square rounded-xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center bg-white hover:bg-indigo-50 hover:border-indigo-300 transition-colors cursor-pointer group">
                                            <i class="fas fa-image text-gray-300 mb-1 group-hover:text-indigo-400 transition-colors"></i>
                                            <span class="text-[8px] font-black text-gray-400 uppercase group-hover:text-indigo-500 transition-colors">Ajouter</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="bg-white p-8 rounded-3xl border border-indigo-100 shadow-xl space-y-6">
                            <div class="flex items-center gap-4 text-indigo-600 mb-2">
                                <i class="fas fa-user-shield text-2xl"></i>
                                <h4 class="font-black uppercase text-sm tracking-widest text-gray-900">Transparence et droit à l'oubli</h4>
                            </div>

                            <div class="space-y-6">
                                
                                <div class="flex flex-col md:flex-row justify-between items-center bg-indigo-50/50 rounded-xl p-4 border border-indigo-100">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-export text-indigo-600 text-sm"></i>
                                            <h4 class="font-bold text-gray-700 text-sm">Exporter mes données</h4>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1 max-w-sm leading-relaxed">
                                            Le bouton <strong>Télécharger JSON</strong> vous permet de récupérer un fichier contenant l'intégralité des informations que nous possédons sur vous (Profil, animaux, historique, factures).
                                        </p>
                                    </div>
                                    <a href="{{ route('client.profil.show') }}" target="_blank" class="whitespace-nowrap px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-md transition-colors flex items-center">
                                        <i class="fas fa-download mr-2"></i> Télécharger (JSON)
                                    </a>
                                </div>

                                
                                <div class="flex flex-col md:flex-row justify-between items-center bg-red-50/50 rounded-xl p-4 border border-red-100">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center gap-2 text-red-700">
                                            <i class="fas fa-user-slash text-sm"></i>
                                            <h4 class="font-bold text-sm">Demander la suppression du compte</h4>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1 max-w-sm leading-relaxed">
                                            Cette action envoie une requête officielle à notre <strong>secrétariat</strong> pour effacer votre compte. Vos données seront supprimées, sauf vos factures qui seront conservées mais <strong>anonymisées</strong>.
                                        </p>
                                    </div>
                                    
                                    <form action="{{ route('client.profil.show') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir envoyer cette demande officielle de suppression au secrétariat ?');">
                                        @csrf
                                        <button type="submit" class="whitespace-nowrap px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-bold rounded-lg transition-colors flex items-center cursor-pointer shadow-sm">
                                            <i class="fas fa-paper-plane mr-2"></i> Envoyer la demande
                                        </button>
                                    </form>
                                </div>
                                
                                <p class="text-[10px] text-gray-400 italic text-center leading-normal">
                                    Note : Conformément au RGPD, certaines données de facturation doivent légalement être conservées de façon anonyme pendant une durée déterminée avant suppression définitive.
                                </p>
                            </div>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'animaux'" class="animate-fade-in space-y-8 max-w-4xl mx-auto">
                        <div class="border-l-4 border-pink-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900">Mes Animaux</h2>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 flex flex-col md:flex-row gap-8">
                            <div class="flex-1 space-y-4">
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                                    <h4 class="font-bold text-yellow-800 flex items-center"><i class="fas fa-info-circle mr-2"></i> Important</h4>
                                    <p class="text-sm text-yellow-700 mt-1">
                                        Pour ajouter un nouvel animal, veuillez le demander à votre vétérinaire ou toiletteur lors de votre prochain rendez-vous. Ils créeront la fiche pour vous.
                                    </p>
                                </div>

                                <h3 class="font-bold text-gray-800 text-lg">Ce que vous pouvez faire :</h3>
                                <p class="text-gray-600">
                                    Vous pouvez mettre à jour les informations de vos animaux existants, comme :
                                </p>
                                <ul class="space-y-2 text-gray-700">
                                    <li class="flex items-center"><i class="fas fa-weight text-pink-500 mr-2 w-5"></i> Le poids (important pour les dosages !)</li>
                                    <li class="flex items-center"><i class="fas fa-ruler-vertical text-pink-500 mr-2 w-5"></i> La taille</li>
                                    <li class="flex items-center"><i class="fas fa-camera text-pink-500 mr-2 w-5"></i> La photo de profil</li>
                                </ul>

                                <div class="grid grid-cols-1 gap-3">
                                    <a href="{{ route('client.animaux.index') }}" class="inline-flex items-center justify-center py-4 bg-pink-600 text-white font-bold rounded-xl shadow-lg hover:bg-pink-700 transition transform hover:-translate-y-1">
                                        Gérer mes Animaux <i class="fas fa-paw ml-2"></i>
                                    </a>
                                    <a href="{{ route('client.search') }}" class="inline-flex items-center justify-center py-4 bg-white border-2 border-pink-600 text-pink-600 font-bold rounded-xl hover:bg-pink-50 transition">
                                        Consulter un professionnel <i class="fas fa-user-md ml-2"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="w-full md:w-64 bg-gray-50 rounded-xl p-4 flex flex-col items-center justify-center border border-gray-200">
                                <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Chien" class="w-24 h-24 rounded-full object-cover shadow-md mb-3 border-4 border-white">
                                <div class="text-xs text-gray-500 text-center px-4">
                                    Mettez une belle photo pour que le professionnel reconnaisse votre compagnon !
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'search'" class="animate-fade-in space-y-12 max-w-5xl mx-auto">
                        
                        @auth('client')
                        
                        @php 
                            $firstAnimal = Auth::guard('client')->user()->animaux->first();
                            $animalName = $firstAnimal ? $firstAnimal->nomanimal : 'votre animal';
                        @endphp

                        
                        <div class="border-l-4 border-blue-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Trouver un Professionnel et Services</h2>
                            <p class="text-gray-500 mt-2 text-lg">Comment différencier une prise de rendez-vous d'un achat de produit ?</p>
                        </div>

                        
                        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-xl relative overflow-hidden">
                            
                            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-full -mr-16 -mt-16"></div>
                            
                            <div class="space-y-8">
                                
                                <div class="flex items-start gap-5">
                                    <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-lg shadow-blue-200">
                                        <i class="fas fa-search-location text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 text-lg mb-1">Localiser un professionnel</h3>
                                        <p class="text-gray-600 text-sm leading-relaxed">
                                            Saisissez soit votre <strong>ville</strong>, soit votre <strong>code postal</strong> dans la barre de recherche prévue à cet effet. La carte se mettra automatiquement à jour pour vous afficher les experts à proximité.
                                        </p>
                                    </div>
                                </div>

                                
                                <div class="flex items-start gap-5">
                                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                                        <i class="fas fa-mouse-pointer text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 text-lg mb-1">Choisir votre besoin</h3>
                                        <p class="text-gray-600 text-sm leading-relaxed">
                                            Une fois le professionnel trouvé, utilisez les boutons situés sur la <strong>droite de sa fiche</strong> selon votre besoin actuel :
                                        </p>
                                        <div class="mt-4 flex flex-wrap gap-3">
                                            <div class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-[10px] font-black rounded-xl uppercase tracking-wider shadow-md">
                                                <i class="fas fa-calendar-alt"></i> Prendre RDV
                                            </div>
                                            <div class="flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-[10px] font-black rounded-xl uppercase tracking-wider shadow-md">
                                                <i class="fas fa-shopping-bag"></i> Produits
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="bg-amber-50 p-5 rounded-2xl border border-amber-100 flex items-center gap-4">
                                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-amber-500 shadow-sm shrink-0">
                                        <i class="fas fa-map-signs"></i>
                                    </div>
                                    <p class="text-xs text-amber-800 leading-relaxed font-medium">
                                        Si aucun établissement ne s'affiche sur la zone sélectionnée, il suffit de <strong>changer de ville</strong> dans la recherche pour explorer les secteurs voisins.
                                    </p>
                                </div>
                            </div>
                        </div>

                        
                        <div class="space-y-6">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 rounded-3xl overflow-hidden border border-gray-200 shadow-2xl">
                                
                                
                                <div class="bg-blue-600 p-8 text-white relative">
                                    <div class="absolute top-4 right-4 opacity-20 text-6xl"><i class="fas fa-stethoscope"></i></div>
                                    <div class="inline-block px-3 py-1 bg-blue-500 rounded-full text-[10px] font-black uppercase mb-4 tracking-tighter">Option A : Le Rendez-vous</div>
                                    <h4 class="text-2xl font-black mb-4">{{ $animalName }} doit être consulté</h4>
                                    <div class="space-y-3 mb-8">
                                        <div class="flex items-center gap-3 text-sm bg-blue-700/30 p-3 rounded-xl">
                                            <i class="fas fa-clock w-5 text-center"></i>
                                            <span>Vous réservez une <strong>heure précise</strong></span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm bg-blue-700/30 p-3 rounded-xl">
                                            <i class="fas fa-user-md w-5 text-center"></i>
                                            <span>{{ $animalName }} reçoit un <strong>soin médical</strong></span>
                                        </div>
                                    </div>
                                    <div class="bg-white/10 p-4 rounded-2xl border border-white/20 italic text-xs">
                                        "Je réserve pour mardi à 14h chez mon vétérinaire."
                                    </div>
                                </div>

                                
                                <div class="bg-emerald-600 p-8 text-white relative">
                                    <div class="absolute top-4 right-4 opacity-20 text-6xl"><i class="fas fa-box-open"></i></div>
                                    <div class="inline-block px-3 py-1 bg-emerald-500 rounded-full text-[10px] font-black uppercase mb-4 tracking-tighter">Option B : La Boutique</div>
                                    <h4 class="text-2xl font-black mb-4">{{ $animalName }} n'a plus de croquettes</h4>
                                    <div class="space-y-3 mb-8">
                                        <div class="flex items-center gap-3 text-sm bg-emerald-700/30 p-3 rounded-xl">
                                            <i class="fas fa-shopping-cart w-5 text-center"></i>
                                            <span>Vous achetez un <strong>objet physique</strong></span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm bg-emerald-700/30 p-3 rounded-xl">
                                            <i class="fas fa-store w-5 text-center"></i>
                                            <span>Récupération en <strong>Click et Collect</strong></span>
                                        </div>
                                    </div>
                                    <div class="bg-white/10 p-4 rounded-2xl border border-white/20 italic text-xs">
                                        "J'achète le sac de 10kg et je passe le prendre quand je veux."
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="bg-white p-8 rounded-3xl border-2 border-dashed border-gray-200 text-center">
                            <h4 class="font-bold text-gray-900 text-lg mb-2">Le saviez-vous ?</h4>
                            <p class="text-sm text-gray-500 leading-relaxed max-w-2xl mx-auto">
                                Les produits vendus sur Hunimalis sont ceux de vos <strong>professionnels locaux</strong>. En achetant ici, vous profitez de la qualité d'expert tout en soutenant votre vétérinaire ou toiletteur habituel.
                            </p>
                        </div>

                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('client.search') }}" class="group flex items-center justify-center py-5 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition transform hover:-translate-y-1">
                                TROUVER UN CRÉNEAU RDV <i class="fas fa-calendar-alt ml-3 group-hover:rotate-12 transition-transform"></i>
                            </a>
                            <a href="{{ route('client.shop') }}" class="group flex items-center justify-center py-5 bg-emerald-600 text-white font-black rounded-2xl shadow-xl shadow-emerald-200 hover:bg-emerald-700 transition transform hover:-translate-y-1">
                                VOIR LA BOUTIQUE PRO <i class="fas fa-shopping-bag ml-3 group-hover:scale-125 transition-transform"></i>
                            </a>
                        </div>
                        @endauth
                    </div>

                    
                    <div x-show="currentStep === 'shop'" class="animate-fade-in space-y-8 max-w-5xl mx-auto">
                        <div class="border-l-4 border-green-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900">La Boutique</h2>
                        </div>

                        <div class="grid md:grid-cols-2 gap-12">
                            
                            <div class="space-y-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                                    <i class="fas fa-info-circle text-green-500"></i> Guide d'achat
                                </h3>
                                
                                <div class="space-y-6">
                                    
                                    
                                    <div class="flex gap-4">
                                        <div class="shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-black shadow-sm text-sm">
                                            1
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide mb-1">Accéder à la boutique</h4>
                                            <p class="text-gray-500 text-sm mb-2">Retrouvez l'onglet "Boutique" dans le menu principal ou cliquez ci-dessous.</p>
                                            <a href="{{ route('client.shop') }}" class="inline-flex items-center px-3 py-1.5 bg-green-50 text-green-700 text-xs font-bold rounded hover:bg-green-100 transition border border-green-100">
                                                Ouvrir la boutique <i class="fas fa-external-link-alt ml-2"></i>
                                            </a>
                                        </div>
                                    </div>

                                    
                                    <div class="flex gap-4">
                                        <div class="shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-black shadow-sm text-sm">
                                            2
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide mb-1">Rechercher & Choisir</h4>
                                            <p class="text-gray-500 text-sm leading-relaxed">
                                                Utilisez la barre de recherche. Une fois trouvé, cliquez sur le bouton <span class="font-bold text-gray-700 bg-gray-100 px-1 rounded">Ajouter</span>.
                                            </p>
                                        </div>
                                    </div>

                                    
                                    <div class="flex gap-4">
                                        <div class="shrink-0 w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-black shadow-sm text-sm">
                                            3
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide mb-1">Gérer votre panier</h4>
                                            <p class="text-gray-500 text-sm leading-relaxed">
                                                Allez dans "Mon Panier" pour vérifier et ajuster les quantités.
                                            </p>
                                        </div>
                                    </div>

                                    
                                    <div class="flex gap-4">
                                        <div class="shrink-0 w-10 h-10 rounded-full bg-green-600 text-white flex items-center justify-center font-bold shadow-md text-sm">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wide mb-1">Paiement</h4>
                                            <p class="text-gray-500 text-sm">
                                                Cliquez sur <span class="font-bold text-gray-700">Payer la commande</span> pour finaliser l'achat.
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 h-fit">
                                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-shopping-basket text-green-600 mr-2"></i> Votre Panier Actuel
                                </h3>

                                @if(session('cart') && count(session('cart')) > 0)
                                    <div class="space-y-3 mb-6 max-h-64 overflow-y-auto custom-scrollbar pr-2">
                                        @foreach(session('cart') as $id => $details)
                                            <div class="bg-white p-3 rounded-lg border border-gray-100 shadow-sm flex justify-between items-center">
                                                <div>
                                                    <div class="font-bold text-sm text-gray-800">{{ $details['name'] }}</div>
                                                    <div class="text-xs text-gray-500">Qté: {{ $details['quantity'] }}</div>
                                                </div>
                                                <div class="font-bold text-sm text-green-600">
                                                    {{ number_format($details['price'] * (1 + $details['tax']/100) * $details['quantity'], 2) }} €
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="border-t border-gray-200 pt-4 flex justify-between items-center mb-4">
                                        <span class="text-sm text-gray-600">Total estimé</span>
                                        @php
                                            $totalTTC = 0;
                                            foreach(session('cart') as $d) {
                                                $totalTTC += $d['price'] * (1 + $d['tax']/100) * $d['quantity'];
                                            }
                                        @endphp
                                        <span class="font-black text-lg text-gray-900">{{ number_format($totalTTC, 2) }} €</span>
                                    </div>

                                    
                                @else
                                    <div class="text-center py-8">
                                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto text-gray-400 mb-3">
                                            <i class="fas fa-shopping-basket text-2xl"></i>
                                        </div>
                                        <p class="text-gray-500 text-sm">Votre panier est vide pour le moment.</p>
                                        <p class="text-xs text-gray-400 mt-2">Suivez les étapes à gauche pour le remplir !</p>
                                    </div>
                                @endif

                                <a href="{{ route('client.cart.index') }}" class="block w-full text-center py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">
                                        Voir mon panier
                                    </a>
                            </div>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'orders'" class="animate-fade-in space-y-8 max-w-5xl mx-auto">
                        <div class="border-l-4 border-orange-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900">Mes Factures</h2>
                        </div>

                        <div class="grid md:grid-cols-2 gap-12 items-center">
                            
                            <div class="space-y-6">
                                <h3 class="text-xl font-bold text-orange-900">Vos documents administratifs</h3>
                                <p class="text-gray-600 text-lg leading-relaxed">
                                    Plus besoin de chercher ! Toutes vos factures (boutique et prestations) sont générées automatiquement et archivées dans votre espace.
                                </p>

                                <div class="bg-orange-50 p-5 rounded-xl border border-orange-100 space-y-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-white text-orange-600 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-magic"></i>
                                        </div>
                                        <div>
                                            <span class="block font-bold text-gray-800">Automatique</span>
                                            <span class="text-sm text-gray-500">Générée dès le paiement validé.</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-white text-orange-600 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-leaf"></i>
                                        </div>
                                        <div>
                                            <span class="block font-bold text-gray-800">Écologique</span>
                                            <span class="text-sm text-gray-500">Format 100% numérique (PDF).</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-white text-orange-600 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <div>
                                            <span class="block font-bold text-gray-800">Historique</span>
                                            <span class="text-sm text-gray-500">Retrouvez toutes vos anciennes factures.</span>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('client.orders.index') }}" class="inline-flex items-center px-6 py-3 bg-orange-600 text-white font-bold rounded-xl shadow-md hover:bg-orange-700 transition transform hover:-translate-y-0.5">
                                    Consulter mon historique <i class="fas fa-history ml-2"></i>
                                </a>
                            </div>

                            
                            <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-200 relative overflow-hidden group">
                                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-400 to-red-500"></div>
                                
                                <h4 class="font-bold text-gray-800 mb-6 flex items-center">
                                    <span class="bg-gray-800 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs mr-3">?</span>
                                    Comment télécharger ?
                                </h4>

                                <div class="space-y-6">
                                    <div class="flex gap-4 opacity-100">
                                        <div class="flex flex-col items-center">
                                        <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shadow-sm">1</div>
                                            <div class="h-full w-0.5 bg-gray-200 my-1"></div>
                                        </div>
                                        <div class="pb-4">
                                            <p class="text-sm text-gray-800 font-bold mb-3">Allez dans "Mes Commandes"</p>
                                        </div>
                                    </div>

                                    <div class="flex gap-4">
                                        <div class="flex flex-col items-center">
                                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shadow-sm">2</div>
                                        </div>
                                        <div class="w-full">
                                            <p class="text-sm text-gray-800 font-bold mb-3">Cliquez sur le bouton PDF</p>
                                            
                                            
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between shadow-sm relative">
                                                <div>
                                                    <div class="text-xs text-gray-500 uppercase tracking-wider">Commande</div>
                                                    <div class="font-mono font-bold text-gray-800">#CMD-4092</div>
                                                </div>
                                                <div class="hidden sm:block">
                                                    <div class="text-xs text-gray-500">Date</div>
                                                    <div class="text-sm text-gray-800">24/01</div>
                                                </div>
                                                
                                                <button class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-md flex items-center gap-2 hover:bg-red-600 transition ring-4 ring-red-100">
                                                    <i class="fas fa-file-pdf"></i> <span class="hidden sm:inline">PDF</span>
                                                </button>

                                                
                                                <div class="absolute -right-2 -bottom-6 text-orange-500 text-2xl animate-bounce">
                                                    <i class="fas fa-hand-pointer rotate-[-20deg]"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'rdv'" class="animate-fade-in space-y-8 max-w-4xl mx-auto">
                        <div class="border-l-4 border-yellow-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900">Mes Rendez-vous</h2>
                        </div>
                         
                         <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                             <div class="p-8 bg-yellow-50 border-b border-yellow-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                 <div>
                                     <h3 class="font-bold text-xl text-yellow-900">Gérez votre planning</h3>
                                     <p class="text-yellow-700/80 text-sm mt-1">Retrouvez ici tous vos rendez-vous passés et futurs.</p>
                                 </div>
                                 <a href="{{ route('client.rendezvous.index') }}" class="inline-flex items-center px-6 py-3 bg-yellow-500 text-white font-bold rounded-xl shadow-md hover:bg-yellow-600 transition transform hover:-translate-y-0.5">
                                     Accéder à l'agenda <i class="fas fa-calendar-check ml-2"></i>
                                 </a>
                             </div>
                             
                             <div class="p-8">
                                 <h4 class="font-bold text-gray-800 mb-4">À savoir :</h4>
                                 <ul class="space-y-4">
                                     <li class="flex items-start">
                                         <div class="shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3 mt-0.5"><i class="fas fa-check"></i></div>
                                         <p class="text-gray-600 text-sm"><span class="font-bold text-gray-900">CONFIRMÉ :</span> Votre créneau est validé par le professionnel. Un rendez-vous est confirmé lorsque le professionnel le valide.</p>
                                     </li>
                                     <li class="flex items-start">
                                         <div class="shrink-0 w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center mr-3 mt-0.5"><i class="fas fa-hourglass-half"></i></div>
                                         <p class="text-gray-600 text-sm"><span class="font-bold text-gray-900">EN ATTENTE :</span> Le professionnel examine votre demande.</p>
                                     </li>
                                     <li class="flex items-start">
                                         <div class="shrink-0 w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center mr-3 mt-0.5"><i class="fas fa-ban"></i></div>
                                         <p class="text-gray-600 text-sm"><span class="font-bold text-gray-900">ANNULATION :</span> Pour annuler un rendez-vous, veuillez contacter directement l'établissement par téléphone.</p>
                                     </li>
                                 </ul>
                             </div>
                         </div>
                         <p class="text-gray-700 text-lg mb-4">Vos rendez-vous à venir :</p>
                         <div class="bg-white p-6 rounded-2xl border border-gray-200 flex items-center justify-between shadow-sm">
                             <div>
                                 <div class="font-bold text-gray-800 text-lg">Consultation Vaccin</div>
                                 <div class="text-gray-500">Mardi 24 Janvier à 14h00</div>
                             </div>
                             <span class="px-3 py-1 bg-green-100 text-green-700 font-bold rounded-full text-xs">CONFIRMÉ</span>
                         </div>
                         <div class="grid grid-cols-1 gap-3">
                            <a href="{{ route('client.search') }}" class="inline-flex items-center justify-center py-4 bg-white border-2 border-yellow-500 text-yellow-600 font-bold rounded-xl hover:bg-yellow-50 transition">
                                Prendre un nouveau RDV <i class="fas fa-plus ml-2"></i>
                            </a>
                        </div>
                    </div>

                    
                    <div x-show="currentStep === 'chatbot'" class="animate-fade-in space-y-8 max-w-5xl mx-auto">
                        <div class="border-l-4 border-teal-500 pl-6 mb-8">
                            <h2 class="text-3xl font-black text-gray-900">Assistant Virtuel</h2>
                        </div>

                        <div class="bg-teal-50 rounded-2xl p-8 border border-teal-100 flex flex-col lg:flex-row gap-12 items-start">
                            <div class="flex-1 space-y-6">
                                <div>
                                    <h3 class="text-2xl font-bold text-teal-900 mb-2">Une question ?</h3>
                                    <p class="text-teal-800 text-lg leading-relaxed">
                                        Notre Assistant Virtuel est disponible <strong>24h/24 et 7j/7</strong> pour vous aider instantanément.
                                    </p>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="bg-white p-4 rounded-xl border border-teal-100 shadow-sm flex items-center gap-3 transition hover:shadow-md">
                                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xl shadow-inner">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Disponibilité</div>
                                            <div class="text-base font-black text-gray-800">24h / 24</div>
                                        </div>
                                    </div>

                                    <div class="bg-white p-4 rounded-xl border border-teal-100 shadow-sm flex items-center gap-3 transition hover:shadow-md">
                                        <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 text-xl shadow-inner">
                                            <i class="fas fa-bolt"></i>
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Réponse</div>
                                            <div class="text-base font-black text-gray-800">Instantanée</div>
                                        </div>
                                    </div>

                                    <div class="bg-white p-4 rounded-xl border border-teal-100 shadow-sm flex items-center gap-3 transition hover:shadow-md sm:col-span-2">
                                        <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 text-xl shadow-inner">
                                            <i class="fas fa-brain"></i>
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Technologie</div>
                                            <div class="text-base font-black text-gray-800">Intelligence Artificielle</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="w-full lg:w-96 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden self-center lg:self-start">
                                <div class="bg-gradient-to-r from-teal-600 to-teal-500 p-4 flex items-center justify-between shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-white backdrop-blur-sm">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                        <span class="text-white font-bold text-sm tracking-wide">Assistant Hunimalis</span>
                                    </div>
                                    <div class="flex items-center gap-2 bg-white/10 px-2 py-1 rounded-full">
                                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                        <span class="text-[10px] text-white font-medium">En ligne</span>
                                    </div>
                                </div>
                                
                                <div class="p-5 bg-gray-50 flex flex-col gap-4 min-h-[320px]">
                                    <div class="self-end bg-teal-600 text-white text-sm py-2.5 px-4 rounded-2xl rounded-tr-none shadow-sm max-w-[85%]">
                                        Comment télécharger ma facture ?
                                    </div>
                                    
                                    <div class="flex items-end gap-2">
                                        <div class="w-6 h-6 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 text-xs mb-1">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                        <div class="bg-white text-gray-700 text-sm py-2.5 px-4 rounded-2xl rounded-tl-none border border-gray-200 shadow-sm max-w-[85%]">
                                            Rendez-vous dans la rubrique <strong>"Mes Factures"</strong> de votre espace client ! 📄
                                        </div>
                                    </div>

                                    <div class="self-end bg-teal-600 text-white text-sm py-2.5 px-4 rounded-2xl rounded-tr-none shadow-sm max-w-[85%]">
                                        Super, merci !
                                    </div>
                                    
                                    <div class="mt-auto pt-4 flex justify-center">
                                        <div class="bg-teal-50 text-teal-600 text-xs font-bold py-2 px-4 rounded-full border border-teal-100 animate-bounce shadow-sm">
                                            👇 Cliquez sur le bouton en bas à droite
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/60 p-4 rounded-xl border border-teal-100">
                            <p class="text-xs font-bold text-teal-600 uppercase tracking-widest mb-3">Exemples de demandes :</p>
                            <ul class="flex flex-col md:flex-row gap-3">
                                <li class="flex-1 flex items-center text-teal-800 bg-white p-3 rounded-lg shadow-sm border border-teal-50 text-xs font-medium">
                                    <span class="shrink-0 w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center mr-3"><i class="fas fa-search"></i></span>
                                    "Vétérinaire Lyon"
                                </li>
                                <li class="flex-1 flex items-center text-teal-800 bg-white p-3 rounded-lg shadow-sm border border-teal-50 text-xs font-medium">
                                    <span class="shrink-0 w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center mr-3"><i class="fas fa-box"></i></span>
                                    "Ma commande ?"
                                </li>
                                <li class="flex-1 flex items-center text-teal-800 bg-white p-3 rounded-lg shadow-sm border border-teal-50 text-xs font-medium">
                                    <span class="shrink-0 w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center mr-3"><i class="fas fa-file-pdf"></i></span>
                                    "Ma facture"
                                </li>
                            </ul>
                        </div>
                    </div>

                    
                    <div class="mt-16 pt-8 border-t border-gray-200 text-center">
                        <p class="text-gray-400 text-xs">Guide interactif Hunimalis © {{ date('Y') }}</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script nonce="{{ $cspNonce }}">
    function guideHunimalis() {
        return {
            isOpen: false,
            currentStep: 'intro',
            toggleHub() { this.isOpen = !this.isOpen; },
            closeHub() { this.isOpen = false; },
            stepClass(step) {
                return this.currentStep === step 
                    ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 translate-x-2' 
                    : 'text-gray-600 hover:bg-white hover:shadow-sm hover:text-indigo-600 hover:translate-x-1';
            }
        }
    }
</script>

<style nonce="{{ $cspNonce }}">
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>