@extends('layouts.app')

@section('header', 'Modifier Produit')

@section('content')
<div class="container mx-auto max-w-6xl">
    <div class="mb-6">
        <a href="{{ route('produits.index') }}" class="text-gray-600 hover:text-indigo-600 font-medium flex items-center transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Retour au catalogue
        </a>
    </div>

    <form action="{{ route('produits.update', $produit->idproduit) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center border-b pb-2">
                        <i class="fas fa-box text-indigo-500 mr-2"></i> Informations Produit
                    </h3>

                    <div class="space-y-6">
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Image du produit</label>
                            <div class="relative">
                                <label for="image" id="dropZone" class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition border-gray-300 hover:border-indigo-400">
                                    
                                    <div id="dropZoneContent" class="flex flex-col items-center justify-center pt-5 pb-6 text-gray-500 {{ $produit->imagepath ? 'hidden' : '' }}">
                                        <i class="fas fa-cloud-upload-alt text-3xl mb-3 text-gray-400"></i>
                                        <p class="text-sm">Cliquez pour modifier l'image</p>
                                    </div>

                                    <input id="image" name="imagepath" type="file" accept="image/*" class="hidden"/>
                                </label>

                                <div id="previewWrapper" class="absolute inset-0 {{ $produit->imagepath ? '' : 'hidden' }} flex items-center justify-center bg-white bg-opacity-0 hover:bg-opacity-10 transition rounded-lg pointer-events-none">
                                    <img id="preview" 
                                         src="{{ $produit->imagepath ? asset('image/'.$produit->imagepath) : '' }}" 
                                         class="h-full w-full object-contain rounded-lg p-2 pointer-events-auto cursor-pointer"
                                         onclick="document.getElementById('image').click();">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Désignation</label>
                            <input type="text" name="nomproduit" value="{{ old('nomproduit', $produit->nomproduit) }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('nomproduit') border-red-500 @else border-gray-300 @enderror">
                            @error('nomproduit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie</label>
                                <select name="idsouscategorieproduit" class="w-full px-4 py-2 border rounded-lg bg-white focus:ring-2 focus:ring-indigo-500">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->idsouscategorieproduit }}" {{ old('idsouscategorieproduit', $produit->idsouscategorieproduit) == $cat->idsouscategorieproduit ? 'selected' : '' }}>
                                            {{ $cat->libellesouscategorie }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Référence / N° Série</label>
                                <input type="text" name="numserie" value="{{ old('numserie', $produit->numserie) }}" class="w-full px-4 py-2 border rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Stock disponible</label>
                            <div class="relative">
                                <input type="number" name="stock" value="{{ old('stock', $produit->stock) }}" min="0" class="w-full pl-4 pr-12 py-2 border rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500 font-bold text-gray-700">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-sm">unités</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-indigo-50 rounded-xl shadow-md border border-indigo-100 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-indigo-900 mb-4">Données Financières</h3>
                    
                    <div class="space-y-5">
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Prix Achat HT</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="prixachat" value="{{ old('prixachat', $produit->prixachat) }}" class="block w-full border border-gray-300 rounded-lg p-2 pl-3">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-500">€</div>
                            </div>
                        </div>

                        <hr class="border-indigo-200">

                        <div>
                            <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">Prix Vente HT</label>
                            <div class="relative">
                                <input type="number" step="0.01" name="prixht" id="prix_ht" value="{{ old('prixht', $produit->prixht) }}" required class="block w-full border rounded-lg p-2 text-xl font-bold text-indigo-700 @error('prixht') border-red-500 @else border-indigo-300 @enderror">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-indigo-400 font-bold">€</div>
                            </div>
                            @error('prixht') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-indigo-800 uppercase mb-1">TVA (%)</label>
                            <input type="number" step="0.1" name="taxeapplicable" id="taxe" value="{{ old('taxeapplicable', $produit->taxeapplicable ?? 20) }}" required class="block w-full border border-indigo-300 rounded-md p-2">
                        </div>

                        <div class="bg-white p-3 rounded border border-indigo-100">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Prix Vente TTC (Indicatif)</label>
                            <div id="prix_ttc_display" class="text-lg font-mono text-gray-800 font-bold">0.00 €</div>
                        </div>

                    </div>

                    <div class="mt-8 pt-4 border-t border-indigo-200">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105">
                            Mettre à jour
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    
    const imageInput = document.querySelector('#image');
    const preview = document.querySelector('#preview');
    const previewWrapper = document.querySelector('#previewWrapper');
    const dropZoneContent = document.querySelector('#dropZoneContent');

    imageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            previewWrapper.classList.remove('hidden');
            dropZoneContent.classList.add('hidden');
        }
    });

    const inputHT = document.getElementById('prix_ht');
    const inputTaxe = document.getElementById('taxe');
    const displayTTC = document.getElementById('prix_ttc_display');

    function calcTTC() {
        const ht = parseFloat(inputHT.value) || 0;
        const taxe = parseFloat(inputTaxe.value) || 0;
        
        const ttc = ht * (1 + (taxe / 100));
        
        displayTTC.textContent = ttc.toFixed(2) + ' €';
    }

    inputHT.addEventListener('input', calcTTC);
    inputTaxe.addEventListener('input', calcTTC);
    
    calcTTC();
});
</script>
@endsection