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
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('session_id')->nullable()->constrained('sessions');
            $table->foreignId('payment_id')->nullable()->constrained('payments');
            $table->enum('type', ['earned', 'redeemed', 'expired', 'adjusted_add', 'adjusted_deduct']);
            $table->integer('points'); // positive or negative
            $table->integer('balance_after');
            $table->text('description');
            $table->foreignId('created_by_staff_id')->nullable()->constrained('staff');
            $table->timestamps();

            $table->index(['customer_id', 'type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
    }
};
