<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Carbon;

class AssignmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table('assignments')->insert([
            [
                "module_id" => 1,
                "assignment_title" => "Activity #3",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 3,
                "assignment_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 3,
                "assignment_title" => "Activity #2",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 4,
                "assignment_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 5,
                "assignment_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 5,
                "assignment_title" => "Activity #2",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 6,
                "assignment_title" => "Activity #1: Construct your own Project Plan",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 6,
                "assignment_title" => "Activity #2: Drafting the Pattern",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 6,
                "assignment_title" => "Activity #3: Preparation and cutting of the material",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 7,
                "assignment_title" => "Activity #1",
                "created_at" => Carbon::now('Asia/Manila')
            ],
            [
                "module_id" => 7,
                "assignment_title" => "Activity #2",
                "created_at" => Carbon::now('Asia/Manila')
            ],
        ]);
    }
}
