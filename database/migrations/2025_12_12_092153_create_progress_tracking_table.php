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
    Schema::create('progress_tracking', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('section_id');
        $table->unsignedBigInteger('session_id');

        $table->boolean('video_done')->default(0);
        $table->boolean('pdf_viewed')->default(0);
        $table->boolean('task_uploaded')->default(0);
        $table->boolean('exam_done')->default(0);

        $table->integer('total_progress')->default(0);

        $table->timestamps();
 
        $table->unique(['user_id', 'section_id', 'session_id']); // ⭐ PREVENT DUPLICATE

        // Foreign keys
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('section_id')->references('id')->on('section')->onDelete('cascade');
        $table->foreign('session_id')->references('id')->on('session')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_tracking');
    }
};
