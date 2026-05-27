<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PAPELERÍA IH MÉXICO') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900">
    <div class="min-h-screen flex">
        {{-- Barra lateral --}}
        <aside class="w-64 bg-purple-700 text-white flex-shrink-0 shadow-lg">
            <div class="p-4 text-center text-xl font-bold border-b border-purple-600">
                {{ config('app.name', 'PAPELERÍA IH MÉXICO') }}
            </div>
            <nav class="mt-4">
                <a href="{{ route('dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Dashboard
                </a>
                
                {{-- Módulos para administradores --}}
                @if (Auth::user()->is_admin)
                <a href="{{ route('products.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Productos
                </a>
                <a href="{{ route('admin.pedidos.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Pedidos (Admin)
                </a>
                <a href="{{ route('admin.settings.show') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Configuración (Admin)
                </a>
                @endif
                
                {{-- Módulos para todos los usuarios --}}
                <a href="{{ route('orders.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Pedidos
                </a>
                <a href="{{ route('orders.history') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Historial de Pedidos
                </a>
                <a href="{{ route('profile.edit') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-purple-600 hover:text-white">
                    Configuración
                </a>
            </nav>
        </aside>

        {{-- Contenido principal --}}
        <div class="flex-1 flex flex-col">
            {{-- Barra superior --}}
            <header class="bg-gray-800 shadow-md p-4 flex justify-between items-center">
                <div class="flex-grow"></div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300 text-lg font-medium">Hola, <span class="text-purple-400 font-bold">{{ Auth::user()->name }}</span></span>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-700 text-white font-semibold rounded-md hover:bg-red-800 transition duration-300 ease-in-out shadow-lg">
                            Salir
                        </button>
                    </form>
                </div>
            </header>

            {{-- Contenido de la página --}}
            <main class="flex-1 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>