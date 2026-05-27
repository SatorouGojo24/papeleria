@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg">
                <div class="p-6 bg-gray-800 border-b border-gray-700">
                    <h2 class="text-3xl font-extrabold text-white mb-6">Configuración del Sistema</h2>

                    @if (session('success'))
                        <div class="mb-6 p-4 text-green-300 bg-green-900 rounded-lg shadow-inner">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-gray-700 p-6 rounded-lg shadow-lg">
                        @csrf
                        <h3 class="text-xl font-bold text-gray-200 mb-4">Control de Solicitudes</h3>
                        <div class="flex items-center space-x-4">
                            <label for="emergency_open" class="text-gray-400">Permitir solicitudes en cualquier día:</label>
                            <input type="checkbox" id="emergency_open" name="emergency_open" value="1" {{ $emergencyOpen && $emergencyOpen->value === '1' ? 'checked' : '' }} class="rounded text-purple-600 focus:ring-purple-600">
                            <span class="text-gray-400">{{ $emergencyOpen && $emergencyOpen->value === '1' ? 'Activado' : 'Desactivado' }}</span>
                        </div>
                        <button type="submit" class="mt-6 px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 font-bold">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection