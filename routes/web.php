<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student/{id}', function ($id) {
    $user = User::findOrFail($id);

    if ($user->role === 'student' && $user->student) {
        $studentNumber = $user->student->student_number;
        return "Student Number: $studentNumber";
    } else {
        return "This user is not a student.";
    }
});

// Route::get('/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


});





Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin/dashboard', 'adminDashboard')->name('admin.dashboard');
        Route::get('/admin/change-password', 'adminProfile')->name('admin.change.password');
        // Users
        Route::get('/admin/users/view/{role}', 'viewUsers')->name('admin.view.users');
        Route::get('/admin/users/edit/{id}', 'editUser')->name('admin.edit.user');
        Route::get('/admin/users/delete/{id}', 'deleteUser')->name('admin.delete.user');
        Route::get('/admin/users/add/student', 'addStudent')->name('admin.add.student');
        Route::get('/admin/users/add/teacher', 'addTeacher')->name('admin.add.teacher');
        Route::post('/admin/users/store/student', 'storeStudent')->name('admin.store.student');
        Route::post('/admin/users/store/teacher', 'storeTeacher')->name('admin.store.teacher');
        Route::post('/admin/users/update', 'updateUser')->name('admin.update.user');
    });
});


Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::controller(TeacherController::class)->group(function () {
        Route::get('/teacher/dashboard', 'teacherDashboard')->name('teacher.dashboard');
        Route::get('/teacher/profile', 'teacherProfile')->name('teacher.profile');
        Route::post('/teacher/profile/update', 'updateProfile')->name('teacher.profile.update');
        Route::get('/teacher/students/view', 'viewStudents')->name('teacher.view.students');
        Route::post('/teacher/update', 'updateTeacher')->name('teacher.update');
        // Courses
        Route::get('/teacher/courses/view', 'viewCourses')->name('teacher.view.courses');
        Route::get('/teacher/courses/add', 'addCourse')->name('teacher.add.course');
        Route::post('/teacher/courses/store', 'storeCourse')->name('teacher.store.course');
        Route::post('/teacher/courses/update', 'updateCourse')->name('teacher.update.course');
        Route::get('/teacher/courses/delete/{id}', 'deleteCourse')->name('teacher.delete.course');
        Route::get('/teacher/courses/manage/{course_code}', 'manageCourse')->name('teacher.manage.course');
        Route::get('/teacher/courses/manage/{course_code}/people', 'managePeopleCourse')->name('teacher.course.people');
        Route::get('/teacher/courses/manage/{course_code}/people/remove/{id}', 'removePeopleFromCourse')->name('teacher.course.people.remove');
        Route::post('/teacher/courses/manage/{course_code}/people/store', 'storePeopleFromCourse')->name('teacher.course.people.store');
        // Module
        Route::get('/teacher/module/delete/{id}', 'deleteModule')->name('teacher.delete.module');
        // Lessons
        Route::get('/teacher/lessons/view/{id}', 'viewLesson')->name('teacher.view.lesson');
        Route::get('/teacher/lessons/edit/{id}', 'editLesson')->name('teacher.edit.lesson');
        Route::post('/teacher/lessons/update', 'updateLesson')->name('teacher.update.lesson');
        // Assignments
        Route::get('/teacher/assignments/view/{id}', 'viewAssignment')->name('teacher.view.assignment');
        // Quizzes
        Route::get('/teacher/quizzes/view/{id}', 'viewQuiz')->name('teacher.view.quiz');
        Route::get('/teacher/quizzes/edit/{id}','edit_question')->name('edit-question');

        Route::post('/teacher/courses/store', 'storeQuizQuestions')->name('teacher.store.quizes');

        Route::post('/teacher/quisszes/delete','remove_question')->name('teacher.delete_question');
        Route::POST('/teacher/quizzes/update','update_questions')->name('teacher.update.quizes');

        Route::post('/teacher/lessons/add-lesson-attachment','attachment')->name('teacher.add.lesson-module');
    });
});





require __DIR__ . '/auth.php';
