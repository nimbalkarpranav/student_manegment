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
Schema::create('exam_attempts', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('exam_id');
    $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
    $table->integer('score')->default(0);
    $table->enum('status', ['started', 'submitted'])->default('started');
    $table->timestamp('started_at')->nullable();
    $table->timestamp('submitted_at')->nullable();
    $table->timestamps();
        $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
