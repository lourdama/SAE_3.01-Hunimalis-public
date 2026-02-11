@extends('layouts.app')

@section('header')
    Mon Panier
@endsection

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Votre sélection</h2>

            @if(isset($cart) && count($cart) > 0)
                <a href="{{ route('client.shop') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold transition flex items-center group">
                    <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i> Continuer les achats
                </a>
            @endif
        </div>

        @if(isset($cart) && count($cart) > 0)
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Produit</th>
                            <th class="px-6 py-4 text-center">Quantité</th>
                            <th class="px-6 py-4 text-right">Prix Total</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($cart as $id => $details)
                            <tr id="row-product-{{ $id }}" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-800 text-lg">{{ $details['name'] }}</p>
                                    <p class="text-sm text-gray-500 flex items-center mt-1">
                                        <i class="fas fa-store mr-1 text-gray-400"></i>
                                        Vendu par : {{ $details['groomer'] }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-center">
                                        <div class="flex justify-center items-center space-x-3 bg-gray-100 rounded-full w-fit mx-auto px-2 py-1">
                                            
                                            <button type="button" 
                                                    onclick="updateCart('{{ $id }}', 'minus')" 
                                                    class="w-8 h-8 rounded-full bg-white text-gray-600 hover:text-red-500 hover:shadow-sm flex items-center justify-center transition focus:outline-none">
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            
                                            <span id="qty-display-{{ $id }}" class="font-bold text-gray-800 w-8 text-center select-none">
                                                {{ $details['quantity'] }}
                                            </span>
                                            
                                            <button type="button" 
                                                    onclick="updateCart('{{ $id }}', 'plus')" 
                                                    class="w-8 h-8 rounded-full bg-white text-gray-600 hover:text-green-600 hover:shadow-sm flex items-center justify-center transition focus:outline-none">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>

                                        <p id="error-msg-{{ $id }}" class="hidden text-red-600 text-[10px] mt-1 font-bold text-center uppercase tracking-wide animate-pulse">
                                            Stock Max Atteint
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-800 text-lg">
                                    <span id="total-line-{{ $id }}">
                                        {{ number_format(($details['price'] * (1 + $details['tax']/100) * $details['quantity']), 2) }} €
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('client.cart.remove') }}" method="POST">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button class="text-gray-400 hover:text-red-500 transition p-2 rounded-full hover:bg-red-50">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="bg-gray-50 px-8 py-6 border-t border-gray-200">
                    <div class="flex flex-col items-end space-y-2">
                        <div class="text-sm text-gray-500">Total estimé (TTC)</div>
                        @php
                            $totalTTC = 0;
                            foreach($cart as $d) {
                                $totalTTC += $d['price'] * (1 + $d['tax']/100) * $d['quantity'];
                            }
                        @endphp
                        <span id="grand-total-display" class="text-4xl font-extrabold text-indigo-600">{{ number_format($totalTTC, 2) }} €</span>
                    </div>
                </div>

                
                <div class="p-8 bg-white flex flex-col items-end">
                    <form action="{{ route('client.cart.checkout') }}" method="POST" id="checkout-form">
                        @csrf
                        
                        
                        <div class="mb-4 flex items-center justify-end">
                            <input id="cgv-checkbox" type="checkbox" required 
                                   class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer">
                            <label for="cgv-checkbox" class="ml-2 text-sm text-gray-700 cursor-pointer select-none">
                                J'ai lu et j'accepte les <a href="{{ route('legal.cgv') }}" target="_blank" class="text-indigo-600 font-bold hover:underline">Conditions Générales de Vente</a>.
                            </label>
                        </div>

                        <button type="submit" id="pay-btn" disabled 
                                class="bg-indigo-600 text-white px-10 py-4 rounded-xl font-bold shadow-lg transition transform flex items-center text-lg opacity-50 cursor-not-allowed">
                            <i class="fas fa-lock mr-3"></i> Payer la commande
                        </button>
                    </form>
                </div>
            </div>
        @else
            
            <div class="bg-white rounded-3xl shadow-xl p-12 text-center border border-gray-100 max-w-2xl mx-auto mt-12">
                <div class="mb-6 relative inline-block">
                    <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto text-indigo-400">
                        <i class="fas fa-shopping-basket text-4xl"></i>
                    </div>
                    <div class="absolute bottom-0 right-0 bg-white rounded-full p-1.5 shadow-sm border border-gray-100">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                    </div>
                </div>
                
                <h3 class="text-2xl font-black text-gray-800 mb-3">Votre panier est vide</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto leading-relaxed">
                    On dirait que vous n'avez pas encore trouvé votre bonheur. Jetez un œil à nos dernières nouveautés !
                </p>
                
                <a href="{{ route('client.shop') }}" class="inline-flex items-center bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg hover:shadow-indigo-500/30 transform hover:-translate-y-1">
                    <i class="fas fa-store mr-2"></i> Découvrir la boutique
                </a>
            </div>
        @endif
    </div>

    <script nonce="{{ $cspNonce }}">
        // --- LOGIQUE CGV ---
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('cgv-checkbox');
            const payBtn = document.getElementById('pay-btn');

            if(checkbox && payBtn) {
                // Fonction pour mettre à jour l'état du bouton
                function togglePayment() {
                    if(checkbox.checked) {
                        payBtn.disabled = false;
                        payBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        payBtn.classList.add('hover:bg-indigo-700', 'hover:shadow-indigo-500/30', 'hover:-translate-y-1');
                    } else {
                        payBtn.disabled = true;
                        payBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        payBtn.classList.remove('hover:bg-indigo-700', 'hover:shadow-indigo-500/30', 'hover:-translate-y-1');
                    }
                }
                checkbox.addEventListener('change', togglePayment);
                checkbox.checked = false;
                togglePayment();
            }
        });

        // --- LOGIQUE MISE À JOUR PANIER ---
        function updateCart(productId, action) {
            const row = document.getElementById('row-product-' + productId);
            const qtySpan = document.getElementById('qty-display-' + productId);
            const lineTotalSpan = document.getElementById('total-line-' + productId);
            const errorMsg = document.getElementById('error-msg-' + productId);
            const grandTotalSpan = document.getElementById('grand-total-display');

            if(row) row.style.opacity = '0.7';

            fetch("{{ route('client.cart.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest' 
                },
                body: JSON.stringify({ id: productId, action: action })
            })
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau ou redirection');
                return response.json();
            })
            .then(data => {
                if(row) row.style.opacity = '1';

                if (data.removed) {
                    if(row) row.remove();
                    if(data.cartTotal === "0.00 €") location.reload();
                    else if(grandTotalSpan) grandTotalSpan.innerText = data.cartTotal;
                } else {
                    if(qtySpan) qtySpan.innerText = data.quantity;
                    if(lineTotalSpan) lineTotalSpan.innerText = data.itemTotal;
                    if(grandTotalSpan) grandTotalSpan.innerText = data.cartTotal;

                    if (data.error && errorMsg) {
                        errorMsg.classList.remove('hidden');
                        setTimeout(() => { errorMsg.classList.add('hidden'); }, 3000); 
                    } else if (errorMsg) {
                        errorMsg.classList.add('hidden');
                    }
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                location.reload();
            });
        }
    </script>
@endsection