@extends('layouts.app')
@section('header', 'Mon profil')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    
    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <div class="font-semibold mb-1">Erreur(s) :</div>
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <div class="text-lg font-semibold">
                {{ $client->personne->prenompersonne }} {{ $client->personne->nompersonne }}
            </div>

            <div class="text-sm text-gray-600 mt-1">
                {{ $client->email ?? '—' }}
            </div>
        </div>

        
        <div class="lg:col-span-1">
            <form method="POST" action="{{ route('client.profil.photo.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="sticky top-6">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-sm font-medium text-gray-700">Photo de profil</div>

                        <label class="text-indigo-600 hover:text-indigo-800 cursor-pointer text-sm">
                            Modifier
                            <input id="photoInput" type="file" accept="image/*" class="hidden">
                        </label>
                    </div>

                    <div class="w-full aspect-square rounded-full overflow-hidden bg-gray-100 flex items-center justify-center border">
                        @if($client->photoprofil)
                            <img
                                id="photoPreview"
                                class="w-full h-full object-cover"
                                src="{{ asset('storage/'.$client->photoprofil) }}"
                                alt="Photo profil"
                            >
                            <div id="photoPlaceholder" class="hidden"></div>
                        @else
                            <img id="photoPreview" class="w-full h-full object-cover hidden" alt="Photo profil">
                            <div id="photoPlaceholder" class="text-gray-500 text-sm flex flex-col items-center">
                                <i class="fas fa-user text-2xl mb-2"></i>
                                Aucune photo
                            </div>
                        @endif
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Recadrage carré (1:1) avant l’envoi.
                    </p>

                    
                    <input type="hidden" name="photo_cropped" id="photoCropped">

                    <button type="submit" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="cropModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg shadow max-w-3xl w-full p-4">
        <div class="flex items-center justify-between mb-3">
            <div class="font-semibold">Recadrer la photo (carré)</div>
            <button id="cropCancel" type="button" class="text-gray-600 hover:text-gray-900">✕</button>
        </div>

        <div class="w-full h-[65vh] bg-gray-50 rounded border overflow-hidden flex items-center justify-center">
            <img id="cropImage" alt="Image originale" style="display:block; max-width:100%; width:100%;">
        </div>

        <div class="flex items-center justify-between gap-3 mt-4">
            <div class="text-xs text-gray-500">
                Astuces : molette = zoom • glisser = déplacer • coins = ajuster
            </div>
            <div class="flex gap-2">
                <button id="cropZoomOut" type="button" class="px-3 py-2 rounded border hover:bg-gray-50">-</button>
                <button id="cropZoomIn" type="button" class="px-3 py-2 rounded border hover:bg-gray-50">+</button>
                <button id="cropReset" type="button" class="px-4 py-2 rounded border hover:bg-gray-50">Réinitialiser</button>
                <button id="cropApply" type="button" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                    Appliquer
                </button>
            </div>
        </div>
    </div>
</div>


<link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css">
<script nonce="{{ $cspNonce }}" src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>

<script nonce="{{ $cspNonce }}">
(function () {
    const input = document.getElementById('photoInput');

    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');
    const croppedField = document.getElementById('photoCropped');

    const modal = document.getElementById('cropModal');
    const cropImg = document.getElementById('cropImage');

    const btnApply = document.getElementById('cropApply');
    const btnCancel = document.getElementById('cropCancel');
    const btnReset = document.getElementById('cropReset');
    const btnZoomIn = document.getElementById('cropZoomIn');
    const btnZoomOut = document.getElementById('cropZoomOut');

    let cropper = null;

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        cropImg.removeAttribute('src');
        input.value = '';
    }

    function initCropper(dataUrl) {
        if (typeof Cropper === 'undefined') {
            alert("CropperJS n'est pas chargé.");
            return;
        }

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        openModal();

        cropImg.onload = null;
        cropImg.src = dataUrl;

        cropImg.onload = () => {
            setTimeout(() => {
                cropper = new Cropper(cropImg, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    background: false,
                    responsive: true,
                    guides: true,
                    center: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    zoomOnWheel: true,
                });
            }, 50);
        };
    }

    input.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = () => initCropper(reader.result);
        reader.readAsDataURL(file);
    });

    btnCancel.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    btnReset.addEventListener('click', () => {
        if (cropper) cropper.reset();
    });

    btnZoomIn.addEventListener('click', () => {
        if (cropper) cropper.zoom(0.1);
    });

    btnZoomOut.addEventListener('click', () => {
        if (cropper) cropper.zoom(-0.1);
    });

    btnApply.addEventListener('click', () => {
        if (!cropper) {
            alert("Recadrage non initialisé.");
            return;
        }

        const canvas = cropper.getCroppedCanvas({ width: 700, height: 700 });
        const dataUrl = canvas.toDataURL('image/jpeg', 0.9);

        preview.src = dataUrl;
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');

        croppedField.value = dataUrl;

        closeModal();
    });
})();
</script>
@endsection
