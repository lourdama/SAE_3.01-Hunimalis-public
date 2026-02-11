@extends('layouts.app')

@section('header')
    <div class="flex justify-between items-center w-full ml-2">
        <span class="text-xl font-bold">Boutique & Produits</span>
        <a href="{{ route('client.cart.index') }}" class="text-sm bg-indigo-600 text-white px-4 py-2 rounded-md shadow hover:bg-indigo-700 transition flex items-center">
            <i class="fas fa-shopping-cart mr-2"></i>
            Panier
            @if(session('cart'))
                <span class="ml-2 bg-white text-indigo-600 text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ count(session('cart')) }}
                </span>
            @endif
        </a>
    </div>
@endsection

@section('content')
    <div class="container mx-auto px-4 py-6">
       
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <form action="{{ route('client.shop') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                
                <div class="flex-1 w-full">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Recherche par produit</label>
                    <div class="relative">
                        <input type="text" id="live-search" name="search" value="{{ request('search') }}" 
                               placeholder="Ex: Croquettes, Laisse, Jouet..." 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 border pl-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Filtrer par Vendeur</label>
                    <select name="pro_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 border bg-white">
                        <option value="">Tous les vendeurs</option>
                        @foreach($professionnels as $pro)
                            <option value="{{ $pro->idpro }}" {{ request('pro_id') == $pro->idpro ? 'selected' : '' }}>
                                {{ $pro->nometablissement }} ({{ $pro->nompro }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-gray-800 text-white px-8 py-3 rounded-lg hover:bg-gray-700 transition font-semibold w-full md:w-auto shadow-md">
                    Filtrer
                </button>
            </form>
        </div>

        <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($produits as $produit)
                @php
                    $stockDispo = $produit->stock_previsionnel;
                @endphp
                <div class="product-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 flex flex-col border border-gray-100"
                     data-name="{{ $produit->nomproduit }}">
                    
                    <div class="h-48 bg-gray-200 w-full flex items-center justify-center overflow-hidden">
                        @if($produit->imagepath)
                            <img src="{{ asset('storage/' . $produit->imagepath) }}" alt="{{ $produit->nomproduit }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-box text-4xl text-gray-400"></i>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="mb-2 flex justify-between items-start">
                            <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full uppercase tracking-wide">
                                {{ $produit->professionnel->nometablissement ?? 'Hunimalis' }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-2 leading-tight">{{ $produit->nomproduit }}</h3>
                        
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4 flex-1">
                            {{ $produit->description ?? 'Aucune description disponible.' }}
                        </p>
                        
                        @if($stockDispo < 10 && $stockDispo > 0)
                            <p class="text-orange-600 text-xs font-bold mb-3 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                Attention il ne reste plus que {{ $stockDispo }} exemplaires
                            </p>
                        @endif

                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                            <div class="flex flex-col">
                                <span class="text-2xl font-bold text-gray-900">{{ number_format($produit->prix_ttc, 2) }} €</span>
                                <span class="text-xs text-gray-400">TTC</span>
                            </div>
                            
                            @if($stockDispo > 0)
                                <a href="{{ route('client.cart.add', $produit->idproduit) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition flex items-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                                    <i class="fas fa-plus mr-1"></i> Ajouter
                                </a>
                            @else
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-md text-xs font-bold border border-red-200">Rupture</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-lg shadow text-center">
                    <div class="text-gray-300 mb-4">
                        <i class="fas fa-search text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Aucun produit trouvé</h3>
                    <p class="text-gray-500">Essayez de modifier vos filtres de recherche.</p>
                </div>
            @endforelse
        </div>
        
        <div id="no-results-message" class="hidden text-center py-10 bg-white rounded-lg shadow mt-6">
            <p class="text-gray-500 text-lg">Aucun produit ne correspond à votre recherche instantanée.</p>
        </div>
    </div>

    <script nonce="{{ $cspNonce }}">
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('live-search');
            const cards = document.querySelectorAll('.product-card');
            const noResultsMessage = document.getElementById('no-results-message');

            function levenshtein(a, b) {
                if (a.length === 0) return b.length;
                if (b.length === 0) return a.length;
                const matrix = [];
                for (let i = 0; i <= b.length; i++) matrix[i] = [i];
                for (let j = 0; j <= a.length; j++) matrix[0][j] = j;
                for (let i = 1; i <= b.length; i++) {
                    for (let j = 1; j <= a.length; j++) {
                        if (b.charAt(i - 1) == a.charAt(j - 1)) {
                            matrix[i][j] = matrix[i - 1][j - 1];
                        } else {
                            matrix[i][j] = Math.min(
                                matrix[i - 1][j - 1] + 1,
                                matrix[i][j - 1] + 1,
                                matrix[i - 1][j] + 1
                            );
                        }
                    }
                }
                return matrix[b.length][a.length];
            }

            function normalizeString(str) {
                return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
            }

            function isFuzzyMatch(term, text) {
                if (text.includes(term)) return true;
                const words = text.split(" ");
                const tolerance = term.length > 5 ? 2 : 1; 
                
                for (let word of words) {
                    if (word.length < 3) continue; 
                    if (levenshtein(term, word) <= tolerance) return true;
                }
                return false;
            }

            searchInput.addEventListener('input', function() {
                const searchTerm = normalizeString(this.value.trim());
                let visibleCount = 0;

                cards.forEach(card => {
                    const rawName = card.getAttribute('data-name');
                    const normalizedName = normalizeString(rawName);

                    if (searchTerm === "" || isFuzzyMatch(searchTerm, normalizedName)) {
                        card.style.display = ''; 
                        visibleCount++;
                    } else {
                        card.style.display = 'none'; 
                    }
                });

                if (visibleCount === 0) {
                    noResultsMessage.classList.remove('hidden');
                } else {
                    noResultsMessage.classList.add('hidden');
                }
            });
        });
    </script>
@endsection