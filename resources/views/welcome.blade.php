<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Welcome | Blaze Learning</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('backend/assets/images/logo.png')}}">

        <!-- Bootstrap Css -->
        <link href="{{asset('backend/assets/css/bootstrap.min.css')}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{asset('backend/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{asset('backend/assets/css/app.min.css')}}" id="app-style" rel="stylesheet" type="text/css" />

    </head>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    
    <body class="auth-body-bg">
        <div class="bg-overlay"></div>
        <div class="ms-5 position-relative" style="height:100vh">
            <div class="d-flex justify-content-center align-items-center h-100 " style="max-width: 460px;">
                <div class="p-3">
                    <h1 class="text-white mb-2"><b>Blaze Learning</b></h1>
                    <h3 class="text-white mb-3">Fostering growth, igniting curiosity, and inspiring minds.</h3>
                    @if(auth()->check())
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ url('/admin/dashboard') }}" class="btn btn-info w-100">Go to Admin Dashboard</a>
                        @elseif(auth()->user()->role == 'teacher')
                            <a href="{{ url('/teacher/dashboard') }}" class="btn btn-info w-100">Go to Teacher Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-info w-100">Sign in</a>
                    @endif

                </div>

            </div>
        </div>
        <!-- end -->

        <!-- JAVASCRIPT -->
        <script src="{{asset('backend/assets/libs/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('backend/assets/libs/metismenu/metisMenu.min.js')}}"></script>
        <script src="{{asset('backend/assets/libs/simplebar/simplebar.min.js')}}"></script>
        <script src="{{asset('backend/assets/libs/node-waves/waves.min.js')}}"></script>

        <script src="{{asset('backend/assets/js/app.js')}}"></script>

    </body>
</html>
