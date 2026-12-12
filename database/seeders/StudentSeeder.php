<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed fictional student records distributed across both seeded classes.
     */
    public function run(): void
    {
        $classes = SchoolClass::query()->pluck('id', 'name');

        $students = [
            [
                'name' => 'Aarav Mehta',
                'admission_number' => 'ADM-2026-001',
                'class_name' => 'Grade 6 - A',
            ],
            [
                'name' => 'Sofia Alvarez',
                'admission_number' => 'ADM-2026-002',
                'class_name' => 'Grade 6 - A',
            ],
            [
                'name' => "Liam O'Connor",
                'admission_number' => 'ADM-2026-003',
                'class_name' => 'Grade 6 - A',
            ],
            [
                'name' => 'Zoya Khan',
                'admission_number' => 'ADM-2026-004',
                'class_name' => 'Grade 6 - A',
            ],
            [
                'name' => 'Noah Takahashi',
                'admission_number' => 'ADM-2026-005',
                'class_name' => 'Grade 7 - B',
            ],
            [
                'name' => 'Maya Patel',
                'admission_number' => 'ADM-2026-006',
                'class_name' => 'Grade 7 - B',
            ],
            [
                'name' => 'Ethan Brooks',
                'admission_number' => 'ADM-2026-007',
                'class_name' => 'Grade 7 - B',
            ],
            [
                'name' => 'Chloe Mensah',
                'admission_number' => 'ADM-2026-008',
                'class_name' => 'Grade 7 - B',
            ],
        ];

        foreach ($students as $student) {
            $classId = $classes->get($student['class_name']);

            if ($classId === null) {
                continue;
            }

            Student::updateOrCreate(
                ['admission_number' => $student['admission_number']],
                [
                    'name' => $student['name'],
                    'school_class_id' => $classId,
                ],
            );
        }
    }
}
