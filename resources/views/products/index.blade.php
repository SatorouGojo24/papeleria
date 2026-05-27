@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg">
                <div class="p-6 bg-gray-800 border-b border-gray-700">
                    <h2 class="text-3xl font-extrabold text-white mb-6">Gestión de Productos</h2>

                    <a href="{{ route('products.create') }}" class="inline-block px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 font-bold mb-4">
                        Añadir Producto
                    </a>

                    @if (session('success'))
                        <div class="mb-6 p-4 text-green-300 bg-green-900 rounded-lg shadow-inner">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto bg-gray-700 rounded-lg shadow-lg">
                        <table class="min-w-full divide-y divide-gray-600">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Nombre</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-600 transition duration-300 ease-in-out">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $product->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $product->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('products.edit', $product) }}" class="inline-block px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors font-bold">
                                                Editar
                                            </a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-block px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors font-bold ml-2">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection