<header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="{{route('admin.dashboard')}}" class="logo">
                            <span class="logo-sm">
                                <img src="{{asset('backend/assets/images/logo.png')}}" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="{{asset('backend/assets/images/logo.png')}}" height="30">
                            </span>
                        </a>
                    </div>
                    <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>



                </div>

                <div class="d-flex">





                    <div class="dropdown d-inline-block user-dropdown">
                        <button type="button" class="btn d-flex justify-content-center align-items-center header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <div class="rounded-circle header-profile-user d-flex align-items-center justify-content-center">{{ substr(Auth::user()->fname, 0, 1) }}</div>
                            <span class="d-none d-xl-inline-block ms-1">{{Auth::user()->fname}}</span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{route('admin.change.password')}}"><i class="ri-lock-2-line align-middle me-1"></i> Change Password</a>
                            <div class="dropdown-divider"></div>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button class="dropdown-item text-danger"><i
                                        class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout</button>
                            </form>
                        </div>
                    </div>


                </div>
            </div>
        </header>