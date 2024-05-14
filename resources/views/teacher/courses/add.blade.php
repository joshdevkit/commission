@extends('teacher.master')
@section('teacher')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<div class="page-content">
<form id="myForm">
            @csrf 
        <div class="container-fluid">
                                <!-- start page title -->
                                <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">Add a course</h4>
                                    <div class="page-title-right">
                                        <button type="submit" class="btn btn-success">Save & Proceed</button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->


       
            <div class="row">
                <div class="col-md-4">
                    
                <div class="card">
                        
                        <div class="card-body">
                 
                                        <div class="row">
                                            <div class="col-12 col-md-6 validate">
                                                <label  class="col col-form-label">Course Name</label>
                                                <div class="col">
                                                    <input class="form-control" type="text" name="course_name" placeholder="Enter course name" >
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 validate">
                                                <label  class="col col-form-label">Course Code</label>
                                                <div class="col-sm">
                                                    <input class="form-control" type="text" name="course_code" placeholder="Enter course code" >
                                                </div>
                                            </div>
                                        </div>
                        </div>
                    </div>
                    <div class="card">
                        <img id="showImage" class="card-img-top img-fluid" src="{{asset('uploads/no-image.png')}}" alt="">
                     
                            <div class="card-body d-flex flex-column align-items-center">
                            
                                    <label for="customFile" class="btn btn-info btn-rounded waves-effect waves-light">Upload Photo</label>
                                    <input type="file" name="file" id="customFile" accept="image/jpeg, image/jpg, image/png, image/webp" style="display:none">
                            </div>
                    </div>
                    
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                        <h4>Modules</h4>
                            <div id="module-container">
                                <div class="module-case p-2 border-bottom">
                                    <div class="module-box d-flex justify-content-space-between">
                                        <input class="form-control module-title" type="text" name="module_title[]" value="" placeholder="Enter module title" >
                                        <div class="ms-2 btn-group " role="group">
                                                <button id="btnGroupVerticalDrop1" type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ri-add-circle-fill"></i> <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1" style="">
                                                    <a class="dropdown-item add-lesson" href="javascript: void(0);">Add Lesson</a>
                                                    <a class="dropdown-item add-assignment" href="javascript: void(0);">Add Assignment</a>
                                                    <a class="dropdown-item add-quiz" href="javascript: void(0);">Add Quiz</a>
                                                </div>
                                        </div>

                                        <button type="button" class="ms-2 btn delete-module btn-danger waves-effect waves-light d-flex justify-content-center">
                                            <i class="ri-delete-bin-fill"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                            <div class="d-grid p-2">
                                <button type="button" id="add-module" class="btn btn-sm btn-primary btn-lg waves-effect waves-light d-flex align-items-center justify-content-center"><i class="ri-add-fill"></i> Add Module</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        </form>
    </div>

<script type="text/javascript">
    // Replacing the photo inside #showImage
