@extends('layouts.app')

@section('content')
    <div class="bg-gray-900 min-h-screen p-6">
        <h2 class="text-3xl font-extrabold text-white mb-6">Bienvenido, {{ Auth::user()->name }}</h2>
        
        @if (Auth::user()->is_admin)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-blue-600 p-6 rounded-lg shadow-lg">
                    <h3 class="font-bold text-lg text-white">Pedidos Pendientes</h3>
                    <p class="text-4xl font-extrabold mt-2 text-blue-100">{{ $totalPendingOrders }}</p>
                </div>

                <div class="bg-yellow-600 p-6 rounded-lg shadow-lg">
                    <h3 class="font-bold text-lg text-yellow-100">Productos con Poco Stock</h3>
                    <div class="mt-2 space-y-2">
                        @forelse ($lowStockProducts as $product)
                            <div>
                                <p class="text-sm text-yellow-100">{{ $product->name }} ({{ $product->stock }} en stock)</p>
                                <div class="w-full bg-yellow-400 rounded-full h-2.5">
                                    <div class="bg-yellow-100 h-2.5 rounded-full" style="width: {{ ($product->stock / 10) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-yellow-100">No hay productos con stock bajo. ¡Todo bien! ✅</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-gray-800 p-6 rounded-lg shadow-2xl">
                <h3 class="font-bold text-xl mb-4 text-white">Pedidos Recientes</h3>
                <div class="overflow-x-auto bg-gray-700 rounded-lg shadow-lg">
                    <table class="min-w-full divide-y divide-gray-600">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Usuario</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            @forelse ($recentOrders as $order)
                                <tr class="hover:bg-gray-600 transition duration-300 ease-in-out">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $order->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $order->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClass = '';
                                            switch ($order->status) {
                                                case 'pending':
                                                    $statusClass = 'bg-yellow-600 text-yellow-100';
                                                    break;
                                                case 'completed':
                                                    $statusClass = 'bg-green-600 text-green-100';
                                                    break;
                                                case 'cancelled':
                                                    $statusClass = 'bg-red-600 text-red-100';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-gray-600 text-gray-100';
                                                    break;
                                            }
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }} shadow-md">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $order->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No hay pedidos recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="p-6 bg-gray-800 rounded-lg shadow-md border border-gray-700"> 
                <h3 class="font-bold text-lg mb-2 text-white">Resumen de tu Último Pedido</h3>
                @if ($lastOrder)
                    <p class="text-sm text-gray-300"><strong>Pedido #{{ $lastOrder->id }}</strong></p>
                    <p class="text-sm text-gray-300"><strong>Estado:</strong> {{ $lastOrder->status }}</p>
                    <p class="text-sm text-gray-300"><strong>Fecha:</strong> {{ $lastOrder->created_at->format('d/m/Y H:i') }}</p>
                    <a href="{{ route('orders.history') }}" class="mt-4 inline-block text-purple-400 hover:underline font-semibold">Ver Historial Completo</a>
                @else
                    <p class="text-gray-400">Aún no has realizado ningún pedido.</p>
                    <a href="{{ route('orders.index') }}" class="mt-4 inline-block px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">Realizar mi primer pedido</a>
                @endif
            </div>
        @endif
    </div>

    <div class="mt-6 bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-white">
            <h2 class="text-xl font-semibold mb-4">Notificaciones</h2>
            @forelse ($unreadNotifications as $notification)
                <div class="mb-4 p-4 text-sm text-gray-100 bg-gray-700 rounded-lg">
                    <p>{{ $notification->data['message'] }}</p>
                </div>
            @empty
                <p class="text-gray-400">No tienes notificaciones nuevas.</p>
            @endforelse
            {{ Auth::user()->unreadNotifications->markAsRead() }}
        </div>
    </div>
@endsection