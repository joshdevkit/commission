<div class="vertical-menu">

            <div data-simplebar class="h-100">
                <!--- Sidemenu -->
                <div id="sidebar-menu" class="mm-active">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled mm-show" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="{{route('admin.dashboard')}}" class="waves-effect">
                                    <i class="ri-dashboard-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>  
                            <li class="menu-title">Users</li>      
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-user-friends"></i>
                                    <span>Teachers</span>
                                </a>
                                <ul class="sub-menu mm-collapse" aria-expanded="false">
                                    <li><a href="{{route('admin.view.users','teacher')}}"><i class="ri-user-line"></i> View all teachers</a></li>
                                    <li><a href="{{route('admin.add.teacher')}}"><i class="ri-user-add-line"></i> Add a teacher</a></li>
                                </ul>
                            </li>     
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Students</span>
                                </a>
                                <ul class="sub-menu mm-collapse" aria-expanded="false">
                                    <li><a href="{{route('admin.view.users','student')}}"><i class="ri-user-line"></i> View all students</a></li>
                                    <li><a href="{{route('admin.add.student')}}"><i class="ri-user-add-line"></i> Add a student</a></li>
                                </ul>
                            </li>


                        </ul>
                    </div>
                <!-- Sidebar -->
            </div>
        </div>