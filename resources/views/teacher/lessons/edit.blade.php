@extends('teacher.master')
@section('teacher')

<div class="page-content">
    <form method="post" id="myForm" action="{{route('teacher.update.lesson')}}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{$lesson->id}}">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <div class="col-md-6">
                            <input type="text" name="lesson_title" value="{{$lesson->lesson_title}}" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>




<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                lesson_title: {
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
