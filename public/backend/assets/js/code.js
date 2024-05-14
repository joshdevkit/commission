
$(function(){
    $(document).on('click','#delete-module',function(e){
        e.preventDefault();
        var link = $(this).attr("data-module-href");
        var token = $(this).attr("data-token");
        var $this = $(this);

  
                  Swal.fire({
                    title: 'Are you sure?',
                    text: "Delete this module?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                  }).then((result) => {
                    if (result.isConfirmed) {


                      $.ajax({
                        url: link,
                        type: 'GET',
                        dataType: 'json',
                        data: {
                          _token: token,
                        },
                        success: function(response) {
                            console.log(response.message);
                            $this.closest('.module-case').remove();
                            Swal.fire(
                              'Deleted!',
                              'Module has been deleted.',
                              'success'
                            )
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            
                            
                            Swal.fire(
                              'Oops...',
                              'Something went wrong! Try again later.',
                              'error'
                            )
                        }
                    });

                      
                    }
                  }) 


    });
});

$(function(){
    $(document).on('click','#delete-course',function(e){
        e.preventDefault();
        var link = $(this).attr("href");
                  Swal.fire({
                    title: 'Are you sure?',
                    text: "Delete this course?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href = link
                      Swal.fire(
                        'Deleted!',
                        'Course has been deleted.',
                        'success'
                      )
                    }
                  }) 


    });
});
$(function(){
    $(document).on('click','#remove-user-course',function(e){
        e.preventDefault();
        var link = $(this).attr("href");
                  Swal.fire({
                    title: 'Are you sure?',
                    text: "Remove user from this course?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, remove it!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      window.location.href = link
                      Swal.fire(
                        'Removed!',
                        'User has been removed.',
                        'success'
                      )
                    }
                  }) 


    });
});