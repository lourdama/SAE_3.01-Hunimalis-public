@extends('layouts.app') 

@section('content')
<div class="container mx-auto mt-20 max-w-md">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Réinitialisation du mot de passe</h2>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label for="emailpro" class="block text-gray-700">Adresse Email Pro</label>
                <input id="emailpro" type="email" name="emailpro" class="w-full border p-2 rounded @error('emailpro') border-red-500 @enderror" value="{{ old('emailpro') }}" required autofocus>
                @error('emailpro')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700">
                Envoyer le lien de réinitialisation
            </button>
        </form>
    </div>
</div>
@endsection