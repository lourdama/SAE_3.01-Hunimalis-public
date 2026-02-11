<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Hunimalis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <header class="bg-red-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <i class="fas fa-user-shield text-2xl"></i>
                <span class="font-bold text-xl tracking-wide">HUNIMALIS ADMIN</span>
            </div>
            <div>
                <a href="{{ url('/') }}" class="text-red-200 hover:text-white text-sm font-medium transition">
                    <i class="fas fa-sign-out-alt mr-1"></i> Quitter
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if(session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-6 text-gray-500 text-sm">
        &copy; {{ date('Y') }} Hunimalis Administration - Accès Restreint
    </footer>

</body>
</html>