<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('orders.index', compact('products'));
    }

    public function store(Request $request)
    {
        $requestedProducts = collect($request->input('products'));

        $itemsToOrder = $requestedProducts->filter(function ($item) {
            return isset($item['quantity']) && $item['quantity'] > 0;
        });

        if ($itemsToOrder->isEmpty()) {
            return back()->with('error', 'Debes seleccionar al menos un producto para realizar el pedido.');
        }

        $order = new Order();
        $order->user_id = Auth::id();
        $order->save();

        foreach ($itemsToOrder as $item) {
            $product = Product::find($item['id']);
            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
            ]);
        }
        
        return redirect()->route('dashboard')->with('success', 'Pedido enviado exitosamente al administrador.');
    }

    public function history()
    {
        $orders = Auth::user()->orders()->with('items.product')->get();
        return view('orders.history', compact('orders'));
    }
}