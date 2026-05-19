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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('student_code')->unique();
            $table->string('class');
            $table->string('department')->default('Computer Science');
            $table->string('phone')->nullable();
            $table->string('category')->default('Average Learner');
            $table->float('avg_attendance')->default(0);
            $table->float('avg_marks')->default(0);
            $table->float('avg_quiz')->default(0);
            $table->float('assignment_completion')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
