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
    Schema::create('user_activity', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->bigInteger('time_spent')->default(0); // in seconds
        $table->timestamp('last_login_at')->nullable();
        $table->timestamp('last_logout_at')->nullable();
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_activity');
    }
};
