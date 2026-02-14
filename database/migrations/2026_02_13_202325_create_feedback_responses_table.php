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
        Schema::create('feedback_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('sessions')->onDelete('cascade');
            $table->foreignId('feedback_token_id')->constrained('feedback_tokens')->onDelete('cascade');
            $table->tinyInteger('rating_overall')->unsigned();
            $table->tinyInteger('rating_cleanliness')->unsigned()->nullable();
            $table->tinyInteger('rating_staff')->unsigned()->nullable();
            $table->tinyInteger('rating_quiet')->unsigned()->nullable();
            $table->tinyInteger('rating_internet')->unsigned()->nullable();
            $table->text('comment')->nullable();
            $table->boolean('wants_contact')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback_responses');
    }
};
