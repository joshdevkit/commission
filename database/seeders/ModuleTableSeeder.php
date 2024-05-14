<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Carbon;
class ModuleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        date_default_timezone_set('Asia/Manila');
        DB::table('modules')->insert([
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 1- Week 1",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 2- Week 2",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 3- Week 3",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 4- Week 4",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 5- Week 5",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 6- Week 6",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => "100",
                "module_title" => "Self-Learning Module 7- Week 7",
                "created_at" => Carbon::now()
            ],
        ]);
    }
}
