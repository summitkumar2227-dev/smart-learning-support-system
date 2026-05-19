<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereNull('username')
            ->orderBy('id')
            ->get()
            ->each(function ($user) {
                $prefix = match ($user->role) {
                    'admin' => 'admin',
                    'teacher' => 'teacher',
                    default => 'stu',
                };

                $base = $user->role === 'student'
                    ? $prefix.$user->id
                    : $prefix.'.'.Str::slug($user->name, '.');

                $username = Str::lower($base);
                $suffix = 1;

                while (DB::table('users')->where('username', $username)->exists()) {
                    $username = Str::lower($base.'.'.$suffix);
                    $suffix++;
                }

                DB::table('users')->where('id', $user->id)->update([
                    'username' => $username,
                ]);
            });
    }

    public function down(): void
    {
        DB::table('users')->update(['username' => null]);
    }
};
