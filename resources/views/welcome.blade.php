@extends('layouts.app')

@section('content')




        <!--Section-->
        <div class="banner-1 cover-image  bg-background2" data-image-src="{{asset('frontend')}}/assets/images/banners/banner1.jpg">




        @include('layouts.header')



        @include('layouts.header_filter')


        </div><!--/Section-->




        <!--Section-->
        <section class="sptb bg-white">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2>Categories</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                </div>
                <div class="item-all-cat center-block text-center education-categories">
                    <div class="row">
                        @foreach ($categories as $item)
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="item-all-card text-dark text-center">
                                <a href="{{route('category.course',$item->slug)}}"></a>
                                <div class="iteam-all-icon">
                                    <img src="{{asset($item->icon)}}" style="width:50px;height:50px"></img>
                                </div>
                                <div class="item-all-text mt-3">
                                    <h5 class="mb-0" style="height:30px">{{$item->name}}</h5>
                                </div>
                            </div>
                        </div>
                        @endforeach


                    </div>
                </div>
            </div>
        </section><!--/Section-->







        <!--Section-->
        <section class="sptb ">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2>Our Courses</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                </div>
                <div id="myCarousel1" class="owl-carousel owl-carousel-icons2">

                   @foreach ($courses as $item)
                   <div class="item">
                    <div class="card mb-0 overflow-hidden">
                        <div class="power-ribbon power-ribbon-top-left text-warning"><span class="bg-warning"><i class="fa fa-bolt"></i></span></div>
                        <div class="item-card2-img">
                            <a href="{{route('course.details',$item->slug)}}"></a>
                            <img src="{{asset($item->image)}}" alt="img" class="cover-image">
                            <div class="item-tag">
                                <h4  class="mb-0">{{$item->price}}৳</h4>
                            </div>
                            <div class="item-overly-trans">
                                <div class="rating-stars d-flex">
                                    <span class="text-white me-1 ps-1">4.3</span>
                                    <div class=" d-inline-flex ms-auto">
                                        <div class="rating-star sm block my-rating-5" data-stars="2s">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item-card2-icons">
                            <a href="{{route('course.details',$item->slug)}}" class="item-card2-icons-l"> <i class="fa fa-share-alt"></i></a>
                            <a href="{{route('course.details',$item->slug)}}" class="item-card2-icons-l "> <i class="fa fa-heart-o"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="item-card2">
                                <div class="item-card2-desc">
                                    <div class="item-card2-text mb-3">
                                        <a href="{{route('course.details',$item->slug)}}" class="text-dark"><h4 class="mb-2">{{$item->title}}</h4></a>
                                    </div>
                                    <p class="">{!!  substr(strip_tags($item->description), 0, 100) !!}<span>....</span></p>
                                    <ul class="mb-0">
                                        <li><a href="javascript:void(0);" class="icons"><i class="icon icon-location-pin  me-1"></i>  Bangladesh</a></li>
                                        <li><a href="javascript:void(0);" class="icons"><i class="icon icon-event  me-1"></i> {{$item->created_at->diffForHumans()}}</a></li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="item-card2-footer">
                                <a class="btn btn-outline-light"><span class="font-weight-bold"><i class="fa fa-calendar"></i> :</span>{{$item->course_duration}} Months</a>
                                <a class="btn btn-primary text-white float-end"><span class="font-weight-bold"><i class="fa fa-clock-o"></i> :</span> {{$item->daily_hour}} Hours</a>
                            </div>
                        </div>
                    </div>
                </div>
                   @endforeach

                </div>
            </div>
        </section><!--/Section-->

        <!--Section-->
        <section>
            <div class="about-1 cover-image sptb bg-background-color" data-image-src="{{asset('frontend')}}/assets/images/banners/banner5.jpg">
                <div class="content-text mb-0 text-white info">
                    <div class="container">
                        <div class="row text-center">
                            <div class="col-lg-3 col-md-6">
                                <div class="counter-status md-mb-0">
                                    <div class="counter-icon">
                                        <i class="typcn typcn-group-outline"></i>
                                    </div>
                                    <h5>Total Learners</h5>
                                    <h2 class="counter mb-0">{{ $site_setting->total_learners }}</h2>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="counter-status status-1 md-mb-0">
                                    <div class="counter-icon text-warning">
                                        <i class="typcn typcn-mortar-board"></i>
                                    </div>
                                    <h5>Total Graduates</h5>
                                    <h2 class="counter mb-0">{{ $site_setting->total_graduates }}</h2>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="counter-status status md-mb-0">
                                    <div class="counter-icon text-primary">
                                        <i class="typcn typcn-globe-outline"></i>
                                    </div>
                                    <h5>Total Countries</h5>
                                    <h2 class="counter mb-0">{{ $site_setting->total_countries }}</h2>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="counter-status status">
                                    <div class="counter-icon text-success">
                                        <i class="typcn typcn-news"></i>
                                    </div>
                                    <h5>Total Courses</h5>
                                    <h2 class="counter mb-0">{{ $site_setting->total_courses }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--/Section-->

        <!--Section-->
        <section class="sptb">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2>Coming Up Classes</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                    <!-- <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p> -->
                </div>
                <div class="panel panel-primary">
                    <div class="">
                        <div class="tabs-menu ">
                            <!-- Tabs -->
                            <ul class="nav panel-tabs eductaional-tabs mb-6">
                                <li class=""><a href="#tab1" class="active show" data-bs-toggle="tab">All</a></li>
                                <li><a href="#tab2" data-bs-toggle="tab" class="">Offline Courses</a></li>

                                <li><a href="#tab4" data-bs-toggle="tab" class="">Online Courses</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="tab-content">

                            <div class="tab-pane active show" id="tab1">
                                <div class="row">
                                    @foreach ($courses as $item)
                                        <div class="col-xl-4 col-md-6">
                                        <div class="card overflow-hidden">
                                            <div class="power-ribbon power-ribbon-top-left text-warning"><span class="bg-warning"><i class="fa fa-bolt"></i></span></div>

                                            <div class="item-card7-img">
                                                <div class="item-card7-imgs">
                                                    <a href="{{route('course.details',$item->slug)}}"></a>
                                                    <img src="{{asset($item->image)}}" alt="img" class="cover-image">
                                                </div>
                                                <div class="item-card7-overlaytext">
                                                    <a href="{{route('course.details',$item->slug)}}" class="text-white"> {{$item->category->name}}</a>
                                                    <h4  class="font-weight-semibold mb-0">{{$item->price}}৳</h4>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="item-card7-desc">
                                                    <div class="item-card7-text">
                                                        <a href="{{route('course.details',$item->slug)}}" class="text-dark"><h3 class="font-weight-semibold" style="height:70px">{{$item->title}}</h3></a>
                                                    </div>
                                                    <ul class="d-flex mb-2">
                                                        <li class=""><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-location-pin  me-1"></i> Bangladesh</a></li>
                                                        <li><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-event  me-1"></i> {{$item->created_at->diffForHumans()}}</a></li>

                                                    </ul>
                                                    <p class="mb-0">{!!  substr(strip_tags($item->description), 0, 100) !!}<span>....</span></p>
                                                </div>
                                            </div>
                                            <div class="card-body p-4 ps-5">
                                                <a class="me-4"><span class="font-weight-bold">Duration :</span> <span class="text-muted">{{$item->course_duration}} Months</span></a>
                                                <a class="me-4 float-end"><span class="font-weight-bold">Daily :</span><span class="text-muted">{{$item->daily_hour}} Hours </span></a>
                                            </div>
                                            <div class="card-body">
                                                <a  class="btn btn-primary btn-block text-light addToCart" data-id="{{$item->id}}">Enroll Course</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>


                              <div class="tab-pane" id="tab2">
                                <div class="row">
                                    @foreach ( $offline_courses as $item)
                                        <div class="col-xl-4 col-md-6">
                                        <div class="card overflow-hidden">
                                            <div class="power-ribbon power-ribbon-top-left text-warning"><span class="bg-warning"><i class="fa fa-bolt"></i></span></div>

                                            <div class="item-card7-img">
                                                <div class="item-card7-imgs">
                                                    <a href="{{route('course.details',$item->slug)}}"></a>
                                                    <img src="{{asset($item->image)}}" alt="img" class="cover-image">
                                                </div>
                                                <div class="item-card7-overlaytext">
                                                    <a href="{{route('course.details',$item->slug)}}" class="text-white"> {{$item->category->name}}</a>
                                                    <h4  class="font-weight-semibold mb-0">{{$item->price}}৳</h4>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="item-card7-desc">
                                                    <div class="item-card7-text">
                                                        <a href="{{route('course.details',$item->slug)}}" class="text-dark"><h3 class="font-weight-semibold" style="height:70px">{{$item->title}}</h3></a>
                                                    </div>
                                                    <ul class="d-flex mb-2">
                                                        <li class=""><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-location-pin  me-1"></i> Bangladesh</a></li>
                                                        <li><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-event  me-1"></i> {{$item->created_at->diffForHumans()}}</a></li>

                                                    </ul>
                                                    <p class="mb-0">{!!  substr(strip_tags($item->description), 0, 100) !!}<span>....</span></p>
                                                </div>
                                            </div>
                                            <div class="card-body p-4 ps-5">
                                                <a class="me-4"><span class="font-weight-bold">Duration :</span> <span class="text-muted">{{$item->course_duration}} Months</span></a>
                                                <a class="me-4 float-end"><span class="font-weight-bold">Daily :</span><span class="text-muted">{{$item->daily_hour}} Hours </span></a>
                                            </div>
                                            <div class="card-body">
                                                <a  class="btn btn-primary btn-block addToCart text-light" data-id="{{$item->id}}">Enroll Course</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>

                            <div class="tab-pane" id="tab4">
                                <div class="row">
                                    @foreach ( $online_courses as $item)
                                        <div class="col-xl-4 col-md-6">
                                        <div class="card overflow-hidden">
                                            <div class="power-ribbon power-ribbon-top-left text-warning"><span class="bg-warning"><i class="fa fa-bolt"></i></span></div>

                                            <div class="item-card7-img">
                                                <div class="item-card7-imgs">
                                                    <a href="{{route('course.details',$item->slug)}}"></a>
                                                    <img src="{{asset($item->image)}}" alt="img" class="cover-image">
                                                </div>
                                                <div class="item-card7-overlaytext">
                                                    <a href="{{route('course.details',$item->slug)}}" class="text-white"> {{$item->category->name}}</a>
                                                    <h4  class="font-weight-semibold mb-0">{{$item->price}}৳</h4>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="item-card7-desc">
                                                    <div class="item-card7-text">
                                                        <a href="{{route('course.details',$item->slug)}}" class="text-dark"><h3 class="font-weight-semibold" style="height:70px">{{$item->title}}</h3></a>
                                                    </div>
                                                    <ul class="d-flex mb-2">
                                                        <li class=""><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-location-pin  me-1"></i> Bangladesh</a></li>
                                                        <li><a href="javascript:void(0);" class="icons text-muted"><i class="icon icon-event  me-1"></i> {{$item->created_at->diffForHumans()}}</a></li>

                                                    </ul>
                                                    <p class="mb-0">{!!  substr(strip_tags($item->description), 0, 100) !!}<span>....</span></p>
                                                </div>
                                            </div>
                                            <div class="card-body p-4 ps-5">
                                                <a class="me-4"><span class="font-weight-bold">Duration :</span> <span class="text-muted">{{$item->course_duration}} Months</span></a>
                                                <a class="me-4 float-end"><span class="font-weight-bold">Daily :</span><span class="text-muted">{{$item->daily_hour}} Hours </span></a>
                                            </div>
                                            <div class="card-body">
                                                <a  class="btn btn-primary btn-block addToCart text-light" data-id="{{$item->id}}">Enroll Course</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section><!--/Section-->

        <!--Section-->
        <section>
            <div class="cover-image sptb bg-background-color text-white" data-image-src="{{asset('frontend')}}/assets/images/banners/banner3.jpg">
                <div class="content-text mb-0">
                    <div class="container">
                        <div class="section-title center-block text-center">
                            <h2>Our Courses</h2>
                            <span class="sectiontitle-design"><span class="icons"></span></span>
                            <!-- <p class="text-white-50">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p> -->
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="row">

                                    @foreach($courses->take(3) as $item)
                                    <div class="col-md-12">
                                        <div class="widgets-cards mb-5">
                                            <div class="d-flex">
                                                <div class="widgets-cards-icons">
                                                    <div class="wrp counter-icon1 me-5">
                                                        <i class="fe fe-wifi"></i>
                                                    </div>
                                                </div>
                                                <div class="widgets-cards-data">
                                                    <div class="text-wrapper">
                                                        <h4><a href="javascript:void(0);" class="text-white fs-25"> {{ $item->title }} </a></h4>
                                                        <p class="text-white mt-2 mb-0">
                                                            {{ Str::limit($item->short_description, 120) }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>
                            <div class="col-lg-6 mrt-sm-2">
                                <div class="clients-img ">

                                    @foreach($courses->take(3) as $item)
                                    <img src="{{asset($item->image)}}" alt="img" class="bg-white br-3 p-1">
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--/Section-->

        <!--Section-->
        <section class="sptb bg-white">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2>Our Sponsors</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                    <!-- <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p> -->
                </div>
                <div id="small-categories" class="owl-carousel client-carousel">

                    @foreach($sponsores as $item)
                    <div class="item">
                        <div class="client-img">
                            <img src="{{asset($item->image)}}" alt="img">
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </section><!--/Section-->


        <!--Section-->
        <section class="sptb position-relative pattern">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2 class="text-white position-relative">Best Teachers</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                    <p class="text-white position-relative">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="myCarousel" class="owl-carousel testimonial-owl-carousel">

                            @foreach($teachers as $item)
                            <div class="item text-center">
                                <div class="row">
                                    <div class="col-xl-8 col-md-12 d-block mx-auto">
                                        <div class="testimonia">
                                            <div class="owl-controls clickable">
                                                <div class="owl-pagination">
                                                    <div class="owl-page active">
                                                        <span class=""><img src="{{ asset($item->image) }}" alt=""></span>
                                                    </div>
                                                    <div class="owl-page ">
                                                        <span class=""></span>
                                                    </div>
                                                    <div class="owl-page">
                                                        <span class=""></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <h3 class="title">Elizabeth</h3>
                                            <span class="post">Web Developer</span>
                                            <div class="rating-stars mb-3">
                                                <div class=" d-inline-flex ms-auto">
                                                    <div class="rating-star sm block my-rating-5" data-stars="2s">
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-white-80">
                                                <i class="fa fa-quote-left text-white-80"></i>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.
                                            </p>
                                            <a href="testimonial.html" class="btn btn-primary btn-lg">View all Testimonials</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section><!--/Section-->

        <!--Section-->
        <section class="sptb bg-white">
            <div class="container">
                <div class="section-title center-block text-center">
                    <h2>Blogs</h2>
                    <span class="sectiontitle-design"><span class="icons"></span></span>
                    <!-- <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p> -->
                </div>
                <div id="defaultCarousel" class="owl-carousel Card-owlcarousel owl-carousel-icons">


                    @foreach($posts as $item)
                    <div class="item">
                        <div class="card mb-0 overflow-hidden">
                            <div class="item7-card-img">
                                <a href="javascript:void(0);"></a>
                                <img src="{{asset($item->image)}}" alt="img" class="cover-image">
                            </div>
                            <div class="card-body p-4">
                                <div class="item7-card-desc d-flex mb-2">
                                    <a href="javascript:void(0);"><i class="fa fa-calendar-o me-2"></i>{{ Carbon\Carbon::parse($item->created_ay)->format('d-M-Y') }}</a>
                                    <div class="ms-auto">
                                        <!-- <a href="javascript:void(0);"><i class="fa fa-comment-o me-2"></i>4 Comments</a> -->
                                    </div>
                                </div>
                                <a href="{{ route('blog-details', $item->slug) }}" class="text-dark"><h3 class="font-weight-semibold"> {{ $item->title }} </h3></a>
                                <p> {!! $item->short_description !!} </p>
                                <div class="d-flex align-items-center pt-2 mt-auto">
                                    <img src="{{asset('frontend')}}/assets/images/users/male/5.jpg" class="avatar brround avatar-md me-3" alt="avatar-img">
                                    <div>
                                        <a href="#" class="text-default">{{ $item->writter }}</a>
                                        <small class="d-block text-muted">{{$item->created_at->diffForHumans()}}</small>
                                    </div>
                                    <div class="ms-auto text-muted">
                                        <!-- <a href="javascript:void(0)" class="icon d-none d-md-inline-block ms-3"><i class="fe fe-heart me-1"></i></a> -->
                                        <!-- <a href="javascript:void(0)" class="icon d-none d-md-inline-block ms-3"><i class="fa fa-thumbs-o-up"></i></a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach


                </div>
            </div>
        </section><!--/Section-->






@endsection
@section('script')
<script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM=" crossorigin="anonymous"></script>

{{-- <script>

$(document).ready(function() {

    $('.addToCart').on('click',function(){
        let id=$(this).data('id');
        let cart_count=$('#cart-count').val();
        alert(cart_count);
    //     $.ajax({
    //     url:"{{url('/add/to/cart/')}}/"+id,
    //     type:"GET",
    //     dataType:"json",
    //     success:function(data){
    //            alert(data.success)
    //            $('#cart-count').val(cart_count+1);
    //     }
    // })
    });

        // $.ajax({
        //     url: '/parties-create',
        //     method: "POST",
        //     contentType: false,
        //     processData: false,
        //     data: fd,
        //     dataType:"json",
        //     beforeSend: function() {
        //         $(document).find('span.error-text').text('');
        //     },
        //     success: function(res) {
        //         if (res.status == 200) {
        //             $('#party-modal').modal('hide');

        //             Swal.fire(
        //                 'Added',
        //                 'Party  Added Successfully!',
        //                 'success'
        //             )
        //             setTimeout(function() {
        //                 window.location.reload();
        //             }, 2000);


        //         } else if (res.status === 400) {
        //             $.each(res.errors, function(key, err_value) {
        //                 $('span.' + key + '_error').text(err_value[0]);
        //             });
        //         }

        //     }
        // });

    });
</script> --}}


@endsection
