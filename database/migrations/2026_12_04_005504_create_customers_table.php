<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id('customer_id');
            $table->string('customer_code', 30)->unique(); // Contoh: CUST-0001
            $table->string('name', 100);
            $table->string('phone', 30)->nullable()->index();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->enum('segment', ['Retail', 'Corporate', 'Instansi/Sekolah'])->default('Retail');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};