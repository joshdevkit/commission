<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonFiles;
use App\Models\Module;
use App\Models\PeopleCourses;
use App\Models\Quiz;
use App\Models\User;
use App\Models\UserAnswers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class StudentController extends Controller
{
    public function getCourses(Request $request)
    {
        $courses = Course::all();
        // // Find the student
        // $student = User::where('student_number', $request->student_number)->first();

        // // If the student is not found
        // if (!$student) {
        //     return response()->json(['error' => 'Student not found'], 404);
        // }

        // $courseIds = PeopleCourses::where('student_number', $student->student_number)->pluck('course_code');

        // $courses = [];
        // foreach ($courseIds as $courseId) {
        //     $course = Course::where('course_code', $courseId)->pluck('course_name')->first();
        //     $courses[] = $course;
        // }

        return response()->json(['courses' => $courses]);
    }

    public function getQuizQuestions($quiz_id)
    {
        try {
            $quiz = Quiz::findOrFail($quiz_id);
            $questions = $quiz->questions()->get();

            $totalQuestions = $questions->count();
            $totalPoints = $questions->sum('points');

            return response()->json([
                'questions' => $questions,
                'total_questions' => $totalQuestions,
                'total_points' => $totalQuestions,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load quiz questions'], 500);
        }
    }


    public function addCourse(Request $request)
    {
        date_default_timezone_set('Asia/Manila');

        $validatedData = $request->validate([
            'student_number' => 'required',
            'course_code' => 'required',
        ]);

        // Find the student
        $student = User::where('student_number', $validatedData['student_number'])->first();

        // If the student is not found
        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Check if the student already has the course
        $existingCourse = PeopleCourses::where('student_number', $validatedData['student_number'])
            ->where('course_code', $validatedData['course_code'])
            ->first();

        // If the student already has the course
        if ($existingCourse) {
            return response()->json(['error' => 'Student already has this course'], 400);
        }

        // Add course
        try {
            PeopleCourses::insert([
                'course_code' => $validatedData['course_code'],
                'student_number' => $validatedData['student_number'],
                'created_at' => Carbon::now()
            ]);

            return response()->json(['message' => 'Course added successfully'], 200);
        } catch (\Exception $e) {

            return response()->json(['error' => 'Failed to add course'], 500);
        }
    }


    public function getAuthUserDetails($userId)
    {
        $userData = User::where('id', $userId)->get();
        return response()->json(['userData' => $userData]);
    }

    public function getModulesByCourse(Request $request)
    {
        $user_id = $request->query('user_id');
        $course_code = $request->course_code;

        $modules = Module::with(['quizzes.questions'])
            ->join('courses', 'modules.course_code', '=', 'courses.course_code')
            ->join('people_courses', function ($join) use ($user_id) {
                $join->on('courses.course_code', '=', 'people_courses.course_code')
                    ->where('people_courses.user_id', '=', $user_id);
            })
            ->leftJoin('quizzes', 'modules.id', '=', 'quizzes.module_id')
            ->select('modules.*', DB::raw('CASE WHEN EXISTS (
                    SELECT 1 FROM user_answers
                    WHERE user_answers.quiz_id = quizzes.id
                    AND user_answers.user_id = ' . $user_id . '
                ) THEN 1 ELSE 0 END AS completed'))
            ->where('modules.course_code', $course_code)
            ->get();

        return response()->json(['modules' => $modules]);
    }




    public function getQuizQuestionsCount($quiz_id)
    {
        try {
            $quiz = Quiz::findOrFail($quiz_id);
            $totalQuestions = $quiz->questions()->count();

            return response()->json(['total_questions' => $totalQuestions]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load total questions count'], 500);
        }
    }

    public function submitAnswer(Request $request)
    {
        $answer = new UserAnswers();
        $answer->user_id = $request['user_id'];
        $answer->quiz_id = $request['quiz_id'];
        $answer->question_id = $request['question_id'];
        $answer->answer = $request['answer'];
        $answer->save();

        return response()->json(['message' => 'Answer submitted successfully'], 200);
    }

    public function getCompletedQuizData(Request $request, $quiz_id)
    {
        try {
            $user_id = $request->query('user_id');

            $quiz = Quiz::with('questions')->findOrFail($quiz_id);

            $userAnswers = UserAnswers::where('quiz_id', $quiz_id)
                ->where('user_id', $user_id)
                ->get();

            // $userAnswersTotal = UserAnswers::where('quiz_id', $quiz_id)
            //     ->where('user_id', $user_id)
            //     ->count();

            foreach ($quiz->questions as $question) {
                $userAnswer = $userAnswers->firstWhere('question_id', $question->id);
                if ($userAnswer && $userAnswer->answer == $question->answer_key) {
                    $question->correct = true;
                } else {
                    $question->correct = false;
                }
            }
            return response()->json($quiz, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load completed quiz'], 404);
        }
    }


    public function lessons_related(Request $request)
    {
        $course_code = $request->course_code;
        $lessons = DB::table('lessons')
            ->join('modules', 'lessons.module_id', '=', 'modules.id')
            ->where('modules.course_code', $course_code)
            ->select('lessons.id as lesson_id', 'lessons.lesson_title', 'lessons.module_id')
            ->get();

        return response()->json(['lessons' => $lessons]);
    }

    public function getPdfByModuleId($lessonId)
    {
        $lessonFile = LessonFiles::where('lesson_id', $lessonId)->first();

        return response()->json(['lessonfile' => $lessonFile]);
    }
}
