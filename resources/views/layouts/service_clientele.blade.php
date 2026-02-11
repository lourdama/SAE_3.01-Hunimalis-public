<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Hunimalis – Espace Service Clientèle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
<div class="min-h-screen flex flex-col">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-indigo-700">
                    Espace Service Clientèle
                </h1>
                <p class="text-xs text-gray-500">
                    Suivi des demandes de création de compte professionnels
                </p>
            </div>

            <nav class="flex items-center space-x-3 text-sm">
                <a href="{{ route('welcome') }}" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-home mr-1"></i> Accueil site
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('admin.validation.index') }}" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-tools mr-1"></i> Espace logistique / Admin
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="border-t bg-white">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-xs text-gray-400 flex justify-between">
            <span>Hunimalis – Espace Service Clientèle</span>
            <span>SAE 3.01 – BUT Informatique</span>
        </div>
    </footer>
</div>
</body>
</html>
