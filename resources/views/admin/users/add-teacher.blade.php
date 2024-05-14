@extends('admin.master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
        <div class="container-fluid">
                                <!-- start page title -->
                                <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">Add a teacher</h4>

                                    
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->


        <form method="post" id="myForm" action="{{route('admin.store.teacher')}}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value=""/>     
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        
                        <div class="card-body">
                                        <div class="row">
                                            <div class="col-10 col-md-5">
                                                <label  class="col col-form-label">First Name</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="first_name" value="" placeholder="Enter your first name">
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <label  class="col col-form-label">M.I.</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="m_initial" value="" placeholder="M.I.">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-5">
                                                <label  class="col col-form-label">Last name</label>
                                                <div class="col-sm">
                                                    <input class="form-control" type="text" name="last_name" value="" placeholder="Enter your last name">
                                                </div>
                                            </div>
                                        </div>

       
                                        <div class="row">
                                            <div class="col-4">
                                                <label  class="col col-form-label">Suffix</label>
                                                <select class="form-select" name="suffix" aria-label="Select Suffix">
                                                    <option value="" selected="">N/A</option>
                                                    <option value="Jr.">Jr.</option>
                                                    <option value="Sr.">Sr.</option>
                                                    <option value="II">II</option>
                                                    <option value="III">III</option>
                                                    <option value="IV">IV</option>
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label  class="col col-form-label">Birth Date</label>
                                                <div class="input-group" id="datepicker2">
                                                    <input type="text" name="birth_date" class="form-control" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" data-date-container="#datepicker2" data-provide="datepicker" data-date-autoclose="true" autocomplete="off">

                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 col-md-3">
                                                <label  class="col col-form-label">House No.</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="house_no" value="" placeholder="Your house #" >
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label  class="col col-form-label">Street name</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="street" value="" placeholder="Your street name" >
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label  class="col col-form-label">Barangay</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="brgy" value="" placeholder="Your barangay" >
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label  class="col col-form-label">City</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="city" value="" placeholder="Your city" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col text-danger">
                                                Note: Password will be @ + first name + day of their birthday. (eg. Jose bday: June 11 = @Jose11)    <br/> <br/>
                                                Note: Email will be aa + first letter of first name + last name @gmail.com (eg. John Doe = aajdoe@gmail.com)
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
                first_name: {
                    required : true,
                }, 
                m_initial: {
                    required : true,
                }, 
                last_name: {
                    required : true,
                }, 
                email: {
                    required : true,
                    email : true,
                }, 
                house_no: {
                    required : true,
                },
                street: {
                    required : true,
                },
                brgy: {
                    required : true,
                },
                city: {
                    required : true,
                }, 
                birth_date: {
                    required : true,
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