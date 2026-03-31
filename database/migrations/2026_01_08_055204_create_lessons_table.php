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
    Schema::create('lessons', function (Blueprint $table) {
        $table->id();

        // Basic info
        $table->string('title');
        $table->text('description')->nullable();

        // Relations
        $table->unsignedBigInteger('course_id');
        $table->unsignedBigInteger('subject_id');
        $table->unsignedBigInteger('section_id');
        $table->unsignedBigInteger('created_by');

        // Content
        $table->enum('lesson_type', ['video', 'pdf', 'task', 'exam']);
        $table->string('video_url')->nullable();
        $table->string('pdf_file')->nullable();
        $table->text('task_details')->nullable();
        $table->integer('duration')->nullable(); // minutes

        // Control
        $table->boolean('is_free')->default(false);
         $table->integer('order_no')->nullable()->default(0);
        $table->enum('status', ['active', 'inactive'])->default('active');

        $table->timestamps();

        // Foreign keys
        $table->foreign('course_id')->references('id')->on('corse')->onDelete('cascade');
        $table->foreign('subject_id')->references('id')->on('subject')->onDelete('cascade');
        $table->foreign('section_id')->references('id')->on('section')->onDelete('cascade');
        $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
