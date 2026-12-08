<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->foreignId('customer_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('customers', 'customer_id')
                  ->nullOnDelete();
        });

        Schema::table('service_orders', function (Blueprint $table) {
            $table->foreignId('customer_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('customers', 'customer_id')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
};