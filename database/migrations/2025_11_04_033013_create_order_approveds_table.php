<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('customer_name');
        $table->string('phone');
        $table->string('email');
        $table->string('address');
        $table->decimal('total', 10, 2);
        $table->enum('pay_status', ['paid', 'unpaid'])->default('unpaid');
        $table->enum('order_processed', ['pending', 'processed'])->default('pending');
        $table->timestamp('paid_on')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_approveds');
    }
};
