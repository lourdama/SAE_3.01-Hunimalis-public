@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-20 max-w-md">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Nouveau mot de passe</h2>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label for="emailpro" class="block text-gray-700">Adresse Email</label>
                <input id="emailpro" type="email" name="emailpro" class="w-full border p-2 rounded" value="{{ $emailpro ?? old('emailpro') }}" required autofocus>
                @error('emailpro') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700">Nouveau mot de passe</label>
                <input id="password" type="password" name="password" class="w-full border p-2 rounded" required>
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="block text-gray-700">Confirmer le mot de passe</label>
                <input id="password-confirm" type="password" name="password_confirmation" class="w-full border p-2 rounded" required>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700">
                Réinitialiser le mot de passe
            </button>
        </form>
    </div>
</div>
@endsection