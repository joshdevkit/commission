@extends('teacher.master')
@section('teacher')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<div class="page-content">
    <div class="container-fluid">
         <!-- start page title -->
         <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Everyone in {{$course->course_name}}</h4>
                    <div class="page-title-right d-flex">
                        <button type="button" class="btn btn-success d-flex align-items-center waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".add-people-modal"><i class="ri-user-add-fill"></i>&nbsp;Add People</button>
                        <a href="{{route('teacher.manage.course',$course->course_code)}}" class="ms-2 btn btn-info d-flex align-items-center"><i class="ri-arrow-go-back-fill"></i>&nbsp;Back</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- end page title -->
        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h4 class="card-title">People in {{$course->course_name}}: {{count($users)}}</h4>
                                        
        
                                        <div id="datatable-buttons_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                  
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" role="grid" aria-describedby="datatable-buttons_info">
                                            <thead>
                                            <tr role="row">
                                                <th>Name</th>    
                                                <th>Email</th>    
                                                <th>Student Number</th>    
                                                <th>Address</th>    
                                                <th>Role</th>    
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                            @foreach($users as $key => $user)
                                            <tr class="odd">
                                                
                                                <td>{{$user->fname . ' ' . $user->lname}}</td>
                                                <td>{{$user->email}}</td>
                                                <td>
                                                    @if($user->role === 'student')
                                                        {{$user->student->student_number}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($user->address)
                                                        {{$user->address}}
                                                    @else
                                                        N/A
                                                    @endif
                                                    </td>
                                                <td>{{$user->role}}</td>
                                                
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
    </div>
</div>





<div class="modal fade add-people-modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Add People</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                            <div id="datatable-buttons_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                  
                  <div class="row">
                      <div class="col-sm-12">
                          <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" role="grid" aria-describedby="datatable-buttons_info">
                  <thead>
                  <tr role="row">   
                      <th>Email</th>     
                      <th>Action</th>    
                  </tr>
                  </thead>


                  <tbody>
                  @foreach($usersNotInCourse as $key => $user)
                  <tr class="odd">
                      
                      <td>{{$user->email}}</td>
                      <td>
                        <button type="button" class="btn btn-success add-user-to-course" data-email="{{$user->email}}">Add</button>
                      </td>
                  </tr>
                  @endforeach
                  </tbody>
              </table>
          </div>
      </div>
      </div>
                                                            </div>
                                                            <form method="post" action="{{route('teacher.course.people.store',$course->course_code)}}">
                                                                @csrf
                                                                    <input type="hidden" id="added-emails" name="added_emails">
                                                                <div class="container-fluid border-top p-3 d-flex">
                                                                    
                                                                    <div class="col-9 overflow-auto emails-added">
                                                                    </div>
                                                                    <div class="col-3 ">
                                                                        <button type="submit" class="btn btn-success float-end">Submit</button>
                                                                    </div>
                                                                
                                                                </div>
                                                            </form>
                                                        </div><!-- /.modal-content -->
                                                    </div><!-- /.modal-dialog -->
                                                </div><!-- /.modal -->

<script>
$(document).ready(function() {
    $(document).on('click', '.ri-close-circle-fill', function() {
        // Remove the parent <span> element
        $(this).parent('span').remove();
        
        // Update the hidden input field with remaining emails
        updateHiddenInput();
    });

    // Adding a user
    $('.add-user-to-course').on('click', function(e) {
        e.preventDefault();
        var userEmail = $(this).data('email');
        
        // Check if the email is already present in the modal footer
        if ($('.emails-added').find('span[data-email="' + userEmail + '"]').length === 0) {
            // Create a new span element with the user's email and close icon
            var span = $('<span>', {
                class: 'me-1',
                'data-email': userEmail
            }).append(userEmail + '&nbsp;<i class="ri-close-circle-fill" style="cursor:pointer"></i>');
            $('.emails-added').append(span);

            // Update the hidden input field with added emails
            updateHiddenInput();
        }
    });

    // Function to update the hidden input field with added emails
    function updateHiddenInput() {
        var addedEmails = $('.emails-added').find('span').map(function() {
            return $(this).data('email');
        }).get().join(',');
        $('#added-emails').val(addedEmails);
    }
});
</script>
@endsection

