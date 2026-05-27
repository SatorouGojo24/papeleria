<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Notifications\OrderStatusUpdated; // Importa la clase de notificación

class AdminController extends Controller
{
    public function index()
    {
        // Obtiene todos los pedidos con sus productos y el usuario
        $orders = Order::with('user', 'items.product')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Muestra los detalles de un pedido específico
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        // Envía la notificación al usuario
        $order->user->notify(new OrderStatusUpdated($order));

        return redirect()->route('admin.pedidos.index')->with('success', 'El estado del pedido ha sido actualizado y el usuario ha sido notificado.');
    }
}