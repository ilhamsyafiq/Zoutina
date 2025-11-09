<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            
            // Relationships
            $table->unsignedBigInteger('user_id'); // Agent who made the order
            $table->unsignedBigInteger('customer_id')->nullable(); // Customer for the order
            
            $table->string('customer_name'); // optional - can still keep this if you want
            $table->enum('status', ['pending', 'in_process', 'completed'])->default('pending');
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->timestamps();

            // Foreign key references
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
