@extends('layouts.master')

@section('content')

<main
       <!-- top-hero start -->
<section class="top-hero margin-top">
    <div class="top-hero-wrap">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

            {{-- Carousel Indicators --}}
            <div class="carousel-indicators">
                @foreach($sliders as $key => $slider)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                        class="{{ $key == 0 ? 'active' : '' }}"
                        aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                        aria-label="Slide {{ $key + 1 }}"></button>
                @endforeach
            </div>

            {{-- Carousel Items --}}
            <div class="carousel-inner">
                @foreach($sliders as $key => $slider)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="2000">
                        <img src="{{ asset($slider->image) }}" class="d-block slider-img border" alt="Slider Image">

                        {{-- @if($slider->title || $slider->description)
                        <div class="carousel-caption d-none d-md-block">
                            <h5>{{ $slider->title }}</h5>
                            <p>{{ $slider->description }}</p>
                        </div>
                        @endif --}}
                    </div>
                @endforeach
            </div>

            {{-- Carousel Controls --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>

        </div>
    </div>
</section>
<!-- top-hero end -->

        <section class="top-link section-padding pt-3 pt-md-4">
            <div class="container">
                <div class="row g-3 g-md-4 row-cols-1 row-cols-md-3">
                    <div class="col">
                        <div class="card">
                            <a href="{{route('all.services')}}">
                                <img src="{{ asset('frontend/frontAssets/') }}/img/training-session.png" class="card-img mx-auto d-block" alt="...">
                                <h5 class="card-title mt-3 text-center">Workshop</h5>
                            </a>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card flex-grow-1">
                            <a href="{{ route('event') }}">
                                <img src="{{ asset('frontend/frontAssets/') }}/img/event.png" class="card-img mx-auto d-block" alt="...">
                                <h5 class="card-title mt-3 text-center">Events</h5>
                            </a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <a href="{{ route('home')}}/#course">
                                <img src="{{ asset('frontend/frontAssets/') }}/img/learn.png" class="card-img mx-auto d-block" alt="...">
                                <h5 class="card-title mt-3 text-center">Explore Courses</h5>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- banner -->
                <div class="banner pt-3 pt-md-4">
                    <a href="#"><img src="{{ asset('frontend/frontAssets/') }}/img/banner1.jpg" alt=""></a>
                </div>
            </div>
        </section>


        <!-- our-services start  -->
        <section class="our-services section-padding pt-0">
            <div class="container">
                <div class="section-top text-center">
                    <h5 class="section-heading">Our Services</h5>
                    <h1 class="section-title">Utilze Our Services</h1>
                    <p class="text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?</p>
                </div>

                <div class="row g-3 g-md-4 row-cols-2 row-cols-lg-3">
                    @foreach($services as $item)
                    <div class="col">
                        <div class="service-card borde rounded">
                            <img src="{{ asset($item->image)}}" style="width:100%;height:220px" class="service-icon" alt="...">
                            <a href="#"><h5 class="card-title text-capitalize mt-3 mt-md-4">{{ $item->title }}</h5></a>
                            @php
                              $shortDesc = Str::limit(strip_tags($item->short_description), 120);
                            @endphp

                          <p class="card-text mt-2 mt-md-3">
                            <span class="short-desc">{{ $shortDesc }}</span>
                            <span class="full-desc d-none">{!! nl2br($item->short_description) !!}</span>
                            @if(strlen(strip_tags($item->short_description)) > 120)
                                <a href="javascript:void(0)" class="read-more text-primary fw-bold">Read More</a>
                            @endif
                          </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>


        <!-- courses start -->
        <section id='course' class="courses bg-light section-padding">
            <div class="container">
                <div class="section-top text-center">
                    <h5 class="section-heading">Popular Courses</h5>
                    <h1 class="section-title">Choose Our Top Courses</h1>
                    <p class="text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?</p>
                </div>
                <div class="row g-3 g-md-4 row-cols-1 row-cols-lg-3">

                    <!-- course-card  -->
                    @foreach ($courses as $item)

                    <div class="col">
                    <a href="{{ route('course.details', $item->slug) }}">
                        <div class="course-card" >

                            <div class="img-wrap"><img src="{{ asset($item->image) }}" class="card-img-top " alt="..."></div>
                            <div class="card-body">
                                <h2><a href="{{ route('course.details', $item->slug) }}" class="card-title link">{{ $item->title }}</a></h2>
                                <p class="card-text mt-2">{{ $item->short_description_en }}</p>
                                <div>
                                    <div class="price d-flex">
                                        <h5 class="sell-price">{{ $item->price }}</h5>
                                        <p class="ms-2 text-decoration-line-through regular-price">
                                            <!-- <i class="fa-solid fa-bangladeshi-taka-sign"></i> -->
                                            {{ $item->regular_price }}</p>
                                        <div class="rating ms-auto">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>

                                </div>
                                <a href="{{ route('course.details', $item->slug) }}" class="btn btn-primary">Enroll Now</a>
                            </div>

                        </div>
                    </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        

        <!-- about us start -->
        {{-- <section class="about-us section-padding ">
            <div class="container">
                <div class="row g-3 g-md-4 row-cols-1 row-cols-lg-2">
                    <div class="col d-none d-lg-block">
                        <img src="{{ asset('frontend/frontAssets/') }}/img/about_img-1.png" class="about-img" alt="...">
                    </div>

                    <div class="col">
                        <div class="section-top p-0">
                            <h5 class="section-heading">About Us</h5>
                            <h1 class="section-title">Welcome To <br> Go Learn Bangladesh</h1>
                            <p class="text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptate laborum officia maxime esse nisi fugit harum quidem officiis voluptas possimus dolor at architecto saepe. Modi culpa iste similique aspernatur eum!</p>
                        </div>

                        <div class="row g-3 g-md-4 row-cols-2 mb-4 mb-md-5">
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset('frontend/frontAssets/') }}/img/about-1.png" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">Offline Courses</h5>
                                        <p class="card-text mt-1 mt-md-2">By Expert Instructor</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset('frontend/frontAssets/') }}/img/about-2.png" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">Online Courses</h5>
                                        <p class="card-text mt-1 mt-md-2">By Expert Instructor</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset('frontend/frontAssets/') }}/img/about-3.png" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">Record Courses</h5>
                                        <p class="card-text mt-1 mt-md-2">By Expert Instructor</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset('frontend/frontAssets/') }}/img/about-4.png" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">Certifications</h5>
                                        <p class="card-text mt-1 mt-md-2">By Expert Instructor</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="#" class="btn btn-primary">Read more</a>

                    </div>
                </div>


            </div>
        </section> --}}

            <section class="about-us section-padding ">
            <div class="container">
                <div class="row g-3 g-md-4 row-cols-1 row-cols-lg-2">
                    <div class="col d-none d-lg-block">
                        <img src="{{asset($about->image ?? '')}}" class="about-img"  alt="...">
                    </div>

                    <div class="col">
                        <div class="section-top p-0 mt-5">
                            <h5 class="section-heading text-center">About Us</h5>
                            <h3 class="">{{ $about->title ?? '' }}</h1>
                        </div>

                        <div class="row g-3 g-md-4 row-cols-2 mb-4 mb-md-5">
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset($about->offline_image ?? '') }}" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">{{ $about->offline_course ??'' }}</h5>

                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset($about->online_image ?? '') }}" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">{{ $about->online_course ?? '' }}</h5>

                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset($about->record_image ?? '') }}" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">{{ $about->record_classes ?? '' }}</h5>

                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="about-card d-sm-flex align-items-center">
                                    <img src="{{ asset($about->certificate_image ?? '') }}" class="about-icon" alt="...">
                                    <div class="info-wrap">
                                        <h5 class="card-title">{{ $about->certification ?? '' }}</h5>
                                        {{-- <p class="card-text mt-1 mt-md-2">By Expert Instructor</p> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="#" class="btn btn-primary">Read more</a>

                    </div>
                </div>


            </div>
        </section>



        <!-- service counter start  -->
        <section class="service-counter section-padding">
            <div class="container">
                <div class="row g-4 g-md-5 row-cols-1 row-cols-sm-2 row-cols-lg-4">
                    <div class="col">
                        <div class="counter-card">
                            <img src="{{ asset('frontend/frontAssets/') }}/img/learn.png" class="counter-icon" alt="...">
                            <h1 class="section-heading text-white" data-duration="2200">{{ $total_courses }}</h1>
                            <p class="text text-white text-uppercase">Courses</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="counter-card">
                            <img src="{{ asset('frontend/frontAssets/') }}/img/reading.png" class="counter-icon" alt="...">
                            <h1 class="section-heading text-white" data-duration="2200">{{ $totalTeachers }}</h1>
                            <p class="text text-white text-uppercase">Students</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="counter-card">
                            <img src="{{ asset('frontend/frontAssets/') }}/img/employee.png" class="counter-icon" alt="...">
                            <h1 class="section-heading text-white" data-duration="2200">{{ $totalStudents }}</h1>
                            <p class="text text-white text-uppercase">Employee</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="counter-card">
                            <img src="{{ asset('frontend/frontAssets/') }}/img/award.png" class="counter-icon" alt="...">
                            <h1 class="section-heading text-white" data-duration="2200">{{ $total_orders }}</h1>
                            <p class="text text-white text-uppercase">Total Order</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- marketplace start -->
        <section class="marketplaces section-padding">
            <div class="container">
                <div class="marketplaces-slider" id="marketplacesSlider">
                    <div class="marketplaces-track" id="marketplacesTrack">
                        <!-- logos -->
                        @foreach($marketplace_logos as $marketplace_logo)
                            <div class="marketplace-item"><img class="marketplace-logo" src="{{ asset($marketplace_logo->logo) }}" alt="..."></div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>



        <!-- seminar/events start -->
         {{-- <section id='event' class="events bg-light section-padding">
            <div class="container">
                <div class="section-top text-center">
                    <h5 class="section-heading">Upcoming Events</h5>
                    <h1 class="section-title">Join us to build your career</h1>
                    <p class="text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?</p>
                </div>

                <div class="row g-3 g-md-4 row-cols-1 row-cols-lg-3">

                    <div class="col">
                        <div class="card event-card">
                            <div class="img-wrap"><img src="{{ asset('frontend/frontAssets/') }}/img/event/event2.jpg" class="card-img-top" alt="..."></div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Dhaka</small>
                                    <div>
                                        <small class="text-muted">2:30 PM </small>
                                        <small class="text-muted mx-1" style="font-size: 12px;">| </small>
                                        <small class="text-muted">29 Aug 2025 </small>
                                    </div>
                                </div>
                                <h5 class=" mt-2 mt-md-3"><a href="#" class="card-title">Business Development Meet 2025...</a></h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>

                                <div class="d-flex justify-content-between my-2 my-md-3">
                                    <div>
                                        <div class="rating"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                        <small class="text-primary">16 booking in the last 2 hours</small>
                                    </div>
                                    <div>
                                        <p class="text-decoration-line-through regular-price text-end">2100Tk</p>
                                        <h5 class="sell-price">1460Tk</h5>
                                    </div>
                                </div>

                                <a href="#" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card event-card">
                            <div class="img-wrap"><img src="{{ asset('frontend/frontAssets/') }}/img/event/event4.jpg" class="card-img-top" alt="..."></div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Dhaka</small>
                                    <div>
                                        <small class="text-muted">2:30 PM </small>
                                        <small class="text-muted mx-1" style="font-size: 12px;">| </small>
                                        <small class="text-muted">29 Aug 2025 </small>
                                    </div>
                                </div>
                                <h5 class=" mt-2 mt-md-3"><a href="#" class="card-title">Business Development Meet 2025...</a></h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>

                                <div class="d-flex justify-content-between my-2 my-md-3">
                                    <div>
                                        <div class="rating"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                        <small class="text-primary">16 booking in the last 2 hours</small>
                                    </div>
                                    <div>
                                        <p class="text-decoration-line-through regular-price text-end">2100Tk</p>
                                        <h5 class="sell-price">1460Tk</h5>
                                    </div>
                                </div>

                                <a href="#" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card event-card">
                            <div class="img-wrap"><img src="{{ asset('frontend/frontAssets/') }}/img/event/event6.jpg" class="card-img-top" alt="..."></div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Dhaka</small>
                                    <div>
                                        <small class="text-muted">2:30 PM </small>
                                        <small class="text-muted mx-1" style="font-size: 12px;">| </small>
                                        <small class="text-muted">29 Aug 2025 </small>
                                    </div>
                                </div>
                                <h5 class=" mt-2 mt-md-3"><a href="#" class="card-title">Business Development Meet 2025...</a></h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>

                                <div class="d-flex justify-content-between my-2 my-md-3">
                                    <div>
                                        <div class="rating"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                        <small class="text-primary">16 booking in the last 2 hours</small>
                                    </div>
                                    <div>
                                        <p class="text-decoration-line-through regular-price text-end">2100Tk</p>
                                        <h5 class="sell-price">1460Tk</h5>
                                    </div>
                                </div>

                                <a href="#" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section> --}}

        <!-- our team start -->
        <section class="our-team section-padding">
            <div class="container">
                <div class="section-top text-center">
                    <h5 class="section-heading">Our Team</h5>
                    <h1 class="section-title">Industry Leadership Team</h1>
                    <p class="text">We enjoy adapting our strategies to offer every students the best teaching that are at the forefront of the industry.</p>
                </div>

                <div class="row mt-4 g-3 g-md-4 row-cols-2 row-cols-md-3 row-cols-lg-5">
                    @foreach($teams as $team)
                    <div class="col">
                        <div class="team-card">
                           <img src="{{ asset($team->image) }}" class="card-img-top" alt="Image">
                            <div class="card-body">
                                <h5 class="card-title text-center mb-1 mt-3">{{ $team->name  }}</h5>
                                <p class="card-text text-center">{{ $team->designation  }}</p>
                            </div>

                            @php
                                $socials = [
                                    'facebook' => 'fa-facebook',
                                    'linkedin' => 'fa-linkedin',
                                    'twitter'  => 'fa-twitter',
                                    'instagram'=> 'fa-instagram'
                                ];
                            @endphp

                             <ul class="social-media">
                            @foreach($socials as $key => $icon)
                                @if($team->$key)
                                <li class="social-link ms-0">
                                    <a href="{{ $team->$key }}" target="_blank">
                                        <i class="fa-brands {{ $icon }} fa-lg"></i>
                                    </a>
                                </li>
                                @endif
                            @endforeach
                            </ul>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>



        <!-- testimonial start  -->
        <section class="testimonial section-padding">
            <div class="container">
                <div class="section-top text-center">
                    <h5 class="section-heading">Testimonial</h5>
                    <h1 class="section-title">What say our students</h1>
                    <p class="text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?</p>
                </div>

                <div class="row g-2 g-md-3 row-cols-2 row-cols-lg-3 ">
                     @foreach($testimonials as $item)
                    <div class="col">
                        <div class="testimonial-card rounded">
                            <div class="card-top">
                                <i class="fa-solid fa-quote-left"></i> 
                                <p class="card-text mt-1">{{Str::limit(strip_tags($item->description), 100) }}</p>

                            </div>
                            <div class="card-footer rounded-bottom d-flex">
                                <div><img src="{{ $item->image }}" class="user-img rounded-circle" alt=""></div>
                                <div class="user-info ms-2 ms-md-3">
                                    <h5 class="card-title">{{ $item->title }}</h5>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- testimonial end -->

        <!-- blog start -->

        <section class="blogs section-padding">
        <div class="container">
            <div class="section-top text-center mb-5">
                <h5 class="section-heading">Latest Blogs</h5>
                <h1 class="section-title">It may help you to grow</h1>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?
                </p>
            </div>

            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4">
                @foreach ($blogs as $blog)
                <div class="col d-flex">
                    <div class="blog-card card border-0 shadow-sm h-100">
                        <img src="{{ asset($blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted">{{ Carbon\Carbon::parse($blog->created_at)->format('d-M-Y') }}</small>
                                <span class="blog-tag badge bg-warning">{{ $blog->category->name }}</span>
                            </div>
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-text flex-grow-1 mt-2">
                                {{ Str::limit(strip_tags($blog->description), 120, '...') }}
                            </p>
                            <a href="{{ route('blog-details',$blog->slug) }}" class="link mt-auto">
                                Read more <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

@section('script')
<script>

  $('#sort_by').on('change',function(){
    let sort_by=$('#sort_by').val();
    let category_id=$('#category_id').val();

    $.ajax({
        url:"{{route('sort.by')}}",
        method:"GET",
        data:{sort_by:sort_by,category_id:category_id},
        success:function(data){
               $('.search-result').html(data);
        }
    })
  });
</script>


{{-- // service readmore --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.read-more').forEach(function(button) {
        button.addEventListener('click', function() {
            const parent = this.closest('p');
            const shortDesc = parent.querySelector('.short-desc');
            const fullDesc = parent.querySelector('.full-desc');

            if (fullDesc.classList.contains('d-none')) {
                fullDesc.classList.remove('d-none');
                shortDesc.classList.add('d-none');
                this.textContent = 'Read Less';
            } else {
                fullDesc.classList.add('d-none');
                shortDesc.classList.remove('d-none');
                this.textContent = 'Read More';
            }
        });
    });
});
</script>

@endsection



    </main>


@endsection
