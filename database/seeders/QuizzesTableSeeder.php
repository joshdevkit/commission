<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Carbon;

class QuizzesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table('quizzes')->insert([
            [
                "module_id" => 1,
                "quiz_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 1,
                "quiz_title" => "Activity #2",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 2,
                "quiz_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 2,
                "quiz_title" => "Activity #2",
                "created_at" => Carbon::now('Asia/Manila')
            ],
        ]);
    }
}
