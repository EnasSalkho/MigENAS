<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\HomeWork;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homeWorks = HomeWork::all();
        foreach ($homeWorks as $homeWork)
        {
            foreach ($homeWork->students as $student)
            {
                Grade::create([
                    'home_work_id' => $homeWork->id,
                    'student_id' => $student->id,
                    'teacher_id' => $homeWork->teacher_id,
                    'grade' => rand(1, 10),
                    'feedback' => ['ops','good'][rand(0, 1)],
                ]);
            }
        }
    }
}
