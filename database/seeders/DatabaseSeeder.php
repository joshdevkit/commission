<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory(10)->create()->each(function ($user) {
            $user->student()->create([
                'student_number' => 'AM' . fake()->randomNumber(7),
            ]);
        });
        $this->call(CoursesTableSeeder::class);
        $this->call(PeopleCoursesTableSeeder::class);
        $this->call(UserDefaultSeeder::class);
        $this->call(ModuleTableSeeder::class);
        $this->call(LessonsTableSeeder::class);
        $this->call(AssignmentsTableSeeder::class);
        $this->call(QuizzesTableSeeder::class);

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
