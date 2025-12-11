<?php
    $user = Auth::user();
    $settings = DB::table('settings')->first();
    $sitesetting=DB::table('site_settings')->first();

    $url = 'http://localhost/omit_vai/course_mlm_software/public/'
?>
<div id="fb-root"></div>
    <header id="header">
        <section id="topbar">
            <!-- <div class="container"> -->
            <div class="ps-3 pe-3">
                <div class="row">
                    <div class="col-lg-7" style="">
                        <div class="topbar_text">
                            <a data-sal="slide-left" data-sal-delay="200" data-sal-duration="800" data-sal-easing="ease"
                                href="tel:01886650789">
                                <span><img src="{{asset('front/assets/images/')}}/home/call.png" alt="icon" /></span>
                                +88 01886650789</a>
                            <a data-sal="slide-left" data-sal-delay="300" data-sal-duration="800" data-sal-easing="ease"
                                href="mailto:info.aplusitinstitute@gmail.com" class="sal-animate" id="email"><span>
                                    <img src="{{asset('front/assets/images/')}}/home/top-mail.png" alt="icon"></span>
                                    info.aplusitinstitute@gmail.com</a>
                        </div>
                    </div>
                    <div class="col-lg-3 d-flex justify-content-around social-link credential">
                        <div>
                            <a href="{{url('student-login')}}">লগইন</a>
                        </div>
                        <div>
                            <span class="col1"></span>
                        </div>
                        <div>
                            <a href="{{url('register')}}">রেজিস্টার</a>
                        </div>

                        <div>
                            <span class="col2"></span>
                        </div>
                        <div>
                            <a href="{{url('affiliate-plan')}}">এ প্লাস এফিলিয়েট</a>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="copy_social_link" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a target="_blank" href="{{$sitesetting->facebook ?? ''}}"
                                class="social-icon text-primary facebook">
                                <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook-f"
                                    class="svg-inline--fa fa-facebook-f " role="img" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 320 512">
                                    <path fill="currentColor"
                                        d="M279.1 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.4 0 225.4 0c-73.22 0-121.1 44.38-121.1 124.7v70.62H22.89V288h81.39v224h100.2V288z">
                                    </path>
                                </svg>
                            </a>
                            <a target="_blank" href="{{$sitesetting->linkedin ?? ''}}"
                                class="social-icon" style="background-color:#0A66C2!important;color:white!important">
                                <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="linkedin-in"
                                    class="svg-inline--fa fa-linkedin-in " role="img" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M100.3 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.6 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.3 61.9 111.3 142.3V448z">
                                    </path>
                                </svg>
                            </a>
                            <a target="_blank" href="{{$sitesetting->instagram ?? ''}}" class="social-icon"
                                style="background-color:red!important;color:white!important">
                                <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="twitter"
                                    class="svg-inline--fa fa-twitter " role="img" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z">
                                    </path>
                                </svg>
                            </a>
                            <a target="_blank" href="{{$sitesetting->twitter ?? ''}}"
                                class="social-icon"
                                style=" background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);color:white">
                                <svg viewBox="328 355 335 276" xmlns="http://www.w3.org/2000/svg">
                                    <path d="
                                      M 630, 425
                                      A 195, 195 0 0 1 331, 600
                                      A 142, 142 0 0 0 428, 570
                                      A  70,  70 0 0 1 370, 523
                                      A  70,  70 0 0 0 401, 521
                                      A  70,  70 0 0 1 344, 455
                                      A  70,  70 0 0 0 372, 460
                                      A  70,  70 0 0 1 354, 370
                                      A 195, 195 0 0 0 495, 442
                                      A  67,  67 0 0 1 611, 380
                                      A 117, 117 0 0 0 654, 363
                                      A  65,  65 0 0 1 623, 401
                                      A 117, 117 0 0 0 662, 390
                                      A  65,  65 0 0 1 630, 425
                                      Z"
                                      style="fill:#3BA9EE;"/>
                                  </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section style="background-color: #FAF0F0;">
            <!-- <div class="container"> -->
            <div class="ps-3 pe-3">
                <div class="row">
                    <div class="col-md-8">

                    </div>
                    <div class="col-md-4 d-flex justify-content-between pt-4 course-first">
                        <div class="nav-item ms-5" id="browse">
                            <a href="{{url('/')}}" class="btn">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" class="me-2" alt="icon">ব্রাউজ কোর্স </a>
                        </div>
                        <div class="nav-item ms-2">
                            <a href="#" class="btn btn-danger"
                                style="background: linear-gradient(214.38deg, #ff8079 -2.24%, #ff1e1e 59.38%)!important;">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" alt="icon"> জয়েন ফ্রি সেমিনার</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <nav id="navbar" class="d-none d-lg-block  navbar navbar-expand-lg navbar-light"
            style="background-color:#FAF0F0">
            <div class="d-flex ps-3 pe-3">
                <a href="{{ route('home') }}" data-sal="zoom-in" data-sal-delay="300" data-sal-duration="800"
                    data-sal-easing="ease" class="navbar-brand sal-animate d-flex justify-content-center">
                    <img src="{{asset('front/assets/images/')}}/logo.png" style="max-height: 52px" alt="Logo">
                </a>
                <div class="navbar-collapse collapse float-end d-block">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 main_menu">
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="{{url('/')}}" data-rr-ui-event-key="{{url('/')}}"
                                class="nav-link">হোম</a>
                        </li>
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="{{route('about.us')}}" data-rr-ui-event-key="#"
                                class="nav-link">আমাদের সম্পর্কে</a>
                        </li>
                        {{-- <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="#" data-rr-ui-event-key="#"
                                class="nav-link">সকল কোর্স </a>
                        </li> --}}

                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <div class="dropdown">
                                <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                    id="dropdownMenuButton2" aria-expanded="false">
                                    সার্ভিস সমূহ
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="{{ route('all.services') }}">সার্ভিস সমূহ</a></li>
                                    <li><a class="dropdown-item" href="{{ route('domain') }}">ডোমেইন</a></li>

                                    <li><a class="dropdown-item" href="{{ route('hosting') }}">হোস্টিং </a></li>

                                </ul>
                            </div>

                        </li>
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <div class="dropdown">
                                <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                    id="dropdownMenuButton2" aria-expanded="false">
                                    স্কীলড
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="#">ফ্রিল্যান্সিং</a></li>

                                </ul>
                            </div>

                        </li>
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="{{ route('blogs') }}"
                                data-rr-ui-event-key="#"
                                class="nav-link">ব্লগ </a>
                        </li>

                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <div class="dropdown">
                                <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                    id="dropdownMenuButton2" aria-expanded="false">
                                    ফ্রি কোর্স
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="#">ফ্রিল্যান্সিং</a></li>

                                </ul>
                            </div>

                        </li>
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="#"
                                data-rr-ui-event-key="#"
                                class="nav-link">যোগাযোগ</a>
                        </li>
                        <div class="nav-item" id="browse" class="course-second" hidden>
                            <a href="#" class="btn">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" class="me-2" alt="icon">ব্রাউজ কোর্স </a>
                        </div>
                        <div class="nav-item ms-2" class="course-second" hidden>
                            <a href="#" class="btn btn-danger">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" alt="icon">জয়েন ফ্রি সেমিনার</a>
                        </div>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- OffCanvas Menu Start-->
        <div class="sm_menu d-lg-none">
            <div class="offcanvas_menu">
                <div class="bars">
                    <a class="btn" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                        aria-controls="offcanvasExample">
                        <img src="{{asset('front/assets/images/')}}/home/toggole_menu.png" alt="icon">
                    </a>
                </div>
                <div class="logo">
                    <a href="index.html">
                        <img src="{{asset('front/assets/images/')}}/logo.png" alt="Logo">
                    </a>
                </div>
            </div>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample"
                aria-labelledby="offcanvasExampleLabel"
                style="background: url({{asset('front/assets/images/')}}/home/offCanvasBg.png) no-repeat center; background-size: cover;">
                <div class="offcanvas-body">
                    <div class="offcanvas-header justify-content-end">
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <ul
                        class="justify-content-center flex-column text-center ms-auto mb-2 mb-lg-0 main_menu navbar-nav">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" data-rr-ui-event-key="https://www.creativeitinstitute.com"
                                class="nav-link">হোম</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('about.us')}}" data-rr-ui-event-key="{{url('/')}}"
                                class="nav-link">আমাদের সম্পর্কে</a>
                        </li>
                        {{-- <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <a href="#" data-rr-ui-event-key="#"
                                class="nav-link">সকল কোর্স </a>
                        </li> --}}

                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                        data-sal-duration="800" data-sal-easing="ease">
                        <div class="dropdown">
                            <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                id="dropdownMenuButton2" aria-expanded="false">
                                সার্ভিস সমূহ
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                <li><a class="dropdown-item" href="{{ route('all.services') }}">সার্ভিস সমূহ</a></li>
                                <li><a class="dropdown-item" href="{{ route('domain') }}">ডোমেইন</a></li>

                                <li><a class="dropdown-item" href="{{ route('hosting') }}">হোস্টিং </a></li>

                            </ul>
                        </div>

                    </li>

                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <div class="dropdown">
                                <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                    id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                    স্কীলড
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="#">ফ্রিল্যান্সিং</a></li>

                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('blogs') }}"
                                data-rr-ui-event-key="#"
                                class="nav-link">ব্লগ</a>
                        </li>
                        <li class="nav-item sal-animate" data-sal="slide-right" data-sal-delay="300"
                            data-sal-duration="800" data-sal-easing="ease">
                            <div class="dropdown">
                                <button class="btn text-dark dropdown-toggle" style="font-weight:600" type="button"
                                    id="dropdownMenuButton2" aria-expanded="false">
                                    ফ্রি কোর্স
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item" href="#">ফ্রিল্যান্সিং</a></li>

                                </ul>
                            </div>

                        </li>
                        <li class="nav-item">
                            <a href="#"
                                data-rr-ui-event-key="#"
                                class="nav-link">যোগাযোগ</a>
                        </li>
                        <div class="navbar_btn text-center nav-item">
                            <a href="#" class="text-light p-2">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" alt="icon">ব্রাউজ কোর্স <i
                                    class="fa fa-angle-down ps-2"></i></a>
                        </div>
                        <div class="navbar_btn text-center nav-item mt-3">
                            <a href="#" class="text-light p-2">
                                <img src="{{asset('frontend/assets/images/')}}/home/Button-book.png" alt="icon">জয়েন ফ্রি সেমিনার<i
                                    class="fa fa-angle-down ps-2"></i></a>
                        </div>
                        <div class="navbar_btn text-center nav-item mt-3">
                            <a href="{{url('student-login')}}" class="text-light p-2">
                                লগইন</a>
                        </div>
                        <div class="navbar_btn text-center nav-item mt-3">
                            <a href="{{url('register')}}" class="text-light p-2">
                                রেজিস্টার</a>
                        </div>
                        <div class="navbar_btn text-center nav-item mt-3">
                            <a href="{{url('affiliate-plan')}}" class="text-light p-2">
                                এ প্লাস এফিলিয়েট</a>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
        <!-- OffCanvas Menu End-->
    </header>
