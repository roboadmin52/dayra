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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_per_hour', 8, 2);
            $table->integer('capacity_soft');
            $table->integer('capacity_hard');
            $table->integer('default_booking_duration_minutes')->default(120);
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->enum('cleaning_status', ['ready', 'needs_cleaning'])->default('ready');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
