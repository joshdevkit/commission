<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SampleImageController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/users',function(){
    return json_decode(json_encode(Student::get()));
});


Route::post('/login',[AuthController::class, 'login']);
Route::post('/update-password',[AuthController::class, 'updatePassword']);
Route::get('/courses', [StudentController::class, 'getCourses']);
Route::get('/courses/add', [StudentController::class, 'addCourse']);




Route::get('/user-details/{user_id}', [StudentController::class,'getAuthUserDetails']);
Route::get('/course-modules/{course_code}',[StudentController::class,'getModulesByCourse']);
Route::get('/quizzes/{quiz_id}/questions', [StudentController::class, 'getQuizQuestions']);
Route::get('/quizzes/questions/count/{quiz_id}', [StudentController::class, 'getQuizQuestionsCount']);
Route::post('/submit-answer', [StudentController::class, 'submitAnswer']);

Route::get('/quizzes/{quiz_id}/completed', [StudentController::class, 'getCompletedQuizData']);
Route::get('/images/{imagename}', [SampleImageController::class, 'index']);

Route::get('/courses-with-lessons/{course_code}', [StudentController::class,'lessons_related']);

Route::get('/module/{lessonId}/pdf', [StudentController::class, 'getPdfByModuleId']);
