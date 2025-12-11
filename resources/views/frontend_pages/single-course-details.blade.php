@extends('layouts.app')

@section('content')

<main>
    <div class="container-fluid">
            <section class="course-info-top text-white d-flex mt-2  align-items-center"
    style="
        background-image: url({{ asset('frontend/frontAssets/') }}/img/top-cover.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        padding-top: 50px;
        padding-bottom: 50px;
    ">

    <div class="container-fluid px-5">
        <div class="admission-wrap d-flex align-items-center">
            <div class="row g-4 g-md-5 align-items-center w-100">

                <div class="col-lg-7 col-xl-8">
                    <span class="badge bg-warning text-dark px-2 py-1 shadow-sm" style="font-size: 0.8rem;">Live Course</span>
                    <h1 class="fw-bold mt-2" style="font-size: 2.5rem;">{{ $data->title }}</h1>
                    <p class="mt-1 pe-lg-5" style="font-size: 1rem;">{{ $data->short_description ?? $data->title }}</p>

                    <div class="mb-3">
                        <span class="me-2 text-light" style="font-size: 0.9rem;">Course Fee:</span>
                        <h2 class="d-inline fw-bold" style="font-size: 1.5rem;color:#FF6D4D">{{ $data->price }} Tk</h2>
                        <span class="ms-2 d-inline text-decoration-line-through text-light opacity-75" style="font-size: 0.9rem;">
                            {{ $data->regular_price }} Tk
                        </span>
                    </div>
                    
                    {{-- <button class="btn btn-sm btn-warning fw-bold px-3 shadow-sm" style="font-size: 0.9rem;">
                        <i class="fa fa-shopping-cart me-1"></i> Enrol Now
                    </button>
                    <button class="btn btn-sm btn-outline-light px-3 ms-2 shadow-sm" style="font-size: 0.9rem;">
                        <i class="fa fa-users me-1"></i> Join Free Seminar
                    </button> --}}
                </div>

                <div class="col-lg-5 col-xl-4">
                    <div class="row g-2 row-cols-2 mt-2 mt-lg-0">

                        <div class="col">
                            <div class="card course-info-card border-0 d-flex flex-column justify-content-center align-items-center" style="background: #c2dcff; height: 100px;">
                                <h6 class="text-center text-dark fw-bold" style="font-size: 0.8rem;">Batch No.</h6>
                                <h4 class="fw-bold text-center text-primary mb-0" style="font-size: 1.1rem;">{{ $data->batch->name ??"#" }}</h4>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card course-info-card border-0 d-flex flex-column justify-content-center align-items-center" style="background: #ffcdc2; height: 100px;">
                                <h6 class="text-center text-dark fw-bold" style="font-size: 0.8rem;">Start Date</h6>
                                <h4 class="fw-bold text-center text-danger mb-0" style="font-size: 1.1rem;">{{ \Carbon\Carbon::parse($data->admission_starting_date)->format('Y-m-d') }}
                                </h4>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card course-info-card border-0 d-flex flex-column justify-content-center align-items-center" style="background: #ffcdc2; height: 100px;">
                                <h6 class="text-center text-dark fw-bold" style="font-size: 0.8rem;">Duration</h6>
                                <h4 class="fw-bold text-center text-danger mb-0" style="font-size: 1.1rem;">{{ $data->course_duration }} Months</h4>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card course-info-card border-0 d-flex flex-column justify-content-center align-items-center" style="background: #c2dcff; height: 100px;">
                                <h6 class="text-center text-dark fw-bold" style="font-size: 0.8rem;">Classes</h6>
                                <h4 class="fw-bold text-center text-primary mb-0" style="font-size: 1.1rem;">{{ $data->day ?? 0 }}</h4>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card course-info-card p-1 border-0 text-white text-center fw-bold d-flex flex-column justify-content-center align-items-center"
                                style="background-color: #FF6D4D; font-size: 0.8rem; height: 100px;">
                                <i class="fa fa-chalkboard-teacher d-block" style="font-size: 1.2rem;"></i>
                                Support Class
                            </div>
                        </div>

                        <div class="col">
                            <div class="card course-info-card p-1 border-0 text-white text-center fw-bold d-flex flex-column justify-content-center align-items-center"
                                style="background-color: #FF6D4D; font-size: 0.8rem; height: 100px;">
                                <i class="fa fa-video d-block" style="font-size: 1.2rem;"></i>
                                Record Video Access
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- End Top section --}}
<section class="course-details py-5">
    <div class="container-fluid px-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <img src="{{ asset($data->image ?? null)}}" class="w-100 rounded shadow mb-4" alt="Course Image">

                <h2 class="fw-bold text-dark" style="font-size: 2rem;">{{ $data->title }}</h2>
                <p class="text-muted" style="font-size: 1rem;">{{ $data->short_description ?? null}}</p>

                <hr class="my-4">

                <h3 class="fw-semibold mb-3" style="font-size: 1.5rem;">কোর্স মডিউল</h3>
                <p style="font-size: 0.95rem;">{!! $data->description !!}</p>

                <h3 class="fw-semibold mt-5 mb-3" style="font-size: 1.5rem;">ক্লাসের সময়</h3>
                <table class="table table-bordered shadow-sm text-center" style="font-size: 0.95rem;">
                    <thead class="bg-light">
                        <tr>
                            <th>সাপ্তাহিক</th>
                            <th>কোর্স সময়কাল</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $data->day ?? null}} দিন</td>
                            <td>{{ $data->course_duration ?? null}} মাস</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-5" style="font-size: 0.95rem;">
                    {!! $data->description_long ?? null !!}
                </div>

                <h3 class="fw-semibold mt-5 mb-3" style="font-size: 1.5rem;">Curriculum</h3>
                @if($datas != '')
                    @foreach($datas as $item)
                        @if($data->id == $item->course_id)
                            <div class="accordion mb-3" id="accordion{{$item->id}}">
                                <div class="accordion-item shadow-sm">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-semibold" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse{{$item->id}}" style="font-size: 1rem;">
                                            ক্লাস {{$item->class ?? null}}
                                        </button>
                                    </h2>
                                    <div id="collapse{{$item->id}}" class="accordion-collapse collapse show">
                                        <div class="accordion-body" style="font-size: 0.95rem;">
                                            @php $lessons = json_decode($item->lesson); @endphp
                                            @foreach($lessons as $lesson)
                                                <p><i class="fa fa-play-circle text-primary me-2"></i>{{ $lesson }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <div class="col-lg-4">
                <div class="p-4 bg-light rounded shadow-sm mb-4" style="font-size: 0.9rem;">
                    <h6>Category: <span class="fw-bold">{{ $data->category->name ?? null}}</span></h6>
                    <h6 class="mt-2">Reviews:
                        <span class="text-warning">
                            @for($i=0;$i<5;$i++) <i class="fa fa-star"></i> @endfor
                        </span>
                    </h6>
                    <h6 class="mt-2">Price: <span class="fw-bold">{{ $data->price }}</span></h6>

                    <a class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#exampleModal" style="font-size: 0.9rem;">
                        {{ $data->discount_percent }}% ডিস্কাউন্ট নিন
                    </a>
                                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('discount.request') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Discount Request Form</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Hidden Course ID -->
                                <input type="hidden" name="course_id" value="{{ $data->id }}">

                                <!-- Name Field -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>

                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone" required>
                                </div>
                                <!-- Mentor ID Field -->
                                <div class="mb-3">
                                    <label for="mentor_id" class="form-label">Mentor Name</label>
                                    <input type="text" class="form-control" id="mentor_id" name="mentor_id" required>
                                </div>
                                <!-- Note Field -->
                                <div class="mb-3">
                                    <label for="note" class="form-label">Note</label>
                                    <textarea class="form-control" id="note" name="note" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
                   @if (!Auth::user())
                    <a href="{{ route('register')}}" class="btn btn-warning text-dark fw-bold w-100 mt-2" style="font-size: 0.9rem;">
                        Register Now <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                    @else
                    <a href="{{ route('add.to.cart', $data->id)}}" class="btn btn-warning text-dark fw-bold w-100 mt-2" style="font-size: 0.9rem;">
                        Enrol Now <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                    @endif
                </div>

                <div class="p-4 bg-white shadow rounded-3 mb-4 border feature-box" style="font-size: 0.9rem;">
                    <h5 class="fw-bold mb-4 text-center text-primary" style="font-size: 1.2rem;">
                        <i class="fa fa-star me-2 text-warning"></i> Course Features
                    </h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-3 feature-item">
                            <span class="icon-box bg-primary text-white me-3">
                                <i class="fa fa-clock"></i>
                            </span>
                            <span class="fw-semibold">সময়কাল :</span>
                            <span class="ms-2">{{ $data->course_duration }} মাস</span>
                        </li>
                        <li class="d-flex align-items-center mb-3 feature-item">
                            <span class="icon-box bg-success text-white me-3">
                                <i class="fa fa-graduation-cap"></i>
                            </span>
                            <span class="fw-semibold">দক্ষতা :</span>
                            <span class="ms-2">বিগেনার</span>
                        </li>
                        <li class="d-flex align-items-center mb-3 feature-item">
                            <span class="icon-box bg-info text-white me-3">
                                <i class="fa fa-language"></i>
                            </span>
                            <span class="fw-semibold">ভাষা :</span>
                            <span class="ms-2">বাংলা</span>
                        </li>
                        <li class="d-flex align-items-center mb-3 feature-item">
                            <span class="icon-box bg-warning text-white me-3">
                                <i class="fa fa-users"></i>
                            </span>
                            <span class="fw-semibold">শিক্ষার্থী :</span>
                            <span class="ms-2">{{ $data->student_or_pro }}</span>
                        </li>
                        <li class="d-flex align-items-center feature-item">
                            <span class="icon-box bg-danger text-white me-3">
                                <i class="fa fa-tasks"></i>
                            </span>
                            <span class="fw-semibold">এসাইনমেন্ট :</span>
                            <span class="ms-2">{{ $data->assessments }}</span>
                        </li>
                    </ul>
                </div>

                <div class="p-4 bg-light shadow-sm rounded text-center" style="font-size: 0.9rem;">
                    <img src="{{ asset($data->teacher->user->image ?? null) }}" class="rounded-circle mb-3" width="80" height="80" alt="Teacher Image">
                    <h6 class="fw-bold" style="font-size: 1.1rem;">{{ $data->teacher->user->name ?? null }}</h6>
                    <small class="text-muted">{{ $data->teacher->qualification ?? null}}</small>
                    <p class="mt-2" style="font-size: 0.9rem;">{{ $data->teacher->description ?? null}}</p>
                </div>
            </div>
        </div>
    </div>
</section>
    </div>
</main>
@endsection