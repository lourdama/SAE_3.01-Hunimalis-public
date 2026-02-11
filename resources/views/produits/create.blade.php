@extends('layouts.app')

@section('header', 'Nouveau Produit')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data"> 
        @csrf

        <div class="relative">
            <label for="image"
                id="dropZone"
                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                <div id="dropZoneContent" class="flex flex-col items-center justify-center pt-5 pb-6 text-gray-500">
                    <p class="mt-2 text-sm">Cliquez ou déposez une image ici</p>
                </div>
                <input id="image" name="imagepath" type="file" accept="image/*" class="hidden"/>
            </label>

            <div id="previewWrapper"
                class="absolute inset-0 hidden items-center justify-center bg-white bg-opacity-40 rounded-lg">
                <img id="preview" class="max-h-36 w-full cursor-pointer object-contain rounded-lg">
            </div>
        </div>



        <div class="mb-4">
            <label class="block mb-2 text-sm font-bold text-gray-700">Nom du produit</label>
            <input type="text" name="nomproduit" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Catégorie</label>
                <select name="idsouscategorieproduit" class="w-full px-3 py-2 border rounded bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->idsouscategorieproduit }}">{{ $cat->libellesouscategorie }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Numéro de Série/Réf</label>
                <input type="text" name="numserie" class="w-full px-3 py-2 border rounded">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Prix Achat HT</label>
                <input type="number" step="0.01" name="prixachat" class="w-full px-3 py-2 border rounded">
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Prix Vente HT</label>
                <input type="number" step="0.01" name="prixht" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">TVA (%)</label>
                <input type="number" step="0.01" name="taxeapplicable" value="20.00" min="0" max="100" class="w-full px-3 py-2 border rounded">
            </div>
            <div >
                <label class="block mb-2 text-sm font-bold text-gray-700">Quantitee</label>
                <input type="number" name="stock" min="0" max="100" class="w-full px-3 py-2 border rounded">
            </div>
        </div>

        

        <div class="flex justify-end">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow">Créer Produit</button>
        </div>

    </form>
    <div class="flex justify-start -mt-10">
        <a href="{{ route('produits.index') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded shadow">Annuler</a>
    </div>
    
</div>
<script nonce="{{ $cspNonce }}">
    document.querySelector('#image').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.querySelector('#preview');
        const previewWrapper = document.querySelector('#previewWrapper');
        const dropZoneContent = document.querySelector('#dropZoneContent');

        if (file) {
            preview.src = URL.createObjectURL(file);
            previewWrapper.classList.remove('hidden');
            dropZoneContent.classList.add('hidden');
        }
    });

    document.querySelector('#previewWrapper').addEventListener('click', function() {
    document.querySelector('#image').click();
    });

</script>

@endsection