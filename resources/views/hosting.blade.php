@extends('layouts.app2')

@section('content')

<div class="blog-header pt-5" id="banner" style="margin-top:110px;padding-bottom:50px">
    <h1 class="text-center text-dark fw-bolder">হোস্টিং</h1>
 </div>
<div class="hostings mt-5">
    <div class="container">
        <div class="row">
           @foreach ($hostings as $data)
           <div class="col-md-4 col-12">
            <div class="card shadow border-0 p-3 mb-5" style="background-color:{{ $data->background_color }};color:{{ $data->color }}">

                  <h5 class="text-center fw-bolder mb-2">{{ $data->title }}</h5>
                  <h1 class="text-center fw-bolder text-warning">{{ $data->price }}</h1>
                  <h5 class="text-center fw-bolder">Per {{ $data->type }}</h5>
                  <div class="p-4">
                    @if (!empty($data->feature))

                    @foreach (json_decode($data->feature) as $tr)
                    <p class="text-justify mt-2"><span><i class="fa fa-check" style="color:#25AAE1" aria-hidden="true"></i>
                    </span> {{ $tr }}</p>
                    @endforeach

                    @endif
                  </div>
                  <a href="{{ route('hosting.order',$data->slug) }}" class="btn w-50 mx-auto" style="background-color: #100E43;color:white"><i class="fa fa-shopping-cart" aria-hidden="true"> Order Now</i>
                  </a>

            </div>

        </div>
           @endforeach

        </div>
    </div>
</div>

@endsection
