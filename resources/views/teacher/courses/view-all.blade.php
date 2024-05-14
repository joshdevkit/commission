@extends('teacher.master')
@section('teacher')
<div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">All courses</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Courses</a></li>
                                            <li class="breadcrumb-item active">View all</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        
                        <div class="row">
                            <div class="col-sm-12">
                                @php
                                    // Group courses by quarter
                                    $groupedCourses = $courses->groupBy('quarter');
                                @endphp

                                @foreach($groupedCourses as $quarter => $quarterCourses)
                                    @if($quarter)
                                        <h4 class="my-3">Quarter {{$quarter}}</h4>
                                    @else
                                        <h4 class="my-3">Not assigned courses</h4>
                                    @endif
                                    <div class="row" data-masonry="{&quot;percentPosition&quot;: true }" style="position: relative; height: 1044.48px;">
                                        @foreach($quarterCourses as $course)
                                            <div class="col-sm-6 col-lg-4" style="position: absolute; left: 0%; top: 0px;">
                                                <div class="card">
                                                    @if($course->course_image)
                                                        @if(file_exists(public_path($course->course_image)))
                                                            <img src="{{ asset($course->course_image) }}" alt="Course Image">
                                                        @endif
                                                    @endif
                                                    <div class="card-body">
                                                        <div>
                                                            <h5 class="card-title">{{$course->course_name}}</h5>          
                                                            <p class="card-text"><strong>Course Code: </strong>{{$course->course_code}}</p>
                                                        </div>
                                                        
                                                        <a href="{{route('teacher.manage.course',$course->course_code)}}" class="btn btn-sm btn-info waves-effect waves-light mt-2">
                                                            <i class="ri-settings-2-fill align-middle me-2"></i> Manage
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- end row -->
        
                        
                    </div> <!-- container-fluid -->
                </div>
@endsection