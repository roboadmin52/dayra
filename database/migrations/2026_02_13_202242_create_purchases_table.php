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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained('expense_categories');
            $table->foreignId('product_id')->nullable()->constrained('products'); // if restocking
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->integer('qty')->unsigned()->nullable(); // if product restock
            $table->decimal('unit_cost', 8, 2)->nullable();
            $table->enum('payment_method', ['cash', 'instapay', 'bank_transfer', 'other']);
            $table->string('supplier_name')->nullable();
            $table->string('receipt_image_path')->nullable();
            $table->date('purchase_date');
            $table->text('notes')->nullable();
            $table->foreignId('added_by_staff_id')->constrained('staff');
            $table->timestamps();

            $table->index(['expense_category_id', 'purchase_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
