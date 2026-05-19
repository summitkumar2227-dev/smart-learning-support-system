<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoAccounts
{
    public static function ensure(): void
    {
        foreach (self::accounts() as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'username' => $account['username'] ?? null,
                    'role' => $account['role'],
                    'subjects' => $account['subjects'] ?? null,
                    'password' => Hash::make('password'),
                ]
            );
        }
    }

    public static function emailFor(?string $role): ?string
    {
        foreach (self::accounts() as $account) {
            if ($account['role'] === $role) {
                return $account['email'];
            }
        }

        return null;
    }

    private static function accounts(): array
    {
        return [
            ['name' => 'Admin Director', 'email' => 'admin@smartlearn.test', 'username' => 'admin', 'role' => 'admin'],
            ['name' => 'Dr. Maya Teacher', 'email' => 'teacher@smartlearn.test', 'username' => 'teacher', 'role' => 'teacher', 'subjects' => ['Mathematics', 'Physics', 'English']],
            ['name' => 'Aarav Mehta', 'email' => 'aarav@smartlearn.test', 'username' => 'stu1001', 'role' => 'student'],
        ];
    }
}
