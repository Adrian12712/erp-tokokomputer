<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_expenses', function (Blueprint $table) {
            $table->id('expense_id');
            $table->string('expense_code', 40)->unique(); // Contoh: EXP-20261208-001
            $table->foreignId('user_id')->constrained('users', 'user_id'); // Admin/Manager pencatat
            $table->enum('category', [
                'Listrik_Air_Internet',
                'Sewa_Tempat',
                'Gaji_Bonus',
                'Operasional_Toko',
                'Pemasaran',
                'Lainnya'
            ]);
            $table->string('description', 200);
            $table->decimal('amount', 14, 2);
            $table->enum('payment_method', ['Cash', 'Transfer', 'QRIS']);
            $table->date('expense_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_expenses');
    }
};