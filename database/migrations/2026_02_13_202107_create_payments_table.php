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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('sessions')->onDelete('cascade');
            $table->foreignId('session_guest_id')->nullable()->constrained('session_guests')->onDelete('cascade');
            $table->foreignId('shift_id')->constrained('shifts');
            $table->enum('method', ['cash', 'instapay']);
            $table->decimal('amount', 10, 2);
            $table->string('reference')->nullable();
            $table->foreignId('received_by_staff_id')->constrained('staff');
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->index(['shift_id', 'method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
