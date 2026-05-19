<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'name' => 'Admin Director',
                'email' => 'admin@smartlearn.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')
            ->where('role', 'admin')
            ->where('username', '!=', 'admin')
            ->update(['role' => 'teacher']);
    }

    public function down(): void
    {
        //
    }
};
