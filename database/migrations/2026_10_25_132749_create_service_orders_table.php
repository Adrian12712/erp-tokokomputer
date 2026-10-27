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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id('service_id');
            $table->string('sttp_number', 50)->unique(); // Nomor Surat Tanda Terima Servis
            $table->foreignId('user_id')->constrained('users', 'user_id'); // Teknisi penanggung jawab
            $table->string('customer_name', 100);
            $table->string('customer_phone', 30);
            $table->string('unit_description', 150); // e.g., Laptop ASUS TUF FX506
            $table->text('complaint');
            $table->enum('status', ['Pemeriksaan', 'Menunggu_Part', 'Proses_Perbaikan', 'Selesai', 'Batal'])->default('Pemeriksaan');
            $table->decimal('labor_fee', 14, 2)->default(0);
            $table->decimal('total_fee', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
