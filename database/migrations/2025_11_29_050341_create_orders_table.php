<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->string('order_number')->unique();
        $table->decimal('total_amount', 10, 2);
        $table->string('payment_method')->nullable(); // razorpay, stripe, cod
        $table->string('payment_status')->default('pending'); // pending, paid, failed
        $table->string('order_status')->default('processing'); // processing, completed
        $table->text('meta')->nullable(); // any extra info (JSON)
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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
