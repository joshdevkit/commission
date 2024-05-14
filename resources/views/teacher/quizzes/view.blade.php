@extends('teacher.master')
@section('teacher')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-end">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('teacher.manage.course', $course->course_code) }}">{{ $course->course_name }}</a>
                                </li>
                                <li class="breadcrumb-item active">Quiz</li>
                                <li class="breadcrumb-item active">{{ $quiz->quiz_title }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h2 class="mb-sm-0">{{ $quiz->quiz_title }}</h2>
                    </div>
                </div>
            </div>
            @if ($quiz->questions->isEmpty())
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST" action="{{ route('teacher.store.quizes') }}">
                            @csrf
                            <div id="questionsContainer"></div>
                            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                            <button type="button" class="btn btn-primary mt-3" id="addQuestionBtn">Add Question</button>
                            <button type="submit" class="btn btn-success mt-3">Save Quiz</button>
                        </form>
                    </div>
                </div>
            @elseif($quiz->questions->isNotEmpty())
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST" action="{{ route('teacher.store.quizes') }}">
                            @csrf
                            <div id="questionsContainer"></div>
                            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                            <button type="button" class="btn btn-primary mt-3" id="addQuestionBtn">Add Question</button>
                            <button type="submit" class="btn btn-success mt-3">Save Quiz</button>
                        </form>
                    </div>
                </div>

                <div class="card mb-4 mt-3">
                    <div class="card-header"></div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Quiz ID</th>
                                    <th>Question</th>
                                    <th>A</th>
                                    <th>B</th>
                                    <th>C</th>
                                    <th>D</th>
                                    <th>Answer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($quiz->questions as $question)
                                    <tr>
                                        <td>{{ $question->id }}</td>
                                        <td>{{ $question->question }}</td>
                                        <td> {{ $question->opt1 }}</td>
                                        <td> {{ $question->opt2 }}</td>
                                        <td>{{ $question->opt3 }}</td>
                                        <td>{{ $question->opt4 }}</td>
                                        <td>{{ $question->answer_key }}</td>
                                        <td>
                                            <a class="btn btn-info btn-sm"
                                                href="{{ route('edit-question', ['id' => $question->id]) }}"><i
                                                    class="fas fa-edit"></i></a>
                                            <button type="button" data-id="{{ $question->id }}" class="btn btn-danger btn-sm remove"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var questionCount = 1;
            $('#addQuestionBtn').click(function() {
                var questionHtml = `
                    <div class="card mb-4">
                        <div class="card-header">Question ${questionCount}</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="question_${questionCount}">Question</label>
                                <input type="text" class="form-control" id="question_${questionCount}" name="questions[${questionCount}][question]">
                            </div>
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label for="option_a_${questionCount}">Option A</label>
                                    <input type="text" class="form-control" id="option_a_${questionCount}" name="questions[${questionCount}][option_a]">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="option_b_${questionCount}">Option B</label>
                                    <input type="text" class="form-control" id="option_b_${questionCount}" name="questions[${questionCount}][option_b]">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="option_c_${questionCount}">Option C</label>
                                    <input type="text" class="form-control" id="option_c_${questionCount}" name="questions[${questionCount}][option_c]">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="option_d_${questionCount}">Option D</label>
                                    <input type="text" class="form-control" id="option_d_${questionCount}" name="questions[${questionCount}][option_d]">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="option_answer_${questionCount}">Answer Key</label>
                                    <input type="text" class="form-control" id="option_answer_${questionCount}" name="questions[${questionCount}][answer_key]">
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('#questionsContainer').append(questionHtml);
                questionCount++;
            });
        });
        $('.edit').on('click', function() {
            var questionId = $(this).data('question-id');
            var row = $(this).closest('tr');
            $('#editQuestionId').val(questionId);
            $('#editQuestion').val(row.find('td:eq(1)').text());
            $('#editOpt1').val(row.find('td:eq(2)').text());
            $('#editOpt2').val(row.find('td:eq(3)').text());
            $('#editOpt3').val(row.find('td:eq(4)').text());
            $('#editOpt4').val(row.find('td:eq(5)').text());
            $('#editAnswerKey').val(row.find('td:eq(6)').text());
            $('#editQuestionModal').modal('show');
        });
        $('.remove').on('click', function() {
            var DataId = $(this).data('id')
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('teacher.delete_question') }}',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: DataId
                        },
                        success: function(response) {
                            console.log(response)
                            if (response.success) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message,
                                    icon: "success"
                                });
                                $('button[data-id="' + DataId + '"]').closest('tr').remove();
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            Swal.fire({
                                title: "Error!",
                                text: "There was an error deleting the question.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        })
    </script>
@endsection
