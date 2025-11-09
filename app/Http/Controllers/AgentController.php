<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\Order;
use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    // 🟢 Dashboard
  public function dashboard()
{
    // Top 5 agents by total sales
    $topAgents = Order::select('user_id', DB::raw('SUM(total) as total_sales'))
        ->with('user.agentProfile')
        ->groupBy('user_id')
        ->orderByDesc('total_sales')
        ->take(5)
        ->get();

    // Stats
   $totalOrder = Order::where('status', 'approved')->count();
    $ordersInProcess = Order::where('status', 'pending')->count();
    $agentCount = User::where('role', 'agent')->count();

    $stats = [
        'total_order' => $totalOrder,
        'orders_in_process' => $ordersInProcess,
        'agent_count' => $agentCount,
    ];

    // Fetch all orders with agent info
    $orders = Order::with(['user.agentProfile'])->get();

    // Example loop (optional, can use in Blade directly)
    foreach ($orders as $order) {
        $agentName = $order->user->name;
        $agentPhone = $order->user->agentProfile->mobile_number ?? null;
        $agentPhoto = $order->user->agentProfile->photo ?? 'default.png';
    }

    // Pass all data to the view
    return view('agent.dashboard', compact('topAgents', 'stats', 'orders'));
}


    // 🟢 Show Agent Profile
   public function profile()
{
    $user = Auth::user();

    // Use id_login to find agent row
    $agent = Agent::where('id_login', $user->id)->first();

    // Fallback: if no agent record, just use the user table
    if (!$agent) {
        $agent = $user;
    }

    return view('agent.profile', compact('agent'));
}

    // 🟢 Update Agent Profile
   public function updateProfile(Request $request)
{
    $user = Auth::user();

    // Find agent record by user id
    $agent = Agent::where('id_login', $user->id)->first();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:15',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Update user basic info
    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    if ($agent) {
        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->phone = $request->phone;

        // Handle image upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/agents'), $filename);
            $agent->photo = $filename; // Save filename in DB
        }

        $agent->save();
    }

    return redirect()->route('agent.profile')->with('success', 'Profile updated successfully!');
}

    

    // 🟢 Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have logged out successfully.');
    }
     // Show registration form
// Show registration form
public function showRegisterForm()
{
    return view('agent.register');
}

// Handle registration
public function registration(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'agent', // optional
    ]);

    // Redirect to login page with success message
    return redirect()->route('agent.login')->with('success', 'Account successfully registered! Please login.');
}
public function showLoginForm()
{
    return view('auth.login'); // Make sure this Blade exists: resources/views/agent/login.blade.php
}

// Handle agent login
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('agent.dashboard'));
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
}
}