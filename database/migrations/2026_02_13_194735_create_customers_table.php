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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique()->index();
            $table->string('email')->nullable();
            $table->string('qr_key', 64)->unique()->index();
            $table->char('customer_code', 6)->unique()->index();
            $table->boolean('is_member')->default(false);
            $table->decimal('membership_discount_rate', 3, 2)->default(0.20);
            $table->text('notes')->nullable();
            $table->integer('total_visits')->unsigned()->default(0);
            $table->decimal('total_spending', 12, 2)->default(0);
            $table->timestamp('last_visit_at')->nullable();
            $table->integer('loyalty_points')->default(0);
            $table->integer('lifetime_points')->default(0);
            $table->timestamp('points_last_activity_at')->nullable();
            $table->integer('no_show_count')->unsigned()->default(0);
            $table->boolean('is_blacklisted')->default(false)->index();
            $table->text('blacklist_reason')->nullable();
            $table->timestamp('blacklisted_at')->nullable();
            $table->foreignId('blacklisted_by_staff_id')->nullable()->constrained('staff');
            $table->timestamp('unblacklisted_at')->nullable();
            $table->foreignId('unblacklisted_by_staff_id')->nullable()->constrained('staff');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
