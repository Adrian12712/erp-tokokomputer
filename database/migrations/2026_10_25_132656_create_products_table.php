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
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');
            $table->foreignId('category_id')->constrained('categories', 'category_id')->onDelete('cascade');
            $table->string('product_code', 50)->unique();
            $table->string('product_name', 150);
            $table->decimal('buy_price', 14, 2);
            $table->decimal('sell_price', 14, 2);
            $table->integer('min_stock')->default(0);
            $table->boolean('has_sn')->default(false); // true untuk laptop/VGA/mobo yang punya Serial Number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
