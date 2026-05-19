<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            '10-A' => 'Class 10',
            '10-B' => 'Class 10',
            '11-A' => 'Class 11',
            '11-B' => 'Class 11',
            '12-A' => 'Class 12',
            '12-B' => 'Class 12',
        ] as $old => $new) {
            DB::table('students')->where('class', $old)->update(['class' => $new]);
        }
    }

    public function down(): void
    {
        DB::table('students')->where('class', 'Class 10')->update(['class' => '10-A']);
        DB::table('students')->where('class', 'Class 11')->update(['class' => '11-A']);
        DB::table('students')->where('class', 'Class 12')->update(['class' => '12-A']);
    }
};
