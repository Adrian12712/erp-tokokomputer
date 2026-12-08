<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code', 30)->nullable()->unique()->after('user_id'); // Contoh: EMP-001
            $table->string('position', 80)->nullable()->after('role_code'); // Misal: Teknisi Senior, Kepala Kasir
            $table->string('phone', 30)->nullable()->after('position');
            $table->decimal('base_salary', 14, 2)->default(0)->after('phone');
            $table->decimal('commission_rate', 5, 2)->default(0)->after('base_salary'); // Persentase komisi jasa/sales (%)
            $table->date('join_date')->nullable()->after('commission_rate');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['employee_code', 'position', 'phone', 'base_salary', 'commission_rate', 'join_date']);
        });
    }
};