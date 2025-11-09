<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderApprovedController extends Controller
{
    public function showOrder()
    {
        // Get one order (example: latest order)
        $order = Order::latest()->first();

        // If no order found, handle it safely
        if (!$order) {
            return view('showorder')->with('message', 'No orders found.');
        }

        // Pass data to Blade view
        return view('showorder', compact('order'));
    }
}
