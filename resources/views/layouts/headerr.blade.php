 <header>
        <!-- top-info start  -->
        <div class="top-info d-none p-1">
            <div class="container">
                <div class="top-info-wrap d-flex justify-content-between">
                    <div class="scroll-container">
                        <p class="scroll-text">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Atque sequi eveniet porro maxime doloribus impedit nesciunt ad repellendus ut itaque commodi voluptas, quaerat rerum architecto! Id facilis tenetur voluptatem quia ratione, similique doloremque! Exercitationem quasi pariatur laboriosam tenetur aliquam sequi? Non cumque reiciendis consequuntur omnis iste dolorem temporibus cupiditate fugit.</p>
                    </div>

                    <div class="contact">
                        <i class="fa-brands fa-whatsapp me-1"></i> +880 1717 XXX XXX
                    </div>
                </div>
            </div>
        </div>

        <!-- main nav start  -->
        <nav class="navbar navbar-expand-lg bg-white fixed-top">
            <div class="container ">
                <a class="navbar-brand fw-semibold" href="{{ route('home')}}">
                    <img src="{{ asset($site_setting->logo ?? '') }}" alt="Logo" height="90" width="auto">
                    {{-- <span class="text-secondary">GoLearn</span>Bangladesh --}}
                </a>

                <!-- search-form  -->
                <!-- <form class="search-form flex-grow-1" role="search">
                    <div class="input-group">
                        <input type="search" class="form-control bg-ligh" placeholder="Search your university" aria-label="Search">
                        <button class="input-group-text search-btn" id="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form> -->

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body">



                        <ul class="navbar-nav justify-content-end flex-grow-1">
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('home')}}/#course">Courses</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('all.services') }}">Service</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('event') }}">Event</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('blogs')}}">Blogs</a>
                            </li>

                              <li class="nav-item">
                                <a class="nav-link" href="{{ route('realstate')}}">Real Estate</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link " aria-current="page" href="{{ route('about.us')}}">About</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('contact.us') }}">Contact</a>
                            </li>
                        {{-- auth checking --}}
                            @if (!Auth::user())
                                <li class="nav-item ms-4 d-flex align-items-center">
                                    <div class="btn-group" role="group" aria-label="Auth Buttons">
                                        <a class="btn btn-primary px-4 btn-sm rounded-start-pill" href="{{ url('register') }}">
                                            Register
                                        </a>
                                        <a class="btn btn-secondary px-4 btn-sm rounded-end-pill" href="{{ url('student-login') }}">
                                            Login
                                        </a>
                                    </div>
                                </li>
                            @else

                            <li class="dropdown nav-item ms-4">
                                <a href="javascript:void(0);" class="text-white nav-link btn btn-primary px-4 btn-sm rounded-pill" data-bs-toggle="dropdown"><i class="fa fa-home me-1"></i><span> My Dashboard<i class="fa fa-caret-down text-white ms-1"></i></span></a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                @php
                                    $auth=Auth::user();
                                    $check=DB::table('users')->where('id',$auth->id)->first();
                                @endphp
                                @if($check->role_id ==2)
                                <a href="{{route('student.dashboard')}}" class="dropdown-item" >
                                    <i class="fa-solid fa-user"></i> My Profile
                                </a>
                                @elseif($check->role_id ==1)
                                <a href="{{route('admin.dashboard')}}" class="dropdown-item" >
                                    <i class="dropdown-icon icon icon-user"></i> My Profile
                                </a>
                                @else
                                <a href="{{route('teacher.dashboard')}}" class="dropdown-item" >
                                    <i class="dropdown-icon icon icon-user"></i> My Profile
                                </a>
                                @endif



                                </div>
                            </li>
                            @endif
                        </ul>

                    </div>
                </div>
            </div>
        </nav>



        <!-- main nav end -->


    </header>
