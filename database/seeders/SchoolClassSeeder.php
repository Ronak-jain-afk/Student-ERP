<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Seed the two fictional school classes.
     */
    public function run(): void
    {
        $classes = [
            'Grade 6 - A',
            'Grade 7 - B',
        ];

        foreach ($classes as $name) {
            SchoolClass::firstOrCreate(['name' => $name]);
        }
    }
}
