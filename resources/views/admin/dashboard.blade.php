@extends('admin.master')
@section('admin')

<div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-end">
                        
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item">Dashboard</li>
                                </ol>
                            </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Students</p>
                                                <h4 class="mb-2">{{count($students)}}</h4>
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="fas fa-user-friends font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                            
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Teachers</p>
                                                <h4 class="mb-2">{{count($teachers)}}</h4>
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-success rounded-3">
                                                    <i class="fas fa-user-tie font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                              
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-truncate font-size-14 mb-2">Total Courses</p>
                                                <h4 class="mb-2">{{count($courses)}}</h4>
                                            </div>
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="fas fa-book-open font-size-24"></i>  
                                                </span>
                                            </div>
                                        </div>                                              
                                    </div><!-- end cardbody -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card">
                                    <div class="card-body pb-0">
                                        <h4 class="card-title mb-4">Students Quiz Report</h4>

                                        <div class="text-center pt-3">
                                            <div class="row">
                                                <div class="col-sm-6 mb-3 mb-sm-0">
                                                    <div class="d-inline-flex">
                                                        <h5 class="me-2">25,117</h5>
                                                    </div>
                                                    <p class="text-muted text-truncate mb-0">Finished</p>
                                                </div><!-- end col -->
                                                <div class="col-sm-6 mb-3 mb-sm-0">
                                                    <div class="d-inline-flex">
                                                        <h5 class="me-2">34,856</h5>
                                                    </div>
                                                    <p class="text-muted text-truncate mb-0">Unfinished</p>
                                                </div><!-- end col -->
                                            </div><!-- end row -->
                                        </div>
                                    </div>
                                    <div class="card-body py-0 px-2">
                                        <div id="area_chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div><!-- end card -->
                            </div>
                            <div class="col-xl-6">
                                <div class="card">
                                    <div class="card-body">
    
                                        <h4 class="card-title mb-4">Latest Courses</h4>
    
                                        <div class="table-responsive">
                                            <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Course Name</th>
                                                        <th>Course Code</th>
                                                        <th>Status</th>
                                                        <th>Date Created</th>
                                                    </tr>
                                                </thead><!-- end thead -->
                                                <tbody>
                                                    @foreach($courses->take(5) as $course)
                                                        <tr>
                                                            <td><h6 class="mb-0">{{$course->course_name}}</h6></td>
                                                            <td>{{$course->course_code}}</td>
                                                            <td>
                                                                <div class="font-size-13"><i class="ri-checkbox-blank-circle-fill font-size-10 text-success align-middle me-2"></i>Published</div>
                                                            </td>
                                                            <td>
                                                                {{$course->created_at->format('F j, Y')}}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    <!-- end -->
                                                </tbody><!-- end tbody -->
                                            </table> <!-- end table -->
                                        </div>
                                    </div><!-- end card -->
                                </div><!-- end card -->
                            </div>
                        </div>
        </div>
</div>
@endsection