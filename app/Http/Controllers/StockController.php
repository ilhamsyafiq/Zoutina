<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    // Display the stock/order page
    public function index()
    {
        // Get all orders for the logged-in user
        $orders = Order::where('user_id', Auth::id())->orderByDesc('created_at')->get();

        return view('stock', compact('orders'));
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:100',
            'mobile_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'email' => 'required|email|max:100',
            'product_type' => 'required|string',
            'quantity' => 'nullable|integer|min:1', // optional, default 1
        ]);

        // Define product prices
        $prices = [
            '1_bottle' => 150,
            '2_bottles' => 280,
            '3_bottles' => 400,
            '5_bottles' => 750,
        ];

        $quantity = $request->quantity ?? 1;
        $product_type = $request->product_type;

        $unitPrice = $prices[$product_type] ?? 0;
        $total = $unitPrice * $quantity;

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'address' => $request->address,
            'email' => $request->email,
            'product_type' => $product_type,
            'quantity' => $quantity,
            'total' => $total,
            'status' => 'pending',
        ]);

        // Generate human-readable order number
        $order->order_number = 'ORD-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);
        $order->save();

        return redirect()->back()->with('success', 'Order placed successfully!');
    }
}
