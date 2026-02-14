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
        Schema::create('coupon_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->index(); // uppercase by convention
            $table->enum('type', ['discount', 'referral']);
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 10, 2);
            $table->enum('discount_scope', ['time', 'products', 'total'])->default('total');
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->integer('max_uses')->nullable();
            $table->integer('max_uses_per_customer')->default(1);
            $table->integer('used_count')->unsigned()->default(0);
            $table->decimal('min_session_total', 10, 2)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('influencer_name')->nullable();
            $table->string('influencer_phone')->nullable();
            $table->string('influencer_social')->nullable();
            $table->text('influencer_notes')->nullable();
            $table->foreignId('created_by_staff_id')->constrained('staff');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'is_active']);
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_codes');
    }
};
