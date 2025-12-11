<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>


    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="creator" content="@aplusitinstitute">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- <link href="{{ asset('frontend') }}/assets/css/style.css" rel="stylesheet" /> --}}

    <link
        href="https://fonts.googleapis.com/css?family=Hind+Siliguri:300,400,500,600,700|Source+Sans+Pro:300,400,500,600,700|Roboto:300,400,500,700,900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@100;200;300;400;500;600;700;800;900&amp;family=Noto+Sans:ital,wght@1,600&amp;display=swap"
        rel="stylesheet">
    <link rel="canonical" href="index.html" />
    <title>Professional IT Training Institute in Bangladesh - APlus IT</title>
    <meta name="title" content="Professional IT Training Institute in Bangladesh - APlus IT">
    <meta name="description"
        content="Develop your professional skills through CIT We provide Graphic Design, Digital Marketing, Web Design Development, 3d Animation, etc Call 880 1624 888 444">

    <link rel="icon" href="favicon-32x32.png" type="image/png" alt="APlus Institute | Favicon">
    <link rel="apple-touch-icon" sizes="48x48" href="icons/icon-48x48.html" alt="APlus Institute | Icon 1">
    <link rel="apple-touch-icon" sizes="72x72" href="icons/icon-72x72.html" alt="APlus Institute | Icon 2">
    <link rel="apple-touch-icon" sizes="96x96" href="icons/icon-96x96.html" alt="APlus Institute | Icon 3">
    <link rel="apple-touch-icon" sizes="144x144" href="icons/icon-144x144.html" alt="APlus Institute | Icon 4">
    <link rel="apple-touch-icon" sizes="192x192" href="icons/icon-192x192.html" alt="APlus Institute | Icon 5">
    <link rel="apple-touch-icon" sizes="256x256" href="icons/icon-256x256.html" alt="APlus Institute | Icon 6">
    <link rel="apple-touch-icon" sizes="384x384" href="icons/icon-384x384.html" alt="APlus Institute | Icon 7">
    <link rel="apple-touch-icon" sizes="512x512" href="icons/icon-512x512.html" alt="APlus Institute | Icon 8">

    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/font-awesome.min.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/slick.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/slick-theme.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/venobox.min.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/newstyle.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/style.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/newresponsive.css">
    <link rel="stylesheet" href="{{asset('front/assets/css/')}}/responsive.css">
    @yield('css')
    <link rel="stylesheet" href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">
    <style>
        [wire\:loading],
        [wire\:loading\.delay],
        [wire\:loading\.inline-block],
        [wire\:loading\.inline],
        [wire\:loading\.block],
        [wire\:loading\.flex],
        [wire\:loading\.table],
        [wire\:loading\.grid],
        [wire\:loading\.inline-flex] {
            display: none;
        }

        [wire\:loading\.delay\.shortest],
        [wire\:loading\.delay\.shorter],
        [wire\:loading\.delay\.short],
        [wire\:loading\.delay\.long],
        [wire\:loading\.delay\.longer],
        [wire\:loading\.delay\.longest] {
            display: none;
        }

        [wire\:offline] {
            display: none;
        }

        [wire\:dirty]:not(textarea):not(input):not(select) {
            display: none;
        }

        input:-webkit-autofill,
        select:-webkit-autofill,
        textarea:-webkit-autofill {
            animation-duration: 50000s;
            animation-name: livewireautofill;
        }

        @keyframes livewireautofill {
            from {}
        }
    </style>

</head>

<body>
    @include('layouts.header2')
    @yield('content')
    <?php
    $user = Auth::user();
    $settings = DB::table('settings')->first();
    $sitesetting=DB::table('site_settings')->first();

    $url = 'http://localhost/omit_vai/course_mlm_software/public/'
