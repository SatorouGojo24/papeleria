@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg">
                <div class="p-6 bg-gray-800 border-b border-gray-700">
                    <h2 class="text-3xl font-extrabold text-white mb-6">Configuración del Perfil</h2>

                    @if (session('success'))
                        <div class="mb-6 p-4 text-green-300 bg-green-900 rounded-lg shadow-inner">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-gray-700 rounded-lg shadow-lg">
                                <h3 class="text-xl font-bold text-white mb-4">Información del Perfil</h3>
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-400">Nombre</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required
                                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                    @error('name')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="email" class="block text-sm font-medium text-gray-400">Correo Electrónico</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                    @error('email')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="p-6 bg-gray-700 rounded-lg shadow-lg">
                                <h3 class="text-xl font-bold text-white mb-4">Cambiar Contraseña</h3>
                                <div class="mb-4">
                                    <label for="current_password" class="block text-sm font-medium text-gray-400">Contraseña Actual</label>
                                    <input type="password" name="current_password" id="current_password" required
                                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                    @error('current_password')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="block text-sm font-medium text-gray-400">Nueva Contraseña</label>
                                    <input type="password" name="password" id="password"
                                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                    @error('password')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-400">Confirmar Nueva Contraseña</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-900 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-start mt-6 space-x-4">
                            <button type="submit" class="px-8 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-bold shadow-lg transition duration-300 transform hover:scale-105">
                                Guardar Cambios
                            </button>
                            <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold shadow-lg transition duration-300 transform hover:scale-105">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection