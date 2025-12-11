@extends('realstate_layouts.master')

@section('content')
<style>
    .download-btn {
        width: 200px;
        padding: 10px;
        background-color: black;
        color: aliceblue;
        font-size: 16px;
        text-align: center;
        display: inline-block;
        text-decoration: none;
    }

    .download-btn:hover {
        background: orange;
        transition: all 0.3s cubic-bezier(0.075, 0.82, 0.165, 1);
    }

    .title-section {
        font-size: 20px;
        font-family: sans-serif;
    }

    .price {
        color: coral;
    }

.sticky-form {
    position: sticky;
    top: 120px;
    z-index: 999;
}


.container-fluid, .row {
    overflow: visible !important;
}


</style>

<div class="container-fluid" style="margin-top: 130px;">
    <div class="row">
        <div class="col-md-12">
            <div class="title-section">
                <div class="title">
                    {{ $realState->title }}
                </div>
                BDT : <span class="price"> {{ $realState->price }}</span><br>
                <span class="property-address">
                    <i class="fas fa-map-marker-alt fa-xs"></i>  {{ $realState->location }}
                </span>
                <br><br>
                <div class="text-center download-btn">
                    <a class=" text-white" href="#">Download Brochure</a>
                </div>
            </div>
            <br>
        </div>

        {{-- Left side content --}}
        <div class="col-md-8">

                    <div class="">
                        <img src="{{ asset($realState->image) }}" class="d-block w-100" alt="...">
                    </div>

            {{-- Property Info --}}
            <div class="property-info p-4 mt-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Property Type</h5>
                            <h6 class="text-center text-dark">{{ $realState->property_type }}</h6>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Property Location</h5>
                            <h6 class="text-center text-dark">  {{ $realState->location }}</h6>
                        </div>
                    </div>
                    <hr>
                    {{-- <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Size</h5>
                            <h6 class="text-center text-dark">{{ $realState->size }} sqft</h6>
                        </div>
                    </div>
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Completion Year</h5>
                            <h6 class="text-center text-dark"> {{ $realState->completion_year }}</h6>
                        </div>
                    </div>
                    <hr>
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Bedroom</h5>
                            <h6 class="text-center text-dark">{{ $realState->bedroom }}</h6>
                        </div>
                    </div>
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Bathroom</h5>
                            <h6 class="text-center text-dark">{{ $realState->bathroom }}</h6>
                        </div>
                    </div>
                    <hr>
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Balcony</h5>
                            <h6 class="text-center text-dark">{{ $realState->balcony }}</h6>
                        </div>
                    </div>
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Lift</h5>
                            <h6 class="text-center text-dark">{{ $realState->lift }}</h6>
                        </div>
                    </div>
                    <hr> --}}
                    {{-- <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Parking</h5>
                            <h6 class="text-center text-dark">{{ $realState->parking }}</h6>
                        </div>
                    </div> --}}
                    <div class="col-md-6 mt-3">
                        <div class="stat_box p-2">
                            <h5 class="text-center text-success">Purpose</h5>
                            <h6 class="text-center text-dark">{{ $realState->purpose }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-5">

            {{-- Description --}}
            <div class="property-description mb-5">
                <h5>Description</h5>
                 <pre></pre><p style="white-space: pre-line;">
                    {!! nl2br($realState->description) !!}
                </p></pre>
            </div>

            <hr class="mt-5 mb-5">

            {{-- Features --}}
            <div class="property-description mb-5">
                <h5>Features</h5>
                <ul>
                    {{-- <li>Property Size:     {{ $realState->size }}</li> --}}
                    <li>Location :     {{ $realState->location }}</li>
                    <li>Proportional Land Ratio: {{ $realState->size }}</li>
                    {{-- <li>Bedrooms:     {{ $realState->bedroom }}</li>
                    <li>Bathrooms:    {{ $realState->bathroom }}</li>
                    <li>Balconies:     {{ $realState->balcony }}</li> --}}
                    <li>Drawing, Dining, Family Living, Equipped Kitchen & Staff Facilities</li>
                    <li>Parking Space:  {{ $realState->parking }}</li>
                    {{-- <li>Lift:  {{ $realState->lift }}</li> --}}
                    <li>All Utilities Ready</li>
                    <li>24/7 Security Guards and CCTV</li>
                </ul>
            </div>

            <hr class="mt-5 mb-5">

            {{-- Floor Plan --}}
            <div class="property-description mb-5">
                <h5>Floor Plan</h5>
                <p>Project ID:{{ $realState->id }}</p>
            </div>
        </div>



        {{-- Right side - Contact form --}}


        <div class="col-md-4">
            <div class=" sticky-form">
                <div class="agent-contact mb-4 ">
                    <div class="agent-contact-inner bg-dark p-4">
                             @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                        <form action="{{ route('realState_msg') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <h6 class="text-white">Ask About this Property</h6>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="name" placeholder="Your Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Your Email Address">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="phone" placeholder="Your Phone Number">
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="3" name="message" placeholder="Write Message"></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="flexCheckDefault">
                                <label class="form-check-label text-white" for="flexCheckDefault">
                                    I hereby agree for processing my personal data
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary d-grid">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
