@extends('admin.master')
@section('admin')
<div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">View all {{$user_role}}</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">{{$user_role}}</a></li>
                                            <li class="breadcrumb-item active">View all</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h4 class="card-title">Total {{$user_role}}: {{count($users)}}</h4>
                                        
        
                                        <div id="datatable-buttons_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                  
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" role="grid" aria-describedby="datatable-buttons_info">
                                            <thead>
                                            <tr role="row">
                                                <th>Name</th>    
                                                <th>Email</th>    
                                                @if($user_role == 'student')
                                                <th>Student Number</th>    
                                                @endif
                                                <th>Birth Date</th>    
                                                <th>Address</th>    
                                                <th>Action</th>    
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                            @foreach($users as $key => $user)
                                            <tr class="odd">
                                                
                                                <td>{{$user->fname.' '.$user->m_initial . ' ' . $user->lname.' '.($user->suffix)}}</td>
                                                <td>{{$user->email}}</td>
                                                @if($user->role == 'student')
                                                    <td>
                                                        {{$user->student->student_number}}
                                                    </td>
                                                @endif
                                                <td>
                                                    {{ $user->birth_date }}
                                                </td>
                                                <td>
                                                    {{$user->house_no.' '.$user->street.' '.$user->brgy.' '.$user->city}}
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-secondary rounded-circle dropdown-toggle" style="" data-bs-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-dots-horizontal"></i> </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="{{route('admin.edit.user',$user->id)}}">
                                                                @if($user->role == 'teacher')
                                                                <i class="me-2 ri-eye-line"></i>View
                                                                @else
                                                                <i class="me-2 ri-edit-2-line"></i>Edit
                                                                @endif
                                                            </a>
                                                            <a class="dropdown-item" id="delete_user" href="{{route('admin.delete.user',$user->id)}}"><i class="me-2 fas fa-trash-alt"></i>Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                
                                            </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->
        
                        
                    </div> <!-- container-fluid -->
                </div>
@endsection