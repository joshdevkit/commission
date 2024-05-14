<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;

class UserDefaultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        date_default_timezone_set('Asia/Manila');
        DB::table('users')->insert([
            [
                "role" => "admin",
                "fname" => "Admin",
                "email" => "admin@gmail.com",
                "password" => Hash::make("admin123"),
                "created_at" => Carbon::now()
            ],
            [
                "role" => "teacher",
                "fname" => "Teacher",
                "email" => "teacher@gmail.com",
                "password" => Hash::make("teacher123"),
                "created_at" => Carbon::now()
            ],
        ]);
    }
}
