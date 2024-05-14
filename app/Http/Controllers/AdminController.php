<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\PeopleCourses;
use App\Models\Quiz;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function adminDashboard()
    {
        $students = User::where('role', 'student')->orderBy('fname', 'asc')->get();
        $teachers = User::where('role', 'teacher')->orderBy('fname', 'asc')->get();
        $courses = Course::latest()->get();
        return view('admin.dashboard', compact('students', 'teachers', 'courses'));
    }

    public function adminProfile()
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        return view('admin.change-password', compact('user'));
    }

    public function viewUsers($role)
    {
        $user_role = $role;
        $users = User::where('role', $user_role)->orderBy('fname', 'asc')->get();
        return view('admin.users.view-all', compact('users', 'user_role'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request)
    {
        $user = User::find($request->id);

        if ($request->new_password) {
            $user->update([
                'password' => bcrypt($request->new_password),
                'updated_at' => Carbon::now()->setTimezone('Asia/Manila'),
            ]);
        }


        $notification = array(
            'message' => 'Password updated successfully',
            'alert-type' => 'success'
        );

        if($user->role == 'admin'){
            return redirect()->back()->with($notification);
        }
        return redirect()->route('admin.view.users',$user->role)->with($notification);
    }


    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        $notification = array(
            'message' => 'User deleted successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function addStudent()
    {
        return view('admin.users.add-student');
    }
    public function addTeacher()
    {
        return view('admin.users.add-teacher');
    }
    public function storeUser(Request $request, $role)
    {
        // Generate email address based on first and last name
        $fname = strtoupper(substr($request->first_name, 0, 1)) . substr($request->first_name, 1);
        $lname = strtoupper(substr($request->last_name, 0, 1)) . substr($request->last_name, 1);

        $m_initial = strtoupper($request->m_initial);
        // Format the birthDate
        $birthDate = $request->birth_date;


        // Password format: @ + first name + day of their birthday
        $nameParts = explode(' ', $fname);
        $concatenatedName = Str::of($nameParts[0]);
        for ($i = 1; $i < count($nameParts); $i++) {
            $concatenatedName .= Str::lower($nameParts[$i]);
        }
        $day = date('d', strtotime($birthDate));
        $month = date('m', strtotime($birthDate));

        // preg_replace is to remove the special characters
        $email = 'am' . strtolower(substr(preg_replace('/[^A-Za-z0-9]/', '', $fname), 0, 1) . preg_replace('/[^A-Za-z0-9]/', '', $lname)) . '@gmail.com';

        // Check if the email already exists
        if (User::where('email', $email)->exists()) {
            $email = 'am' . strtolower(substr(preg_replace('/[^A-Za-z0-9]/', '', $fname), 0, 1) . preg_replace('/[^A-Za-z0-9]/', '', $lname)) . $day . $month . '@gmail.com';
        }
        $userData = [
            'role' => $role,
            'fname' => $fname,
            'm_initial' => $m_initial,
            'lname' => $lname,
            'email' => $email,
            'birth_date' => $birthDate,
            'house_no' => $request->house_no,
            'street' => $request->street,
            'brgy' => $request->brgy,
            'city' => $request->city,
            'password' => Hash::make('12345678'),
        ];

        // Conditionally assign 'suffix' if it exists
        if ($request->has('suffix')) {
            $userData['suffix'] = $request->suffix;
        }

        // Create the user record
        $user = User::create($userData);

        // If it's a student, create a student record
        if ($role === 'student') {
            $user->student()->create([
                'student_number' => 'AM' . fake()->randomNumber(7),
            ]);
        }

        // Redirect back with success message
        $notification = [
            'message' => ucfirst($role) . ' account created successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);

    }

    public function storeStudent(Request $request)
    {
        return $this->storeUser($request, 'student');
    }

    public function storeTeacher(Request $request)
    {
        return $this->storeUser($request, 'teacher');
    }


}
