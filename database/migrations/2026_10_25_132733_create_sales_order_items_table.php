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
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id('sales_item_id');
            $table->foreignId('sales_id')->constrained('sales_orders', 'sales_id')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products', 'product_id');
            $table->foreignId('serial_id')->nullable()->constrained('product_serials', 'serial_id');
            $table->integer('qty');
            $table->decimal('sell_price', 14, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_items');
    }
};
