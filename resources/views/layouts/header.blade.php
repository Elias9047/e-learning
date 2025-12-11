<head>
    <meta charset="utf-8">
    <title>e-learning</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ $site_setting->fav_icon}}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{asset('frontEnd/front-assets/')}}/lib/animate/animate.min.css" rel="stylesheet">
    <link href="{{asset('frontEnd/front-assets/')}}/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('frontEnd/front-assets/')}}/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{asset('frontEnd/front-assets/')}}/css/style.css" rel="stylesheet">
</head>



    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{ url('/')}}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-book me-3"></i>eLEARNING</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ url('/') }}" class="nav-item nav-link active">Home</a>
                <a href="{{ route('about.us')}}" class="nav-item nav-link">About</a>
                <a href="{{ route('home')}}/#course" class="nav-item nav-link">Courses</a>
                <a href="{{ route('all.services') }}" class="nav-item nav-link">Services</a>
                <a href="{{ route('blogs')}}" class="nav-item nav-link">Blogs</a>
                <a href="{{ route('event') }}" class="nav-item nav-link">Events</a>
                
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('home')}}/#team" class="dropdown-item">Our Team</a>
                        <a href="{{ route('home')}}/#testimonial" class="dropdown-item">Testimonial</a>
                    </div>
                </div>
                <a href="{{ route('contact.us') }}" class="nav-item nav-link">Contact</a>
                 {{-- auth checking --}}
                            @if (!Auth::user())
                                <div class="nav-item ms-4 d-flex align-items-center">
                                    <div class="btn-group" role="group" aria-label="Auth Buttons">
                        
                                        <a class="nav-item nav-link text-warning " href="{{ url('register') }}">
                                            Register
                                        </a>
                                        <a class="nav-item nav-link text-warning " href="{{ url('student-login') }}">
                                            Login
                                        </a>
                                    </div>
                                </div>
                            @else

                            <div class="dropdown nav-item ms-4">
                                <a href="javascript:void(0);" class="text-white nav-item nav-link btn btn-sm btn-primary px-4 btn-sm rounded-pill" data-bs-toggle="dropdown"><i class="fa fa-home me-1"></i><span> My Dashboard<i class="fa fa-caret-down text-white ms-1"></i></span></a>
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
                            </div>
                            @endif
            </div>
        </div>
    </nav>
    <!-- Navbar End -->