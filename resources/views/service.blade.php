@extends('layouts.app2')

@section('content')
    <style>
        @media(max-width:600px) {
            .service-block {
                display: block !important;
                margin-bottom: 20px;
            }
        }
    </style>
    <div class="blog-header pt-5" id="banner" style="margin-top:110px;padding-bottom:50px">
        <h1 class="text-center text-dark fw-bolder">ইকমার্স মেনেজমেন্ট সফটওয়্যার </h1>
    </div>
    <div class="service-details mt-5">
        <div class="container">
            <div class="row mt-5">
                <div class="col-md-3 col-12 d-none d-lg-block">
                    <div class="services p-3">
                        @foreach ($services as $item)
                            <div class="card p-3 mb-3">
                                <a href="{{ route('service', $item->slug) }}"
                                    class="text-dark fw-bolder">{{ $item->title }}</a>
                            </div>
                        @endforeach



                    </div>
                </div>
                <div class="col-md-9 col-12">
                    <img src="{{ asset($data->image) }}" style="width:100%" alt="">
                    <div class="service-heading">
                        <h2 class="fw-bolder">{{ $data->title }}</h2>
                        <p class="mt-1">{{ $data->short_description }}</p>
                    </div>
                    <div class="row mt-5">
                        @if (!empty($data->business_plan))
                            <div class="col-md-6 col-12">
                                <h2 class="fw-bolder">ব্যবসায় পরিকল্পনা ও কৌশল</h2>
                                <p class="text-justify mt-2">{{ $data->business_plan }}</p>
                            </div>
                        @endif
                        @if ($data->service_feature)
                            <div class="col-md-6 col-12">
                                <h2 class="fw-bolder">সফটওয়ার এর বৈশিষ্ট</h2>
                                @foreach (json_decode($data->service_feature) as $item)
                                    <p class="text-justify mt-2"><span><i class="fa fa-check" aria-hidden="true"></i>
                                        </span> {{ $item }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @if (count($service_packages) > 0)
                        <div class="course-price mt-5">
                            <h2 class="fw-bolder">মূল্য নির্ধারণ</h2>
                            <div class="row mt-5">
                              @foreach ($service_packages as $item)
                              <div class="col-md-6 col- mb-3">
                                <div class="card shadow border-0 p-3" style="background-color:{{ $item->background_color }};color:{{ $item->color }}">
                                    <h4 class="text-center fw-bolder">{{ $item->title }}</h4>
                                    <h3 class="text-center fw-bolder mt-3 mb-3">{{ $item->price }}</h3>
                                    <h5 class="text-center">{{ $item->technology }}</h5>
                                    <div class="package-items p-4">
                                        @foreach (json_decode($item->feature) as $datas)
                                        <p class="mt-2"><span><i class="fa fa-check " style="color:#FF6550"
                                            aria-hidden="true"></i>
                                    </span> {{ $datas }}</p>

                                        @endforeach
                                    </div>
                                    <a href="#" class="btn btn-lg w-100 btn-warning">কিনুন </a>
                                </div>
                            </div>

                              @endforeach

                            </div>
                        </div>
                    @endif
                    <div class="cost-of-security mt-5">
                        <h2 class="fw-bolder">সিকিউরিটি খরচ (বাৎসরিক)</h2>

                        <div class="course-time mt-4">

                            <table class="table table-bordered shadow">
                                <thead>
                                    <tr class="text-center" style="background-color:#A4D3FF">

                                        <th scope="col">উদ্দেশ্য</th>
                                        <th scope="col">খরচ (বাৎসরিক)
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center">

                                       @if(!empty($data->additional_cost_one))
                                       <td>{{ $data->additional_cost_one }}</td>
                                       <td>{{ $data->cost_one }}
                                       </td>
                                       @endif

                                    </tr>
                                    <tr class="text-center">

                                        @if(!empty($data->additional_cost_two))
                                        <td>{{ $data->additional_cost_two }}</td>
                                        <td>{{ $data->cost_two }}
                                        </td>
                                        @endif

                                    </tr>
                                    <tr class="text-center">

                                        @if(!empty($data->additional_cost_three))
                                        <td>{{ $data->additional_cost_three }}</td>
                                        <td>{{ $data->cost_three}}
                                        </td>
                                        @endif

                                    </tr>
                                    <tr class="text-center">

                                        @if(!empty($data->additional_cost_four))
                                        <td>{{ $data->additional_cost_four }}</td>
                                        <td>{{ $data->cost_four}}
                                        </td>
                                        @endif

                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-5 mb-5">
                        <div class="col-md-6 col-12">
                            @if (!empty($data->support_charge))
                            <h2 class="fw-bolder">সাপোর্ট চার্জ (২৪ ঘন্টা)</h2>
                             @foreach(json_decode($data->support_charge) as $sp)
                             <p class="text-justify mt-2"><span><i class="fa fa-check" aria-hidden="true"></i>
                             </span> {{ $sp }}</p>


                             @endforeach
                            @endif
                        </div>
                        <div class="col-md-6 col-12">
                           @if (!empty($data->training))
                           <h2 class="fw-bolder">প্রশিক্ষণ</h2>
                           @foreach (json_decode($data->training) as $tr)
                           <p class="text-justify mt-2"><span><i class="fa fa-check" aria-hidden="true"></i>
                           </span> {{ $tr }}</p>
                           @endforeach

                           @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-12 d-none service-block">
                    <div class="services p-3">
                        @foreach ($services as $item)
                            <div class="card p-3 mb-3">
                                <a href="{{ route('service', $item->slug) }}"
                                    class="text-dark fw-bolder">{{ $item->title }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
