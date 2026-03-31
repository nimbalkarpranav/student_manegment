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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();  // Laravel uses UUID for notifications
            $table->string('type');         // Notification class
            $table->morphs('notifiable');   // user_id + user_type
            $table->text('data');           // notification data (JSON)
            $table->timestamp('read_at')->nullable(); // when user reads
            $table->timestamps();           // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
