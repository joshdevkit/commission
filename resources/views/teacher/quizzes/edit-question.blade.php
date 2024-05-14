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

            <div class="card">
                <div class="card-header">
                    <h4>Edit Question</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.update.quizes') }}" method="POST">
                        @csrf
                        @method("POST")
                        <div class="form-group mb-3">
                            <label>Question</label>
                            <textarea name="question" id="" rows="5" class="form-control">{{ $questionData->question }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Option A</label>
                                    <input type="text" name="opt1" value="{{ $questionData->opt1 }}" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label>Option B</label>
                                    <input type="text" name="opt2" value="{{ $questionData->opt2 }}" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label>Option C</label>
                                    <input type="text" name="opt3" value="{{ $questionData->opt3 }}" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label>Option D</label>
                                    <input type="text" name="opt4" value="{{ $questionData->opt4 }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label>Answer Key</label>
                                    <input type="text" name="answer_key" value="{{ $questionData->answer_key }}" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="question_id" value="{{ $questionData->id }}">
                            <button type="submit" class="btn btn-primary float-end">Update Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
