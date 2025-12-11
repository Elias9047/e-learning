@extends('layouts.app')

@section('content')
    <style>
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
    </style>
    <!-- Banner Section -->
    <section class="page-top margin-top"
        style="
            background-image: url({{ asset('frontend/frontAssets/img/top-cover.jpg') }});
            background-size: cover;
            background-position: center;
        ">
        <div class="page-top-wrap text-center text-white">
            <h1 class="heading text-light">Services</h1>
            <ul class="d-flex justify-content-center">
                <li><a href="/" class="link text-white">Home</a></li>
                <li><span class="mx-2"><i class="fa-solid fa-angle-right"></i></span></li>
                <li><a href="#" class="link text-white">Service</a></li>
            </ul>
        </div>
    </section>
<!-- our-services start  -->
        <section class="our-services section-padding mt-5">
            <div class="container">
                <div class="section-top text-center mb-5">
                    <h5 class="section-heading">Our Services</h5>
                    <h1 class="section-title">Utilze Our Services</h1>
                    <p class="text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?</p>
                </div>

                <div class="row g-3 g-md-4 row-cols-2 row-cols-lg-3">
                  @foreach($services as $item)
                    <div class="col">
                        <div class="service-card borde rounded">
                            <img src="{{ asset($item->image ??'')}}" style="width:100%;height:auto" class="service-icon" alt="...">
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


@endsection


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