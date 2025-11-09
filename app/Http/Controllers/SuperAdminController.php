<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        // Get top 5 agents by total sales
        $topAgents = Order::select('user_id', DB::raw('SUM(total) as total_sales'))
            ->with('user') // Eager load user info
            ->groupBy('user_id')
            ->orderByDesc('total_sales')
            ->take(5)
            ->get();

        // Stats summary
       $totalOrder = Order::where('status', 'approved')->count();
    $ordersInProcess = Order::where('status', 'pending')->count();
        $agentCount = User::where('role', 'agent')->count();

        // Combine all stats in one array
       $stats = [
    'total_order' => $totalOrder,
    'orders_in_process' => Order::where('status', 'pending')->count(), // if you want pending orders too
    'agent_count' => User::where('role', 'agent')->count(),
        ];

        // ✅ Pass both $stats and $topAgents to the view
        return view('superadmin.dashboard', compact('topAgents', 'stats'));
    }

    public function showOrder()
    {
        $pendingOrders = Order::where('status', 'pending')->get();
        return view('superadmin.showorder', compact('pendingOrders'));
    }

    public function approveOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'approved';
        $order->save();

        return redirect()->route('superadmin.showorder')->with('success', 'Order approved successfully!');
    }

    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('superadmin.showorder')->with('success', 'Order cancelled successfully!');
    }

    public function showApprovedCancelledOrders()
    {
        $orders = Order::whereIn('status', ['approved', 'cancelled'])->get();
        return view('superadmin.orderdetail', compact('orders'));
    }
    public function updateUser(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;

    // Only update password if provided
    if (!empty($request->password)) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->back()->with('success', 'User updated successfully!');
}

}
