<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');     // Who paid
            $table->unsignedBigInteger('enrollment_id');  // Which course enrollment

            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->nullable(); // upi, card, cash, etc.
            $table->string('transaction_id')->nullable(); // razorpay_id, stripe_id etc.

            $table->enum('status', ['pending', 'success', 'failed'])
                  ->default('pending');

            $table->timestamp('payment_date')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('enrollment_id')->references('id')->on('indrolement')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
