<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        Subject::firstOrCreate(
            ['name' => 'Bahasa Indonesia'],
            [
                'description' => 'Mata pelajaran Bahasa Indonesia',
                'is_active' => true,
            ]
        );

        Subject::firstOrCreate(
            ['name' => 'Matematika'],
            [
                'description' => 'Mata pelajaran Matematika',
                'is_active' => true,
            ]
        );

        Subject::firstOrCreate(
            ['name' => 'Bahasa Inggris'],
            [
                'description' => 'Mata pelajaran Bahasa Inggris',
                'is_active' => true,
            ]
        );
    }
}