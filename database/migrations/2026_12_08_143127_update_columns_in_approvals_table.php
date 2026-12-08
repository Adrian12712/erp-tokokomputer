<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approvals', function (Blueprint $table) {
            if (!Schema::hasColumn('approvals', 'type')) {
                $table->string('type')->default('discount')->after('id');
            }
            if (!Schema::hasColumn('approvals', 'reference_code')) {
                $table->string('reference_code')->nullable();
            }
            if (!Schema::hasColumn('approvals', 'requester_id')) {
                $table->unsignedBigInteger('requester_id')->nullable();
            }
            if (!Schema::hasColumn('approvals', 'approver_id')) {
                $table->unsignedBigInteger('approver_id')->nullable();
            }
            if (!Schema::hasColumn('approvals', 'reason')) {
                $table->text('reason')->nullable();
            }
            if (!Schema::hasColumn('approvals', 'payload')) {
                $table->json('payload')->nullable();
            }
            if (!Schema::hasColumn('approvals', 'status')) {
                $table->string('status')->default('pending');
            }
            if (!Schema::hasColumn('approvals', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
            if (Schema::hasColumn('approvals', 'description')) {
                $table->text('description')->nullable()->change();
            }
            if (Schema::hasColumn('approvals', 'requester_name')) {
                    $table->string('requester_name')->nullable()->change();
            }
            if (Schema::hasColumn('approvals', 'approved_by')) {
                $table->string('approved_by')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        //
    }
};