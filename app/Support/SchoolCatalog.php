<?php

namespace App\Support;

class SchoolCatalog
{
    public static function classes(): array
    {
        return [
            'Nursery',
            'LKG',
            'UKG',
            'Class 1',
            'Class 2',
            'Class 3',
            'Class 4',
            'Class 5',
            'Class 6',
            'Class 7',
            'Class 8',
            'Class 9',
            'Class 10',
            'Class 11',
            'Class 12',
        ];
    }

    public static function subjects(): array
    {
        return [
            'English',
            'Hindi',
            'Mathematics',
            'Environmental Studies',
            'Science',
            'Social Science',
            'Computer Science',
            'General Knowledge',
            'Art and Craft',
            'Physical Education',
            'Physics',
            'Chemistry',
            'Biology',
            'Accountancy',
            'Business Studies',
            'Economics',
            'Political Science',
            'History',
            'Geography',
        ];
    }

    public static function subjectsFor($user): array
    {
        if ($user && $user->role === 'teacher' && ! empty($user->subjects)) {
            return array_values(array_intersect(self::subjects(), $user->subjects));
        }

        return self::subjects();
    }
}
