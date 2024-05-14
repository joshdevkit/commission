<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use DB;

class PeopleCoursesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        date_default_timezone_set('Asia/Manila');
        $studentIds = DB::table('users')->where('role','student')->pluck('id');
        $courseIds = DB::table('courses')->pluck('course_code');

        foreach ($studentIds as $studentId) {
            $numSubjects = rand(1, 4);

            $randomCourseIds = $courseIds->random($numSubjects);

            $assignments = [];
            foreach ($randomCourseIds as $courseId) {
                $assignments[] = [
                    'user_id' => $studentId,
                    'course_code' => $courseId,
                    'created_at' => Carbon::now('Asia/Manila'),
                ];
            }
            
            DB::table('people_courses')->insert($assignments);
        }
    }
}
