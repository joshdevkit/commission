<div class="vertical-menu">
            <div data-simplebar class="h-100">
                <!--- Sidemenu -->
                <div id="sidebar-menu" class="mm-active">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled mm-show" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="{{route('teacher.dashboard')}}" class="waves-effect">
                                    <i class="ri-dashboard-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>            
                            <li class="menu-title">Courses</li>       
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="mdi mdi-book-outline"></i>
                                    <span>Courses</span>
                                </a>
                                <ul class="sub-menu mm-collapse" aria-expanded="false">
                                    <li><a href="{{route('teacher.view.courses')}}"><i class="mdi mdi-book-information-variant"></i> View all courses</a></li>
                                    <li><a href="{{route('teacher.add.course')}}"><i class="mdi mdi-book-plus-outline"></i> Add course</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{route('teacher.view.students')}}" class="waves-effect">
                                    <i class="fas fa-user-friends"></i>
                                    <span>Students</span>
                                </a>
                            </li> 
                        </ul>
                    </div>
                <!-- Sidebar -->
            </div>
        </div>