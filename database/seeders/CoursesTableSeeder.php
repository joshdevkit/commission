<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use DB;


class CoursesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        date_default_timezone_set('Asia/Manila');
        DB::table('courses')->insert([
            [
                "course_code" => 100,
                "course_name" => "Dressmaking",
                "course_image" => "uploads/course_imgs/dressmaking.jpg",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => 101,
                "course_name" => "Cookery",
                "course_image" => "uploads/course_imgs/cookery.jpg",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => 102,
                "course_name" => "Nail Care",
                "course_image" => "uploads/course_imgs/nailcare.jpg",
                "created_at" => Carbon::now()
            ],
            [
                "course_code" => 103,
                "course_name" => "Household Services",
                "course_image" => "uploads/course_imgs/housekeeping.jpg",
                "created_at" => Carbon::now()
            ],
        ]);
    }
}
