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
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('booking_id')->nullable()->constrained('bookings');
            $table->enum('status', ['open', 'closed'])->default('open')->index();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('opened_by_staff_id')->constrained('staff');
            $table->foreignId('closed_by_staff_id')->nullable()->constrained('staff');
            $table->integer('party_size')->unsigned();
            $table->text('notes')->nullable();

            // billing snapshots (filled on close):
            $table->integer('total_minutes')->nullable();
            $table->integer('billable_minutes')->nullable();
            $table->decimal('time_cost', 10, 2)->nullable();
            $table->decimal('member_discount_amount', 10, 2)->nullable();
            $table->decimal('manual_discount_amount', 10, 2)->nullable();
            $table->decimal('coupon_discount_amount', 10, 2)->nullable();
            $table->decimal('points_discount_amount', 10, 2)->nullable();
            $table->decimal('products_cost', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->integer('points_earned')->nullable();

            $table->timestamps();

            $table->index(['status', 'opened_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
