<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ['A', 'B', 'C', 'D', 'E'];

        foreach ($classes as $class) {
            DB::table('classes')->updateOrInsert(
                [
                    'class_name' => $class,
                    'program_studi' => 'Teknik Informatika',
                ],
                []
            );
        }
    }
}

