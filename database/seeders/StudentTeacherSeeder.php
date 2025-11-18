<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentTeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $teachers = Teacher::all();

        foreach ($students as $student) {
            $teacherIds = $teachers->random(rand(1,3))->pluck('id')->toArray();
            $student->teachers()->attach($teacherIds);
        }
    }
}
