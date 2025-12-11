@extends('layouts.app')
@section('content')

<style>
    /* Fix: Banner overlap issue */
  
    .page-top {
        padding: 130px 0 90px 0;
        position: relative;
        color: #fff;
        text-align: center;
        z-index: 1;
    }

    /* Dark overlay */
    .page-top::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
    }

    /* Breadcrumb */
    .page-top-wrap ul {
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .page-top-wrap ul li a {
        color: #fff;
        font-weight: 500;
    }

    /* Event Card */
    .event-card {
        border-radius: 10px;
        overflow: hidden;
        transition: all .3s ease;
    }
    .event-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }

    .event-card img {
        height: 230px;
        object-fit: cover;
    }
</style>


<!-- main content start -->
<main>

    <!-- BANNER -->
    <section class="page-top margin-top"
        style="
            background-image: url({{ asset('frontend/frontAssets/img/top-cover.jpg') }});
            background-size: cover;
            background-position: center;
        ">
        <div class="page-top-wrap">
            <h1 class="heading text-light">Our Events</h1>

            <ul>
                <li><a href="#" class="link">Home</a></li>
                <li><i class="fa-solid fa-angle-right mx-2"></i></li>
                <li><a href="#" class="link">Events</a></li>
            </ul>
        </div>
    </section>


    <!-- EVENTS -->
    <section class="events bg-light section-padding" style="padding: 70px 0;">
        <div class="container">
            <div class="section-top text-center mb-4">
                <h5 class="section-heading">Upcoming Events</h5>
                <h1 class="section-title">Join us to build your career</h1>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis.
                </p>
            </div>

            <div class="row g-3 g-md-4 row-cols-1 row-cols-md-2 row-cols-xl-3">

                @foreach ($events as $item)
                <div class="col">
                    <div class="card event-card">

                        <img src="{{ asset($item->image) }}" class="card-img-top" alt="">

                        <div class="card-body">
                            
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $item->location }}</small>
                                <div>
                                    <small class="text-muted">{{ $item->start_time }}</small>
                                    <small class="mx-1">|</small>
                                    <small class="text-muted">{{ $item->start_date }}</small>
                                </div>
                            </div>

                            <h5 class="mt-2 mt-md-3">
                                <a href="#" class="card-title">{{ $item->title }}</a>
                            </h5>

                            @php
                                $max = 150;
                                $plainText = strip_tags($item->description);
                                $short = Str::limit($plainText, $max, '...');
                            @endphp

                            <p id="desc-{{ $item->id }}">
                                {!! nl2br($short) !!}
                                @if (strlen($plainText) > $max)
                                    <a href="javascript:void(0)" onclick="showFullDesc({{ $item->id }})">Read more</a>
                                @endif
                            </p>

                            <div id="full-desc-{{ $item->id }}" style="display:none;">
                                {!! $item->description !!}
                                <a href="javascript:void(0)" onclick="hideFullDesc({{ $item->id }})">Show less</a>
                            </div>

                            <a href="{{ route('contact.us') }}" class="btn btn-primary mt-3">Book Now</a>

                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>
</main>
<!-- main content end -->

@endsection


<script>
function showFullDesc(id) {
    document.getElementById('desc-' + id).style.display = 'none';
    document.getElementById('full-desc-' + id).style.display = 'inline';
}
function hideFullDesc(id) {
    document.getElementById('desc-' + id).style.display = 'inline';
    document.getElementById('full-desc-' + id).style.display = 'none';
}
</script>
