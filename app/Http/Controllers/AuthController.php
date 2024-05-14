<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PeopleCourses;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            return response()->json([
                'id' => $user->id,
                'fname' => $user->fname,
                'lname' => $user->lname,
                'student_number' => $user->student->student_number,
                'address' => $user->street . " " . $user->brgy . " " . $user->city,
                'email' => $user->email,
                'birth_date' => $user->birth_date,
            ], 200);
        } else {
            return response()->json(['error' => 'Email and Password is Incorrect'], 401);
        }
    }


    public function updatePassword(Request $request)
    {
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->new_password),
        ]);
        return response()->json(['status', 'Change password success'], 200);
    }
}
