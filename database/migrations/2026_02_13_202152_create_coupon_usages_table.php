<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_code_id')->constrained('coupon_codes')->onDelete('cascade');
            $table->foreignId('session_id')->nullable()->constrained('sessions');
            $table->foreignId('session_guest_id')->nullable()->constrained('session_guests');
            $table->foreignId('customer_id')->constrained('customers');
            $table->decimal('discount_applied', 10, 2);
            $table->decimal('commission_amount', 10, 2)->nullable();
            $table->boolean('commission_paid')->default(false);
            $table->timestamp('commission_paid_at')->nullable();
            $table->foreignId('commission_paid_by_staff_id')->nullable()->constrained('staff');
            $table->foreignId('applied_by_staff_id')->constrained('staff');
            $table->timestamp('used_at');
            $table->timestamps();

            $table->index(['coupon_code_id', 'customer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};
