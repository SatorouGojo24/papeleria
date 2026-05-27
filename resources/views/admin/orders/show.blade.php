@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-xl font-semibold mb-4">Detalles del Pedido #{{ $order->id }}</h2>
                    <div class="mb-4">
                        <p><strong>Usuario:</strong> {{ $order->user->name }}</p>
                        <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Estado:</strong> {{ $order->status }}</p>
                    </div>

                    <h3 class="text-lg font-medium mt-6 mb-2">Productos del Pedido</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio Unitario</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $item->product->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($item->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <h3 class="text-lg font-medium mt-6 mb-2">Actualizar Estado del Pedido</h3>
                    
                    <form action="{{ route('admin.pedidos.update_status', $order) }}" method="POST">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <button type="submit" name="status" value="pending" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                                Pendiente
                            </button>
                            <button type="submit" name="status" value="completed" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                Aceptado
                            </button>
                            <button type="submit" name="status" value="cancelled" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                                Negado
                            </button>
                        </div>
                    </form>

                    <div class="mt-6">
                        <a href="{{ route('admin.pedidos.download-pdf', $order) }}" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Descargar PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection