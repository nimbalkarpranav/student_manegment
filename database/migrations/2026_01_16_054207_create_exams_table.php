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
Schema::create('exams', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('section_id');
    $table->string('title');
    $table->integer('duration_minutes');
    $table->integer('total_marks');
    $table->integer('pass_marks');
    $table->boolean('status')->default(1);
    $table->timestamps();
     $table->foreign('section_id')->references('id')->on('section')->onDelete('cascade');

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