?>

    <!-- আমাদের শিক্ষার্থীদের মতামত end -->
    <footer>
        <section id="footer">

            <div class="container" style="padding-top:100px">
                <div class="mb-5">
                    <a href="{{url('/')}}" data-sal="zoom-in" data-sal-delay="300" data-sal-duration="800"
                        data-sal-easing="ease" class="navbar-brand sal-animate">
                        <img src="{{asset('front/assets/images/')}}/logo_two.PNG" style="max-height: 52px" alt="Logo">
                    </a>
                </div>
                <div class="row footer-top">
                    <div class="col-md-3 col-sm-12 col-12" data-sal="slide-left" data-sal-delay="500"
                        data-sal-duration="800" data-sal-easing="ease">
                        <div class="footer_item footer_item_1">
                            <h5>যোগাযোগ করুন</h5>
                            <ul class="f">
                                <li>
                                    <div class="footer_icon">
                                        <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                            data-icon="location-dot" class="svg-inline--fa fa-location-dot " role="img"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                            <path fill="currentColor"
                                                d="M168.3 499.2C116.1 435 0 279.4 0 192C0 85.96 85.96 0 192 0C298 0 384 85.96 384 192C384 279.4 267 435 215.7 499.2C203.4 514.5 180.6 514.5 168.3 499.2H168.3zM192 256C227.3 256 256 227.3 256 192C256 156.7 227.3 128 192 128C156.7 128 128 156.7 128 192C128 227.3 156.7 256 192 256z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="footer_text">
                                        হেড অফিস :<br>
                                        Sonir Akhra<br>
                                        Dhaka<br>
                                        Dhaka, ঢাকা-১২০৫
                                    </div>
                                </li>
                                <li>
                                    <div class="footer_icon"><svg aria-hidden="true" focusable="false" data-prefix="fas"
                                            data-icon="phone-flip" class="svg-inline--fa fa-phone-flip " role="img"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path fill="currentColor"
                                                d="M18.92 351.2l108.5-46.52c12.78-5.531 27.77-1.801 36.45 8.98l44.09 53.82c69.25-34 125.5-90.31 159.5-159.5l-53.81-44.04c-10.75-8.781-14.41-23.69-8.974-36.47l46.51-108.5c6.094-13.91 21.1-21.52 35.79-18.11l100.8 23.25c14.25 3.25 24.22 15.8 24.22 30.46c0 252.3-205.2 457.5-457.5 457.5c-14.67 0-27.18-9.968-30.45-24.22l-23.25-100.8C-2.571 372.4 5.018 357.2 18.92 351.2z">
                                            </path>
                                        </svg></div>
                                    <div class="footer_text">+৮৮০ ১৮৮৬৬৫০৭৮৯

                                </li>
                                <li>
                                    <div class="footer_icon"><svg aria-hidden="true" focusable="false" data-prefix="fas"
                                            data-icon="envelope-open" class="svg-inline--fa fa-envelope-open "
                                            role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path fill="currentColor"
                                                d="M493.6 163c-24.88-19.62-45.5-35.37-164.3-121.6C312.7 29.21 279.7 0 256.4 0H255.6C232.3 0 199.3 29.21 182.6 41.38c-118.8 86.25-139.4 101.1-164.3 121.6C6.75 172 0 186 0 200.8v263.2C0 490.5 21.49 512 48 512h416c26.51 0 48-21.49 48-47.1V200.8C512 186 505.3 172 493.6 163zM303.2 367.5C289.1 378.5 272.5 384 256 384s-33.06-5.484-47.16-16.47L64 254.9V208.5c21.16-16.59 46.48-35.66 156.4-115.5c3.18-2.328 6.891-5.187 10.98-8.353C236.9 80.44 247.8 71.97 256 66.84c8.207 5.131 19.14 13.6 24.61 17.84c4.09 3.166 7.801 6.027 11.15 8.478C400.9 172.5 426.6 191.7 448 208.5v46.32L303.2 367.5z">
                                            </path>
                                        </svg></div>
                                    <div class="footer_text"><span><a
                                                href="mailto: info.aplusitinstitute@gmail.com">info.aplusitinstitute@gmail.com</a></span>
                                    </div>
                                </li>
                                <li>
                                    <div class="fb-page w-100" data-href="https://www.facebook.com/aplusitinstitute"
                                        data-tabs="" data-width="" data-height="" data-small-header="false"
                                        data-adapt-container-width="true" data-hide-cover="false"
                                        data-show-facepile="true">
                                        <blockquote cite="https://www.facebook.com/aplusitinstitute"
                                            class="fb-xfbml-parse-ignore"><a
                                                href="https://www.facebook.com/aplusitinstitute">Aplus IT
                                                Institute</a></blockquote>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 col-12" data-sal="slide-left" data-sal-delay="200"
                        data-sal-duration="800" data-sal-easing="ease">
                        <div class="footer_item footer_item_2">
                            <h5>কিছু গুরুত্বপূর্ণ লিংক</h5>
                            <ul class="f">
                                <li><a href="">ফ্রিল্যান্সিং</a></li>
                                <li><a href="">ফ্রী কোর্স</a></li>
                                <li><a href="">ফ্রিল্যান্সিং এবং আউটসোর্সিং কি ?</a></li>
                                <li><a href="">ফ্রি সেমিনারের সময়সূচি</a></li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 col-12" data-sal="slide-left" data-sal-delay="300"
                        data-sal-duration="800" data-sal-easing="ease">
                        <div class="footer_item footer_item_2">
                            <h5>কোম্পানি</h5>
                            <ul class="f">
                                <li><a href="#">ক্যারিয়ার</a></li>
                                <li><a href="#">প্রাইভেসি পলিসি</a></li>
                                <li><a href="#">শিক্ষক হিসেবে জয়েন করুন</a></li>
                                <li><a href="#">অ্যাফিলিয়েট হতে চাইলে</a></li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12 col-12" data-sal="slide-left" data-sal-delay="400"
                        data-sal-duration="800" data-sal-easing="ease">
                        <div class="footer_item footer_item_2">
                            <h5>অন্যান্য</h5>
                            <ul class="f">
                                <li><a href="#">কোর্স সমূহ</a></li>
                                <li><a href="#">সার্ভিস সমূহ</a>
                                </li>
                                <li><a href="#">স্টুডেন্ট রিভিউ</a></li>
                                <li><a href="#">আমাদের সম্পর্কে</a></li>
                                <li><a href="#">কেন আমাদের প্রতিষ্ঠানে কোর্সটি
                                        করবেন</a></li>
                                <li><a href="#">ডোমেইন ও হোস্টিং সার্ভিস</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-12">

                    </div>
                    <div class="col-md-6 col-12">
                        <p class="text-white">Copyright © 2023 Aplus IT Institute. All right reserved</p>
                    </div>
                    <div class="col-md-3 col-12 d-flex justify-content-center footer-social">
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
                            style="color:white">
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
    </footer>
    <div class="side_text">
        <a href="#">জয়েন ফ্রি সেমিনার</a>
    </div>
    <div class="back_to_top">
        <a href="#"><i class="fa fa-angle-up"></i></a>
    </div>

    <!-- =================================
        Footer Area End
    =================================== -->

    <!-- =================================
         All JS Link Here Start
    =================================== -->
    <!-- JQuery js-->
    <script src="{{ asset('frontend') }}/assets/js/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM="
        crossorigin="anonymous"></script>

