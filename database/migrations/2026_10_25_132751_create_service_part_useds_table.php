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
        Schema::create('service_parts_used', function (Blueprint $table) {
            $table->id('part_usage_id');
            $table->foreignId('service_id')->constrained('service_orders', 'service_id')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products', 'product_id');
            $table->foreignId('serial_id')->nullable()->constrained('product_serials', 'serial_id');
            $table->integer('qty');
            $table->decimal('price', 14, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_part_useds');
    }
};
