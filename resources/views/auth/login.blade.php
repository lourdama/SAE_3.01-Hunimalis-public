@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gray-50">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            @if(isset($type) && $type === 'client')
                <i class="fas fa-paw text-green-500 mr-2"></i>Espace Propriétaire
            @else
                <i class="fas fa-user-tie text-indigo-600 mr-2"></i>Espace Professionnel
            @endif
        </h2>
        
        @if(!isset($type) || $type !== 'client')
        <p class="mt-2 text-center text-sm text-gray-600">
            Ou
            <a href="{{ route('professionnel.create') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                créer un nouvel établissement
            </a>
        </p>
        @else
        <p class="mt-2 text-center text-sm text-gray-600">
            Bienvenue dans votre espace de suivi animalier.
        </p>
        @endif
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border-t-4 @if(isset($type) && $type === 'client') border-green-500 @else border-indigo-600 @endif">
            
            <form class="space-y-6" action="{{ (isset($type) && $type === 'client') ? route('client.login.submit') : route('login.submit') }}" method="POST">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Adresse Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" 
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                @if(!isset($type) || $type !== 'client') 
                <div class="flex items-center justify-end">
                    <div class="text-sm">
                        <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                            Mot de passe oublié ?
                        </a>
                    </div>
                </div>
                @endif
                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white @if(isset($type) && $type === 'client') bg-green-600 hover:bg-green-700 focus:ring-green-500 @else bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500 @endif focus:outline-none focus:ring-2 focus:ring-offset-2">
                        Se connecter
                    </button>
                </div>
            </form>

            
            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Ou continuer avec</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-3">
                    <a href="{{ (isset($type) && $type === 'client') ? route('auth.google.client') : route('auth.google.pro') }}" 
                       class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition duration-150">
                        <img class="h-5 w-5 mr-2" src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Logo">
                        Se connecter avec Google
                    </a>
                </div>
            </div>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">
                            Ou
                        </span>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ url('/') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Retour à l'accueil
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection