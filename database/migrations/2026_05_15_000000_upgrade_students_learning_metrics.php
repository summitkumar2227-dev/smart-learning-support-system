<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'department')) {
                $table->string('department')->default('Computer Science')->after('class');
            }

            if (! Schema::hasColumn('students', 'phone')) {
                $table->string('phone')->nullable()->after('department');
            }

            if (! Schema::hasColumn('students', 'avg_quiz')) {
                $table->float('avg_quiz')->default(0)->after('avg_marks');
            }

            if (! Schema::hasColumn('students', 'assignment_completion')) {
                $table->float('assignment_completion')->default(0)->after('avg_quiz');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            foreach (['department', 'phone', 'avg_quiz', 'assignment_completion'] as $column) {
                if (Schema::hasColumn('students', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
