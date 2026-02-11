@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Sécurité</h1>

        

        

        <div class="mb-6">
            <p class="text-sm text-gray-600">
                Authentification multifacteur (SMS) :
                @if($pro->mfa_enabled)
                    <span class="font-semibold text-green-700">Activée</span>
                @else
                    <span class="font-semibold text-red-700">Désactivée</span>
                @endif
                (active par défaut)
            </p>

            <p class="text-sm text-gray-600 mt-1">
                Téléphone :
                <span class="font-semibold">{{ $pro->telpro ?? 'Non renseigné' }}</span>
                @if($pro->telpro_verified_at)
                    <span class="ml-2 text-green-700 font-semibold">Vérifié ✅</span>
                @else
                    <span class="ml-2 text-yellow-700 font-semibold">Non vérifié</span>
                @endif
            </p>
        </div>

        
        <form method="POST" action="{{ route('pro.security.update') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Numéro de téléphone (format +33...)</label>
                <input name="telpro" value="{{ old('telpro', $pro->telpro) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            </div>

            <div class="flex items-start gap-3">
                <input type="checkbox" name="mfa_enabled" id="mfa_enabled" value="1"
                    {{ $pro->mfa_enabled ? 'checked' : '' }}>

                <div>
                    <label for="mfa_enabled" class="font-medium text-gray-800">
                        Authentification à double facteur (SMS)
                    </label>
                    <p class="text-sm text-gray-500">
                        Recommandé. Un code SMS vous sera demandé à chaque connexion.
                    </p>
                </div>
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">
                Enregistrer
            </button>
        </form>

        <hr class="my-6">

        
        <form method="POST" action="{{ route('pro.security.phone.send') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded bg-gray-900 text-white">
                Envoyer un code de vérification SMS
            </button>
        </form>

        
        <form method="POST" action="{{ route('pro.security.phone.verify') }}" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Code reçu (6 chiffres)</label>
                <input name="code" inputmode="numeric" autocomplete="one-time-code"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-green-600 text-white">
                Vérifier le code
            </button>
        </form>
    </div>
</div>
@endsection
