<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
<div class="min-h-screen bg-gray-100 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg h-screen flex flex-col">
        <div class="p-6 text-xl font-bold border-b">
            {{ config('app.name', 'Dashboard') }}
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-gray-200 font-semibold' : 'hover:bg-gray-200' }}">Dashboard</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Usuarios</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Proyectos</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-gray-200">Configuración</a>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <div class="flex-1 flex flex-col">
        <livewire:layout.navigation />

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>

@stack('scripts')
@livewireScripts
</body>
</html>
