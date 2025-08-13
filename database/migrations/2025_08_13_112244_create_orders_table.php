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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('event_id')->nullable(); // for event tickets
            $table->unsignedBigInteger('product_id')->nullable(); // for merchandise
            $table->integer('quantity');
            $table->integer('amount'); // in cents
            $table->string('payment_status')->default('pending'); // pending, succeeded, failed
            $table->string('payment_method')->nullable(); // Stripe, PayPal, etc
            $table->string('stripe_payment_intent')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
