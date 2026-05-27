@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-xl font-semibold mb-4">{{ $product->name }}</h2>
                    <p><strong>Descripción:</strong> {{ $product->description }}</p>
                    <p><strong>Stock:</strong> {{ $product->stock }}</p>

                    <a href="{{ route('products.index') }}" class="mt-4 inline-block px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Volver</a>
                </div>
            </div>
        </div>
    </div>
@endsection