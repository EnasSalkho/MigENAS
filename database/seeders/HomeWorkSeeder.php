<?php

namespace Database\Seeders;

use App\Models\HomeWork;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = Teacher::all();
        foreach ($teachers as $teacher)
        {
            HomeWork::factory(2)->create([
                'teacher_id' => $teacher->id,
            ])->each(function (HomeWork $homeWork)
            {
                $students = Student::inRandomOrder()->take(rand(2,5))->pluck('id');
                $homeWork->students()->attach($students->toArray(),[
                    'status' => ['done','not'][rand(0,1)]
                ]);
            });
        }
    }
}