$(document).ready(function(){
    $('#customFile').change(function(e){
        var reader = new FileReader();
        reader.onload = function(e){
            $('#showImage').attr('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files['0']);
    })
});
</script>

    <script>
$(document).ready(function(){
    // Add Lesson button click event
    $(document).on("click", ".add-lesson", function(){
        createNewContent($(this), "lesson");
    });

    // Add Assignment button click event
    $(document).on("click", ".add-assignment", function(){
        createNewContent($(this), "assignment");
    });

    // Add Quiz button click event
    $(document).on("click", ".add-quiz", function(){
        createNewContent($(this), "quiz");
    });

    // Function to create new content (lesson, assignment, or quiz)
    function createNewContent(button, contentType) {
        var newContentDiv = $("<div class='px-2 pt-2 d-flex justify-content-space-between'></div>");
        var inputPlaceholder = "Enter " + contentType + " title";
        var inputName = contentType + "_title[]";

        // Add input element
        var inputElement = $("<input class='form-control' type='text' name='" + inputName + "' value='' placeholder='" + inputPlaceholder + "'>");
        newContentDiv.append(inputElement);

        // Add delete button
        var deleteButton = $("<button type='button' class='ms-2 btn delete-content btn-danger waves-effect waves-light d-flex justify-content-center'><i class='ri-delete-bin-fill'></i></button>");
        newContentDiv.append(deleteButton);

        // Insert the new content div after the module-box of the current module
        button.closest('.module-case').append(newContentDiv);
    }

    // Function to create a new module
    function createNewModule() {
        var newModule = $(
            `<div class="module-case p-2 border-bottom">
                <div class="mt-2 d-flex justify-content-space-between module-box">
                    <input class="form-control module-title" type="text" name="module_title" value="" placeholder="Enter module title">
                    <div class="ms-2 btn-group " role="group">
                        <button id="btnGroupVerticalDrop1" type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ri-add-circle-fill"></i> <i class="mdi mdi-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1" style="">
                            <a class="dropdown-item add-lesson" href="javascript: void(0);">Add Lesson</a>
                            <a class="dropdown-item add-assignment" href="javascript: void(0);">Add Assignment</a>
                            <a class="dropdown-item add-quiz" href="javascript: void(0);">Add Quiz</a>
                        </div>
                    </div>
                    <button type="button" class="ms-2 btn delete-module btn-danger waves-effect waves-light d-flex justify-content-center">
                        <i class="ri-delete-bin-fill"></i>
                    </button>
                </div>
            </div>`
        );

        // Append the new module inside the module-container div
        $("#module-container").append(newModule);
    }

    // Attach click event handler to the "Add Module" button
    $("#add-module").click(function(){
        createNewModule();
    });

    // Attach click event handler to dynamically created delete buttons
    $(document).on("click", ".delete-content", function(){
        $(this).closest('.px-2.pt-2').remove();
    });

    // Attach click event handler to dynamically created delete module buttons
    $(document).on("click", ".delete-module", function(){
        $(this).closest('.module-case').remove();
    });



    



    // Submit form event
    $("#myForm").submit(function(event) {
    event.preventDefault(); // Prevent the default form submission behavior

    var moduleData = []; // Array to store module data

    // Loop through each module and gather the titles of lessons, assignments, and quizzes
    $(".module-case").each(function(index) {
        var moduleTitle = $(this).find(".module-title").val(); // Get the module title

        var lessons = [];
        var assignments = [];
        var quizzes = [];

        // Gather lesson titles
        $(this).find("input[name='lesson_title[]']").each(function() {
            lessons.push($(this).val());
        });

        // Gather assignment titles
        $(this).find("input[name='assignment_title[]']").each(function() {
            assignments.push($(this).val());
        });

        // Gather quiz titles
        $(this).find("input[name='quiz_title[]']").each(function() {
            quizzes.push($(this).val());
        });

        // Create an object with module title and associated titles
        var moduleObj = {
            module_title: moduleTitle,
            lessons: lessons,
            assignments: assignments,
            quizzes: quizzes
        };

        // Add the module object to the module data array
        moduleData.push(moduleObj);
    });
    var courseCode = $("input[name='course_code']").val();
    var formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}'); // Add CSRF token
    formData.append('course_name', $("input[name='course_name']").val());
    formData.append('course_code', courseCode);
    formData.append('module_data', JSON.stringify(moduleData));
    formData.append('photo', $('#customFile')[0].files[0]);
    $.ajax({
        url: '{{ route("teacher.store.course") }}',
        type: 'POST',
        data: formData,
        contentType: false, // Set contentType to false for multipart/form-data
        processData: false, // Set processData to false so jQuery doesn't process the data
        success: function(response) {
            console.log(response);
            window.location.href = '{{ url("/teacher/courses/manage") }}/'+courseCode;
        },
        error: function(xhr, status, error) {
            var response = xhr.responseJSON;
            if (response && response.notification && response.notification.message) {
                toastr.error(response.notification.message);
            } else {
                toastr.error('An error occurred while processing your request. Please try again later.');
            }
        }
    });


    console.log(JSON.stringify(moduleData));

});
    
});


</script>

<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                course_name: {
                    required : true,
                }, 
                course_code: {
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