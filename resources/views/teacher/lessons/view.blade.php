@extends('teacher.master')
@section('teacher')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-end">

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('teacher.manage.course', $course->course_code) }}">{{ $course->course_name }}</a>
                                </li>
                                <li class="breadcrumb-item active">Lesson</li>
                                <li class="breadcrumb-item active">{{ $lesson->lesson_title }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h2 class="mb-sm-0">{{ $lesson->lesson_title }}</h2>
                        {{-- <a href="{{route('teacher.edit.lesson', $lesson->id)}}" class="btn btn-info">Edit</a> --}}
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            Add Lesson / PDF
                        </button>
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Attach File</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('teacher.add.lesson-module') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group">
                                                <label>Select PDF File</label>
                                                <input type="file" name="attachment" accept="application/pdf"
                                                    class="form-control">
                                            </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Upload</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- end page title -->
            <div class="row">
                <div class="col-md-10">
                    @if ($lesson->lesson_content)
                        <div class="p-3 bg-white">
                            {!! $lesson->lesson_content !!}
                        </div>
                    @endif
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-body">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Filename</th>
                                {{-- <th>Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lesson_files as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>
                                        <a href="#" data-bs-toggle="modal"
                                            data-bs-target="#pdfModal{{ $row->id }}">
                                            <i class="fas fa-file-pdf"></i>
                                            {{ $row->attachment }}
                                        </a>

                                        <div class="modal fade" id="pdfModal{{ $row->id }}" tabindex="-1"
                                            aria-labelledby="pdfModalLabel{{ $row->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="pdfModalLabel{{ $row->id }}">PDF
                                                            Preview</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <embed src="{{ asset('storage/' . $row->attachment) }}"
                                                            type="application/pdf" width="100%" height="600px" />
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    {{-- <td>

                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>


                </div>
            </div>
        </div>
    </div>
@endsection
