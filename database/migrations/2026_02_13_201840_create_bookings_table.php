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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms');
            $table->foreignId('customer_id')->constrained('customers');
            $table->dateTime('start_time')->index();
            $table->dateTime('end_time');
            $table->integer('party_size')->unsigned();
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'canceled', 'no_show', 'checked_in'])->default('pending')->index();
            $table->boolean('over_soft_warning')->default(false);
            $table->json('alternative_suggestions')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('coupon_code_id')->nullable(); // Foreign key added later or keep as is if not constrained yet
            $table->timestamp('confirmation_sent_at')->nullable();
            $table->foreignId('confirmation_sent_by_staff_id')->nullable()->constrained('staff');
            $table->timestamp('confirmation_decided_at')->nullable();
            $table->foreignId('confirmation_decided_by_staff_id')->nullable()->constrained('staff');
            $table->foreignId('created_by_staff_id')->nullable()->constrained('staff');
            $table->timestamps();

            $table->index(['room_id', 'start_time', 'status']);
            $table->index(['customer_id', 'start_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