{{--
    <script src="{{asset('front/assets/js/')}}/jquery-1.12.4.min.js"></script> --}}
    <script src="{{asset('front/assets/js/')}}/bootstrap.bundle.min.js"></script>
    <script src="{{asset('front/assets/js/')}}/slick.min.js"></script>
    <script src="{{asset('front/assets/js/')}}/waypoints.min.js"></script>
    <script src="{{asset('front/assets/js/')}}/venobox.min.js"></script>
    <script src="{{asset('front/assets/js/')}}/script.js"></script>
    <script src="livewire/livewire6b46.js?id=de3fca26689cb5a39af4" data-turbo-eval="false"
        data-turbolinks-eval="false"></script>
    <script data-turbo-eval="false"
        data-turbolinks-eval="false">window.livewire = new Livewire(); window.Livewire = window.livewire; window.livewire_app_url = ''; window.livewire_token = '8w6px6ujNwTwJA9O3A3cbDsxHRtA6RE6LoYf94gi'; window.deferLoadingAlpine = function (callback) { window.addEventListener('livewire:load', function () { callback(); }); }; let started = false; window.addEventListener('alpine:initializing', function () { if (!started) { window.livewire.start(); started = true; } }); document.addEventListener("DOMContentLoaded", function () { if (!started) { window.livewire.start(); started = true; } });</script>
    <!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>
    <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>

    {!! Toastr::message() !!}
    @yield('script')


    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "newestOnTop": true,
                "positionClass": "toast-top-center"
            };
            $('.addToCart').on('click', function() {
                let id = $(this).data('id');
                let cart_count = $('#cart-count').text();
                cart_count = parseInt(cart_count);
                // alert(cart_count)

                $.ajax({
                    url: "{{ url('/add/to/cart/') }}/" + id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data.success) {
                            toastr.success(data.success)
                            $('#cart-count').text(cart_count + 1);
                        } else {
                            toastr.warning(data.warning)
                        }

                    }
                })
            });


        });
        $(document).on('click', 'button#delete-cart', function(e) {
            e.preventDefault();
            toastr.options = {
                "closeButton": true,
                "newestOnTop": true,
                "positionClass": "toast-top-center"
            };
            let id = $(this).attr('delete_id');
            let cart_count = $('#cart-count').text();
            cart_count = parseInt(cart_count);
            $.ajax({
                url: "{{ url('/cart-delete/') }}/" + id,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    toastr.error(data.error)
                    $('#cart-count').text(cart_count - 1);
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);

                }
            })


        });
    </script>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });





        function sendOTP() {

            var phone = $('.phone').val();
            console.log(phone)


            var token = $("input[name=_token]").val();
            var datastr = "phone=" + phone + "&token=" + token;

            $.ajax({
                type: "post",
                url: "<?php echo route('send-otp'); ?>",
                data: datastr,
                cache: false,
                beforeSend: function() {
                    // setting a timeout
                },
                success: function(data) {
                    console.log(data);phone
                    $('.send_otp_messahe').text(data);

                },
                error: function(jqXHR, status, err) {
                    alert(status);
                    console.log(err);
                },
                complete: function() {
                    // alert("Complete");
                }
            });

        }



    function getLesion(element){

      var token =  $("input[name=_token]").val();

      var datastr = "course_id=" + element.value + "&token=" + token;


        if (element.value != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-lesion')?>',

                data: datastr,

                beforeSend: () => {


                },

                success: function( data ) {


                  $('.lesion_id').html(data);


                }

            });

        }else {



        }

    }


    function getBatch(element){


      var token =  $("input[name=_token]").val();

      var datastr = "course_id=" + element + "&token=" + token;


        if (element != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-batch')?>',

                data: datastr,

                beforeSend: () => {


                },

                success: function( data ) {


                  $('.batch_id').html(data);


                }

            });

        }else {



        }

    }

    function getClass(element){


      var token =  $("input[name=_token]").val();

      var datastr = "batch_id=" + element + "&token=" + token;


        if (element != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-class')?>',

                data: datastr,

                beforeSend: () => {

                  $('.searching').show();


                },

                success: function( data ) {


                  $('.online_class').html(data);
                  $('.searching').hide();


                }

            });

        }else {



        }

    }

    function getHomework(element){



      var token =  $("input[name=_token]").val();

      var datastr = "batch_id=" + element + "&token=" + token;


        if (element != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-homework')?>',

                data: datastr,

                beforeSend: () => {

                  $('.searching').show();


                },

                success: function( data ) {


                  $('.home_work').html(data);
                  $('.searching').hide();


                }

            });

        }else {



        }

    }



    function getNotice(element){



      var token =  $("input[name=_token]").val();

      var datastr = "batch_id=" + element + "&token=" + token;


        if (element != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-notice')?>',

                data: datastr,

                beforeSend: () => {

                  $('.searching').show();


                },

                success: function( data ) {


                  $('.notice_list').html(data);
                  $('.searching').hide();


                }

            });

        }else {



        }

    }




    function getStudyMaterial(element){



      var token =  $("input[name=_token]").val();

      var datastr = "batch_id=" + element + "&token=" + token;


        if (element != '') {

            $.ajax({

                type: "POST",

                url: '<?php echo route('get-studymaterial')?>',

                data: datastr,

                beforeSend: () => {

                  $('.searching').show();


                },

                success: function( data ) {


                  $('.study_material_list').html(data);
                  $('.searching').hide();


                }

            });

        }else {



        }

    }


        $.each($('.jquery-countdown'), function(index, value) {
            const noDate = $(this).data('noDate');



            // date format MM/DD/YYYY hh:mm:ss
            const htmlTemplate = `${!noDate ? (
                `<div class="counter__item" style="padding: 10px;text-align: center">
                    <div class="counter__item--number" style="font-weight: bold;">%D</div>
                    <div class="counter__item--text" style="font-weight: bold;">Day</div>
                </div>`) : ''}
                <div class="counter__item" style="padding: 10px;text-align: center">
                    <div class="counter__item--number" style="font-weight: bold;">%H</div>
                    <div class="counter__item--text" style="font-weight: bold;">Hour</div>
                </div>
                <div class="counter__item" style="padding: 10px;text-align: center">
                    <div class="counter__item--number" style="font-weight: bold;">%M</div>
                    <div class="counter__item--text" style="font-weight: bold;">Minute</div>
                </div>
                <div class="counter__item" style="padding: 10px;text-align: center">
                    <div class="counter__item--number" style="font-weight: bold;">%S</div>
                    <div class="counter__item--text" style="font-weight: bold;">Second</div>
                </div>
            `;



            const date = $(this).data('date');


            const counter = $(this).countdown(date, function(event) {
                $(this).html(event.strftime(htmlTemplate));

                 // var source = "http://localhost/omit_vai/course_mlm/audio/mixkit-clock-knob-spin-1062.mp3"
                 // var audio = document.createElement("audio");
                 // audio.autoplay = true;
                 // audio.load()
                 // audio.addEventListener("load", function() {
                 //     audio.play();
                 // }, true);
                 // audio.src = source;


            });




            counter.on('finish.countdown', () => {
                $('.options input, .question-buttons button').attr("disabled", true);
                console.log('exam time over')
                setTimeout(() => {
                    location.replace('http://localhost/omit_vai/course_mlm/student/information');
                }, 5000);
            });
        });



        $(document).ready(function() {
          $('.summernote').summernote();
        });


    </script>


    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

</body>


</html>
