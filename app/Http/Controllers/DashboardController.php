<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $unreadNotifications = $user->unreadNotifications;

        if ($user->is_admin) {
            $totalPendingOrders = Order::where('status', 'pending')->count();
            $lowStockProducts = Product::where('stock', '<', 10)->get();
            $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();
            
            return view('dashboard', compact('totalPendingOrders', 'lowStockProducts', 'recentOrders', 'unreadNotifications'));
        }
        
        $lastOrder = $user->orders()->latest()->first();

        return view('dashboard', compact('lastOrder', 'unreadNotifications'));
    }
}