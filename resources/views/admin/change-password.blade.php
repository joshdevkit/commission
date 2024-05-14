@extends('admin.master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<div class="page-content">
        <div class="container-fluid">
                                <!-- start page title -->
                                <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">change password</h4>

                                    
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->


        <form method="post" id="myForm" action="{{route('admin.update.user')}}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{$user->id}}"/>     
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        
                        <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 col-md-6 validate">
                                                <label  class="col col-form-label">New Password</label>
                                                <div class="col">
                                                    <input class="form-control" type="password" id="new_password" name="new_password"  placeholder="Enter your new password" >
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 validate">
                                                <label  class="col col-form-label">Confirm Password</label>
                                                <div class="col-sm">
                                                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your new password" >
                                                </div>
                                            </div>
                                        </div>
                            <div class="mt-3">
                            <button type="submit" class="mt-3 btn btn-info btn-rounded waves-effect waves-light">Save Changes</button>
                            </div>
                       
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>



    
<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                new_password: {
                    minlength: {
                        depends: function(element) {
                            return $(element).val().length > 0;
                        },
                        param: 8
                    },
                    equalTo: {
                        depends: function(element) {
                            return $(element).val().length > 0;
                        },
                        param: "#confirm_password"
                    },
                    required: true
                },
                confirm_password: {
                    minlength: {
                        depends: function(element) {
                            return $(element).val().length > 0;
                        },
                        param: 8
                    },
                    equalTo: {
                        depends: function(element) {
                            return $(element).val().length > 0;
                        },
                        param: "#new_password"
                    },
                    required: true
                }, 
            },
            messages :{
                new_password: {
                    equalTo : 'The password confirmation does not match.',
                },
                confirm_password: {
                    equalTo : 'New password and confirm password does not match.',
                },
            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.validate').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
@endsection