<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderPdfController extends Controller
{
    public function download(Order $order)
    {
        $order->load('user', 'items.product');

        $pdf = Pdf::loadView('pdf.order-details', compact('order'));
        return $pdf->download('pedido-' . $order->id . '.pdf');
    }
}