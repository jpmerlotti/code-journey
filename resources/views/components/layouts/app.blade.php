<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'CodeJourney') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-600">

    @if (session('success'))
        <div class="fixed top-4 right-4 z-50 px-4 py-3 rounded shadow-lg bg-green-500 text-white animate-bounce-in">
            {{ session('success') }}
        </div>
    @endif

    <div class="min-h-screen flex flex-col">
        <nav class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center font-bold text-xl text-indigo-600">
                            CodeJourney
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        @auth
                            <span class="text-sm">Olá, {{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800">Sair</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-slate-600 hover:text-indigo-600">Login</a>
                            <a href="{{ route('register') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Registrar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-white border-t border-slate-200 py-6">
            <div class="text-center text-sm text-slate-400">
                &copy; {{ date('Y') }} CodeJourney. Construído para ensinar.
            </div>
        </footer>
    </div>
</body>
</html>
