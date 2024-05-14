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
                                    <li class="breadcrumb-item"><a href="{{route('teacher.manage.course',$course->course_code)}}">{{$course->course_name}}</a></li>
                                    <li class="breadcrumb-item active">Assignment</li>
                                    <li class="breadcrumb-item active">{{$assignment->assignment_title}}</li>
                                </ol>
                            </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h2 class="mb-sm-0">{{$assignment->assignment_title}}</h2>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-md-10">
                    @if($assignment->assignment_content)
                    <div class="p-3 bg-white">
                        {!! $assignment->assignment_content !!}
                    </div>
                    @endif
                </div>
            </div>
        </div>
</div>
@endsection
