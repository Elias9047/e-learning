
@extends('layouts.app')
@section('content')
<!-- main content end -->
  <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Contact</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Contact Us</h6>
                <h1 class="mb-5">Contact For Any Query</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h5>Get In Touch</h5>            
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Office</h5>
                            <p class="mb-0">{{ $site_setting->address }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Mobile</h5>
                            <p class="mb-0">{{ $site_setting->phone }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Email</h5>
                            <p class="mb-0">{{ $site_setting->email }}</p>
                        </div>
                    </div>
                </div>
     

            {{-- form --}}
                <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                       @if (Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif
                    <form action="{{ route('message.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input name="name" type="text" class="form-control" id="name" placeholder="Your Name">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input name="email" type="email" class="form-control" id="email" placeholder="Your Email">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input name="phone" type="number" class="form-control" id="phone" placeholder="Phone">
                                    <label for="subject">Phone</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea name="message" class="form-control" placeholder="Leave a message here" id="message" style="height: 150px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            {{-- map --}}
            <div class="row g-4 mt-5">                      
                <div class="justify-content-center">
            
                    @if($site_setting && $site_setting->google_map_iframe)
                        <div class="map-responsive" style="width: 100%">
                            {!! $site_setting->google_map_iframe !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


















{{-- <main>


<style>
.map-responsive{
    overflow:hidden;
    padding-bottom:56.25%; /* 16:9 ratio */
    position:relative;
    height:0;
}
.map-responsive iframe{
    left:0;
    top:0;
    height:100%;
    width:100%;
    position:absolute;
}
</style>

        <!-- page-top -->
        <section class="page-top margin-top" style="
        background-image: url({{ asset('frontend/frontAssets/') }}/img/top-cover.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        ">
            <div class="page-top-wrap">
                <h1 class="text-capitalize heading">Contact Us</h1>
                <ul class="d-flex">
                    <li><a href="#" class="link">Home</a></li>
                    <li><a href="#" class="link"><i class="fa-solid fa-angle-right mx-2"></i></a></li>
                    <li><a href="#" class="link">Contact</a></li>
                </ul>
            </div>
        </section>



        <!-- contact-form -->
        <section class="contact-form section-padding">
            <div class="container">

                <div class="section-top text-center">
                    <h5 class="section-heading">Contact form</h5>
                    <h1 class="section-title">Get in Touch</h1>
                    <p class="text">Please let us know if you have a question, want to leave a comment, or would like further information about Intimacy Printers.</p>
                </div>
                     @if (Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif

                <form action="{{ route('message.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 g-md-4">
                        <div class="col-12 col-lg-6">
                            <div class="mb-4">
                                <input type="text" class="form-control " name="name" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="mb-4">
                                <input type="number" class="form-control " name="phone" placeholder="Phone" required>
                            </div>
                        </div>
                    </div>
                     <div class="mb-4">
                        <input type="email" class="form-control " name="email" placeholder="Email" required>
                    </div>

                    <div class="mb-4">
                        <textarea class="form-control" name="message" placeholder="Your message" rows="4" required></textarea>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" name="privacy-policy" id="policy">
                        <label class="form-check-label text text-muted" for="policy">
                            By checking this, you agree to our <a href="#" target="_blank" class="text-link">Terms and Privacy policy</a>.
                        </label>
                    </div>

                    <div class="mt-5 text-center">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </section>


        <section class="contact-info section-padding pt-0">
            <div class="container">
                <div class="contact-info-wrap">
                    <div class="row g-4 row-cols-2 row-cols-lg-3">
                    
                    <div class="col">
                        <div class="contact-card border">
                            <i class="fa-solid fa-phone"></i>
                            <p class="card-text ">{{ $site_setting->phone }}</p>
                            
                        </div>
                    </div>
                    <div class="col">
                        <div class="contact-card border">
                            <i class="fa-solid fa-envelope-open"></i>
                            <p class="card-text ">{{ $site_setting->email }}</p>
                           
                        </div>
                    </div>
                    <div class="col">
                        <div class="contact-card border">
                            <i class="fa-solid fa-location-dot"></i>
                            <p class="card-text ">{{ $site_setting->address }}</p>
                        </div>
                    </div>
                </div>
                </div>
            </div>

        </section>


        <!-- map  -->
        <section class="map">
            <div class="">
            
                @if($site_setting && $site_setting->google_map_iframe)
                    <div class="map-responsive">
                        {!! $site_setting->google_map_iframe !!}
                    </div>
                @endif
            </div>
        </section>


    </main>
    <!-- main content end --> --}}

    @endsection