<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->decimal('total_amount', 14, 2)->default(0)->after('po_date');
            $table->decimal('paid_amount', 14, 2)->default(0)->after('total_amount');
            $table->enum('payment_status', ['Unpaid', 'Partial', 'Paid'])->default('Unpaid')->after('paid_amount');
            $table->date('due_date')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'paid_amount', 'payment_status', 'due_date']);
        });
    }
};