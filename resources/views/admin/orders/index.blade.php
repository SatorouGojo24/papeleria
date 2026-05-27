@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg">
                <div class="p-6 bg-gray-800 border-b border-gray-700">
                    <h2 class="text-3xl font-extrabold text-white mb-6">Gestión de Pedidos</h2>

                    @if (session('success'))
                        <div class="mb-6 p-4 text-green-300 bg-green-900 rounded-lg shadow-inner">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto bg-gray-700 rounded-lg shadow-lg">
                        <table class="min-w-full divide-y divide-gray-600">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID de Pedido</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Usuario</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                @foreach ($orders as $order)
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('admin.pedidos.show', $order) }}" class="inline-block px-3 py-1 bg-pink-600 text-white rounded-md hover:bg-pink-700 transition-colors font-bold">
                                                Ver Detalles
                                            </a>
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