@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg">
                <div class="p-6 bg-gray-800 border-b border-gray-700">
                    <h2 class="text-3xl font-extrabold text-white mb-6">Realizar un Pedido</h2>
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        @if (session('error'))
                            <div class="mb-6 p-4 text-red-300 bg-red-900 rounded-lg shadow-inner">
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="mt-4">
                            <h3 class="text-xl font-bold text-gray-200 mb-4">Productos disponibles</h3>
                            @foreach ($products as $product)
                                <div class="flex items-center space-x-4 mb-4 p-6 bg-gray-700 rounded-lg shadow-lg hover:bg-gray-600 transition duration-300">
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-100">{{ $product->name }}</p>
                                        <p class="text-sm text-gray-400">En stock: {{ $product->stock }}</p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <label for="quantity-{{ $product->id }}" class="text-sm font-medium text-gray-300">Cantidad:</label>
                                        <input type="number"
                                               name="products[{{ $product->id }}][quantity]"
                                               id="quantity-{{ $product->id }}"
                                               value="0"
                                               min="0"
                                               max="{{ $product->stock }}"
                                               class="w-20 rounded-md border border-gray-600 bg-gray-800 text-white shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                        <input type="hidden" name="products[{{ $product->id }}][id]" value="{{ $product->id }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="mt-6 px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg transition duration-300 transform hover:scale-105">
                            Enviar Pedido
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection