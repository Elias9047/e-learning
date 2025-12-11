
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- bootstrap cdn css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!-- font-awesome link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     
    

    <link
        href="https://fonts.googleapis.com/css?family=Hind+Siliguri:300,400,500,600,700|Source+Sans+Pro:300,400,500,600,700|Roboto:300,400,500,700,900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@100;200;300;400;500;600;700;800;900&amp;family=Noto+Sans:ital,wght@1,600&amp;display=swap"
        rel="stylesheet">
    <!-- bootstrap css link -->
    <link rel="stylesheet" href="{{ asset('frontend/frontAssets/') }}/css/bootstrap.min.css">

    <!-- custom css link -->
    <link rel="stylesheet" href="{{ asset('frontend/frontAssets/') }}/css/style.min.css">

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

            html {
        scroll-behavior: smooth;
        }
        .card {
            margin-bottom: 30px;   
            border-radius: 0.75rem; 
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075); 
        }

        .sidebar-card {
            margin-bottom: 20px;
        }

    </style>
    
    <title>Home</title>

    

</head>
<body>


    <!-- main header start  -->
   @include('realstate_layouts.headerr')
    <!-- main header end  -->

    <!-- main content start -->
    <main class="pt-5 pb-5 main-content-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- main content end -->

    <!-- footer start  -->
   @include('realstate_layouts.footerr')





    <!-- bootstrap cdn js link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

    <!-- bootstrap js link -->
    <!-- <script src="./assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script> -->

    <!-- custom js link -->
    <script src="{{ asset('frontend/frontAssets/') }}/js/main.js"></script>
    <!-- JQuery js-->
    <script src="{{ asset('frontend/frontAssets/') }}/js/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM="
        crossorigin="anonymous"></script>

{{--
    <script src="{{asset('front/assets/js/')}}/jquery-1.12.4.min.js"></script> --}}
    <script src="{{ asset('frontend/frontAssets/') }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/frontAssets/') }}/js/slick.min.js"></script>
    <script src="{{ asset('frontend/frontAssets/') }}/js/waypoints.min.js"></script>
    <script src="{{ asset('frontend/frontAssets/') }}/js/venobox.min.js"></script>
    <script src="{{ asset('frontend/frontAssets/') }}/js/script.js"></script>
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

</body>
</html>







