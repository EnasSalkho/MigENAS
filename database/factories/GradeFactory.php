<?php

namespace Database\Factories;

use App\Models\HomeWork;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'teacher_id' => Teacher::factory(),
            'home_work_id' => HomeWork::factory(),
            'grade' => $this->faker->numberBetween(1,10),
            'feedback' => $this->faker->text(),
        ];
    }
}
