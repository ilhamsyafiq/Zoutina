<?php

namespace App\Models;

use App\Models\User;
use App\Models\Customer;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
    use HasFactory;

    protected $table = 'stock_orders';

   protected $fillable = [
    'user_id',
    'name',
    'mobile_number',
    'address',
    'email',
    'product_type',
    'status',
    'order_number',
    'quantity',
    'total'
    ];
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
// Controller method
public function showPendingOrders()
{
    $pendingOrders = Order::where('status', 'pending')->get();
    return view('admin.pending_orders', compact('pendingOrders'));
}




}
