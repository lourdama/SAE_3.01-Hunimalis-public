@extends('layouts.app')

@section('content')
<div class="flex-1 p-8">
    <div class="max-w-md mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-2">Vérification SMS</h1>
        <p class="text-sm text-gray-600 mb-4">Entrez le code reçu par SMS.</p>

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('mfa.verify') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Code (6 chiffres)</label>
                <input name="code" inputmode="numeric" autocomplete="one-time-code" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"/>
            </div>

            <button type="submit" class="w-full px-4 py-2 rounded bg-indigo-600 text-white">
                Vérifier
            </button>
        </form>

        <form method="POST" action="{{ route('mfa.resend') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                Renvoyer un code
            </button>
        </form>
    </div>
</div>
@endsection
