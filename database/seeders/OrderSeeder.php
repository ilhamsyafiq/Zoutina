<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        Order::create(['order_number' => 'ORD001', 'customer_name' => 'John Doe', 'status' => 'in_process', 'total_amount' => 150]);
        Order::create(['order_number' => 'ORD002', 'customer_name' => 'Jane Smith', 'status' => 'completed', 'total_amount' => 300]);
        Order::create(['order_number' => 'ORD003', 'customer_name' => 'Ali Hassan', 'status' => 'pending', 'total_amount' => 100]);
    }
}
