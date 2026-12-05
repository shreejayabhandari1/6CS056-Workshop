<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::firstOrCreate(['email' => 'student@example.com'], [
            'name' => 'Sample Student', 'phone' => '9800000000',
            'address' => 'Kathmandu', 'date_of_birth' => '2003-01-15',
        ]);
    }
}
