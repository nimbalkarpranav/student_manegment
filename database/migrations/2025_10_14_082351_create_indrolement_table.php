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
        Schema::create('indrolement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->foreign('student_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');

            $table->unsignedBigInteger('cores_id')->nullable();
            $table->foreign('cores_id')
                    ->references('id')
                    ->on('corse')
                    ->onDelete('set null');

            $table->string('sell_price');
            $table->string('mrp');

                     $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indrolement');
    }
};
