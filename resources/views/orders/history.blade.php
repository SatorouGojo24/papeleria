@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen"> {{-- Fondo oscuro general --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg"> {{-- Contenedor principal con sombra --}}
                <div class="p-6 bg-gray-800 border-b border-gray-700"> {{-- Contenido interior --}}
                    <h2 class="text-3xl font-extrabold text-white mb-6">Historial de Mis Pedidos</h2> {{-- Título más grande y blanco --}}

                    @forelse ($orders as $order)
                        @php
                            $bgColor = '';
                            $textColor = '';
                            $borderColor = '';
                            switch ($order->status) {
                                case 'pending':
                                    $bgColor = 'bg-yellow-800';
                                    $textColor = 'text-yellow-100';
                                    $borderColor = 'border-yellow-600';
                                    break;
                                case 'completed':
                                    $bgColor = 'bg-green-800';
                                    $textColor = 'text-green-100';
                                    $borderColor = 'border-green-600';
                                    break;
                                case 'cancelled':
                                    $bgColor = 'bg-red-800';
                                    $textColor = 'text-red-100';
                                    $borderColor = 'border-red-600';
                                    break;
                                default:
                                    $bgColor = 'bg-gray-700';
                                    $textColor = 'text-gray-100';
                                    $borderColor = 'border-gray-500';
                                    break;
                            }
                        @endphp
                        <div class="mb-6 p-6 border rounded-lg shadow-lg {{ $bgColor }} {{ $textColor }} {{ $borderColor }} transition duration-300 hover:scale-100 transform hover:shadow-xl"> {{-- Card del pedido con fondo, texto, borde y efectos --}}
                            <h3 class="font-bold text-xl mb-2">Pedido #{{ $order->id }} - Estado: <span class="font-extrabold">{{ ucfirst($order->status) }}</span></h3>
                            <p class="text-sm opacity-90 mb-3">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>

                            <p class="font-medium text-lg mb-2">Productos:</p>
                            <ul class="ml-4 list-disc list-inside space-y-1">
                                @forelse ($order->items as $item)
                                    <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
                                @empty
                                    <li>Este pedido no contiene productos.</li>
                                @endforelse
                            </ul>
                        </div>
                    @empty
                        <p class="text-gray-400 text-lg">No tienes pedidos en tu historial.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection