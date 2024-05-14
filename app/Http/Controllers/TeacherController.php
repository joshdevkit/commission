<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\LessonFiles;
use App\Models\PeopleCourses;
use App\Models\Quiz;
use App\Models\QuizesQuestions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function teacherDashboard()
    {
        return view('teacher.dashboard');
    }

    public function teacherProfile()
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        return view('teacher.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::find($request->id);

        if ($request->new_password) {
            $user->update([
                'password' => bcrypt($request->new_password)
            ]);
        }

        $user->update([
            'fname' => $request->first_name,
            'lname' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'updated_at' => Carbon::now()->setTimezone('Asia/Manila'),
        ]);

        $notification = array(
            'message' => 'Profile updated successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function updateTeacher(Request $request)
    {
        $id = Auth::user()->id;
        $user = User::find($id);

        if ($request->new_password) {
            $user->update([
                'password' => bcrypt($request->new_password),
                'updated_at' => Carbon::now()->setTimezone('Asia/Manila'),
            ]);
            $notification = array(
                'message' => 'Password updated successfully',
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notification);
        }
    }
    public function viewStudents()
    {
        $users = User::where('role', 'student')->orderBy('fname', 'asc')->get();
        return view('teacher.students.view', compact('users'));
    }
    public function viewCourses()
    {
        $courses = Course::orderBy('course_code', 'asc')->get();
        return view('teacher.courses.view-all', compact('courses'));
    }
    public function addCourse()
    {
        return view('teacher.courses.add');
    }
    public function storeCourse(Request $request)
    {
        // Retrieve the module data from the request
        $moduleData = json_decode($request->input('module_data'));

        $course_code = $request->input('course_code');
        // Store course image
        $save_url = 'uploads/course_imgs/';
        $course_data = [];
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = hexdec(uniqid()) . '.' . $photo->getClientOriginalExtension();

            // Ensure that the directory exists, if not, create it
            if (!file_exists(public_path($save_url))) {
                mkdir(public_path($save_url), 0777, true);
            }

            // Save the file
            $photo->move(public_path($save_url), $filename);

            // Store the file path in the course data array
            $course_data['course_image'] = $save_url . $filename;
        }


        if (Course::where('course_code', $course_code)->exists()) {
            $notification = array(
                'message' => 'Course code already in use.',
                'alert-type' => 'error'
            );
            return response()->json(['notification' => $notification], 409);
        }

        $course_data += [
            'course_code' => $course_code,
            'course_name' => $request->input('course_name'),
            'created_at' => Carbon::now('Asia/Manila')
        ];

        Course::create($course_data);

        // Loop through each module and associated data
        foreach ($moduleData as $module) {

            // Create the module and associate it with the course
            $createdModule = Module::create([
                'course_code' => $course_code,
                'module_title' => $module->module_title, // Access properties as object properties
                'introduction' => isset($module->introduction) ? $module->introduction : null,
            ]);

            // Check if there are lessons, assignments, or quizzes associated with the module
            if (isset($module->lessons)) {
                foreach ($module->lessons as $lessonTitle) {
                    Lesson::create([
                        'module_id' => $createdModule->id,
                        'lesson_title' => $lessonTitle,
                    ]);
                }
            }

            if (isset($module->assignments)) {
                foreach ($module->assignments as $assignmentTitle) {
                    Assignment::create([
                        'module_id' => $createdModule->id,
                        'assignment_title' => $assignmentTitle,
                    ]);
                }
            }

            if (isset($module->quizzes)) {
                foreach ($module->quizzes as $quizTitle) {
                    Quiz::create([
                        'module_id' => $createdModule->id,
                        'quiz_title' => $quizTitle,
                    ]);
                }
            }
        }

        // Return a response
        return response()->json(['message' => 'Course data stored successfully'], 200);
    }

    public function updateCourse(Request $request)
    {


        $moduleData = json_decode($request->input('module_data'));
        $courseCode = $request->input('course_code');



        $course = Course::findOrFail($request->input('id'));

        // Check if there is another course with the same course code
        $existingCourse = Course::where('course_code', $courseCode)->first();


        // Check if an existing course with the same course code exists
        if ($existingCourse && $existingCourse->id !== $course->id) {
            // Course code already in use by a different course
            $notification = array(
                'message' => 'Course code already in use.',
                'alert-type' => 'error'
            );
            return response()->json(['notification' => $notification], 409);
        }


        // Store course image
        $save_url = 'uploads/course_imgs/';
        $course_data = [];
        if ($request->hasFile('photo')) {

            if ($course->course_image) {
                $old_image_path = public_path($course->course_image);
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }

            $photo = $request->file('photo');
            $filename = hexdec(uniqid()) . '.' . $photo->getClientOriginalExtension();

            // Ensure that the directory exists, if not, create it
            if (!file_exists(public_path($save_url))) {
                mkdir(public_path($save_url), 0777, true);
            }

            // Save the file
            $photo->move(public_path($save_url), $filename);

            // Store the file path in the course data array
            $course_data['course_image'] = $save_url . $filename;
        }

        $course_data += [
            'course_code' => $courseCode,
            'course_name' => $request->input('course_name')
        ];

        // Update course details
        $course->update($course_data);


        foreach ($moduleData as $module) {
            if (isset($module->id)) {
                $existingModule = Module::findOrFail($module->id);
                $existingModule->update([
                    'module_title' => $module->module_title,
                ]);

                if (isset($module->lessons) && is_array($module->lessons)) {
                    foreach ($module->lessons as $lessonTitle) {
                        // Check if the lesson exists
                        $existingLesson = Lesson::where('module_id', $module->id)
                            ->where('lesson_title', $lessonTitle)
                            ->first();

                        if (!$existingLesson) {
                            // If the lesson doesn't exist, create a new one
                            $newLesson = Lesson::create([
                                'lesson_title' => $lessonTitle,
                                'module_id' => $module->id,
                            ]);

                            // Associate the new lesson with the module
                            $existingModule->lessons()->save($newLesson);
                        } else {
                            // If the lesson exists, associate it with the module
                            $existingModule->lessons()->save($existingLesson);
                        }
                    }
                }

                if (isset($module->assignments) && is_array($module->assignments)) {
                    foreach ($module->assignments as $assignmentTitle) {
                        // Check if the assignment exists
                        $existingAssignment = Assignment::where('module_id', $module->id)
                            ->where('assignment_title', $assignmentTitle)
                            ->first();

                        if (!$existingAssignment) {
                            // If the assignment doesn't exist, create a new one
                            $newAssignment = Assignment::create([
                                'assignment_title' => $assignmentTitle,
                                'module_id' => $module->id,
                            ]);

                            // Associate the new assignment with the module
                            $existingModule->assignments()->save($newAssignment);
                        } else {
                            // If the assignment exists, associate it with the module
                            $existingModule->assignments()->save($existingAssignment);
                        }
                    }
                }

                if (isset($module->quizzes) && is_array($module->quizzes)) {
                    foreach ($module->quizzes as $quizTitle) {
                        // Check if the quiz exists
                        $existingQuiz = Quiz::where('module_id', $module->id)
                            ->where('quiz_title', $quizTitle)
                            ->first();

                        if (!$existingQuiz) {
                            // If the quiz doesn't exist, create a new one
                            $newQuiz = Quiz::create([
                                'quiz_title' => $quizTitle,
                                'module_id' => $module->id,
                            ]);

                            // Associate the new quiz with the module
                            $existingModule->quizzes()->save($newQuiz);
                        } else {
                            // If the quiz exists, associate it with the module
                            $existingModule->quizzes()->save($existingQuiz);
                        }
                    }
                }
            } else {
                // Create a new module
                $createdModule = Module::create([
                    'course_code' => $courseCode,
                    'module_title' => $module->module_title,
                    // Add other fields if needed
                ]);

                // Check if there are lessons, assignments, or quizzes associated with the module
                if (isset($module->lessons)) {
                    foreach ($module->lessons as $lessonTitle) {
                        Lesson::create([
                            'module_id' => $createdModule->id,
                            'lesson_title' => $lessonTitle,
                        ]);
                    }
                }

                if (isset($module->assignments)) {
                    foreach ($module->assignments as $assignmentTitle) {
                        Assignment::create([
                            'module_id' => $createdModule->id,
                            'assignment_title' => $assignmentTitle,
                        ]);
                    }
                }

                if (isset($module->quizzes)) {
                    foreach ($module->quizzes as $quizTitle) {
                        Quiz::create([
                            'module_id' => $createdModule->id,
                            'quiz_title' => $quizTitle,
                        ]);
                    }
                }
            }
        }
        // Return a response
        return response()->json(['message' => 'Course updated successfully']);
    }

    public function managePeopleCourse($course_code)
    {
        $course = Course::where('course_code', $course_code)->first();
        $userIds = PeopleCourses::where('course_code', $course_code)->pluck('user_id');
        $users = User::whereIn('id', $userIds)->orderBy('fname', 'asc')->get();
        $usersNotInCourse = User::whereNotIn('id', $userIds)->whereNotIn('role', ['admin'])->get();

        return view('teacher.courses.people', compact('course', 'users', 'usersNotInCourse'));
    }

    public function removePeopleFromCourse($course_code, $id)
    {
        $peopleCourse = PeopleCourses::where('course_code', $course_code)
            ->where('user_id', $id)
            ->first();

        // Check if the record exists
        if ($peopleCourse) {
            // If the record exists, delete it
            $peopleCourse->delete();
            $notification = array(
                'message' => 'User removed successfully in this course.',
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notification);
        } else {
            // If the record does not exist, return an error response
            $notification = array(
                'message' => 'Failed to remove in this course. Try again later.',
                'alert-type' => 'error'
            );

            return redirect()->back()->with($notification);
        }
    }


    public function storePeopleFromCourse(Request $request, $course_code)
    {
        $addedEmails = $request->input('added_emails');
        $emailArray = explode(',', $addedEmails);
        if ($addedEmails) {

            foreach ($emailArray as $email) {
                $userId = User::where('email', $email)->value('id');
                PeopleCourses::create([
                    'user_id' => $userId,
                    'course_code' => $course_code,
                    'created_at' => Carbon::now('Asia/Manila'),
                ]);
            }
            $notification = array(
                'message' => 'People added successfully in this course.',
                'alert-type' => 'success'
            );

            return redirect()->route('teacher.course.people', $course_code)->with($notification);
        } else {
            $notification = array(
                'message' => 'Failed to add people in this course. Try again later.',
                'alert-type' => 'error'
            );

            return redirect()->route('teacher.course.people', $course_code)->with($notification);
        }
    }




    public function manageCourse($course_code)
    {
        $course = Course::where('course_code', $course_code)->first();
        $modules = Module::where('course_code', $course_code)->get();
        return view('teacher.courses.manage', compact('course', 'modules'));
    }


    public function deleteModule($id)
    {
        Module::findOrFail($id)->delete();
        return response()->json(['message' => 'Module deleted successfully'], 201);
    }
    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);

        if ($course->course_image) {
            $old_image_path = public_path($course->course_image);
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
        }
        $course->delete();
        return redirect()->route('teacher.view.courses');
    }


    public function viewLesson($id)
    {
        // $files = LessonFiles::findOrFail($id)->get();
        $lesson = Lesson::findOrFail($id);
        $module = Module::findOrFail($lesson->module_id);
        $course = Course::where('course_code', $module->course_code)->first();
        $lesson_files = LessonFiles::where('lesson_id', $id)->get();
        return view('teacher.lessons.view', compact('lesson', 'module', 'course', 'lesson_files'));
    }
    public function editLesson($id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('teacher.lessons.edit', compact('lesson'));
    }
    public function updateLesson(Request $request)
    {
        $lesson = Lesson::findOrFail($request->input('id'));

        $lesson->update([
            'lesson_title' => $request->input('lesson_title'),
            'lesson_content' => $request->input('lesson_content'),
        ]);

        return redirect()->route('teacher.view.lesson', $lesson->id);
    }
    public function viewAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        $module = Module::findOrFail($assignment->module_id);
        $course = Course::where('course_code', $module->course_code)->first();
        return view('teacher.assignments.view', compact('assignment', 'module', 'course'));
    }
    public function viewQuiz($id)
    {
        $quiz = Quiz::findOrFail($id)->load('questions');
        $module = Module::findOrFail($quiz->module_id);
        $course = Course::where('course_code', $module->course_code)->first();


        return view('teacher.quizzes.view', compact('quiz', 'module', 'course'));
    }


    public function storeQuizQuestions(Request $request)
    {
        $questionsData = $request->questions;

        foreach ($questionsData as $questionData) {
            $question = new QuizesQuestions();
            $question->quiz_id = $request->quiz_id;
            $question->question = $questionData['question'];
            $question->opt1 = $questionData['option_a'];
            $question->opt2 = $questionData['option_b'];
            $question->opt3 = $questionData['option_c'];
            $question->opt4 = $questionData['option_d'];
            $question->answer_key = $questionData['answer_key'];
            $question->save();
        }

        return redirect()->back()->with('success', 'Questions added');
    }


    public function edit_question($id)
    {
        $questionData = QuizesQuestions::findOrfail($id);
        return view('teacher.quizzes.edit-question', compact('questionData'));
    }

    public function update_questions(Request $request)
    {
        $questionId = $request->input('question_id');
        $questionData = [
            'question' => $request->input('question'),
            'opt1' => $request->input('opt1'),
            'opt2' => $request->input('opt2'),
            'opt3' => $request->input('opt3'),
            'opt4' => $request->input('opt4'),
            'answer_key' => $request->input('answer_key'),
        ];
        $question = QuizesQuestions::findOrFail($questionId);
        $question->update($questionData);
        return redirect()->back()->with('success', 'Question Updated');
        // return response()->json(['message' => 'Question updated successfully']);
        // dd($request);
    }


    public function remove_question(Request $request)
    {
        $question_id = $request->id;

        $question = QuizesQuestions::findOrFail($question_id);
        $question->delete();

        return response()->json(['success' => true, 'message' => 'Question Deleted'], 200);
    }


    public function attachment(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|integer',
            'attachment' => 'required|mimes:pdf|max:2048'
        ]);
        $file = $request->file('attachment');

        if ($file) {
            $fileModel = new LessonFiles();

            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('lessons-files', $fileName, 'public');
            $fileModel->lesson_id = $request->input('lesson_id');
            $fileModel->attachment = $filePath;

            $fileModel->save();

            return back()
                ->with('success', 'File has been uploaded.')
                ->with('file', $fileName);
        }

        return back()
            ->withErrors(['attachment' => 'File not uploaded. Please try again.']);
    }
}
