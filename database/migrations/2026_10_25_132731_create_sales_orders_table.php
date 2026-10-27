<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id('sales_id');
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('user_id')->constrained('users', 'user_id'); // Kasir yang bertransaksi
            $table->string('customer_name', 100)->default('Umum');
            $table->decimal('total_amount', 14, 2);
            $table->enum('payment_method', ['Cash', 'QRIS', 'Transfer', 'EDC']);
            $table->dateTime('sales_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
