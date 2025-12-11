@extends('layouts.app')

@section('content')

<style>
       body, .container {
        font-family: 'Inter', sans-serif;
        color: #333;
    }

    /* Sidebar & Cards */
    .card.shadow-sm {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .card.shadow-sm:hover {
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    /* Profile Picture */
    .profile-pic img {
        border: 3px solid #007bff;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        object-fit: cover;
    }
    .profile-pic img:hover {
        transform: scale(1.08);
    }

    /* Sidebar List */
    .list-group li a {
        font-size: 1rem;
    }
    .list-group-item {
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 5px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .list-group-item a{
        font-size: 1rem;
    }
    .list-group-item:hover {
        background-color: #007bff;
        color: #fff;
        font-size: 1rem;
    }


    /* Card Header */
    .card-header {
        font-size: 1rem;
        font-weight: 600;
    }

    /* Form Fields */
    .card-body input.form-control,
    .card-body select.form-control {
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 10px 12px;
        font-size: 0.88rem;
        background-color: #fefefe;
        transition: all 0.3s ease;
    }
    .card-body input.form-control:focus,
    .card-body select.form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 10px rgba(0,123,255,0.15);
        background-color: #fff;
    }
    .card-body label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #555;
        margin-bottom: 6px;
    }

    /* Buttons */
    .btn-primary {
        border-radius: 8px;
        padding: 9px 22px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 6px 12px rgba(0,123,255,0.15);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0,123,255,0.25);
    }

    /* Alerts */
    .alert-danger {
        border-radius: 8px;
        font-size: 0.85rem;
        padding: 8px 12px;
    }
</style>

<?php
$user = Auth::user();
$settings = DB::table('settings')->first();
$sitesetting=DB::table('site_settings')->first();
$url = url('/');
?>     



{{-- // cart details --}}
<section>
    <div class="container-fluid">
        <!-- Banner Section -->
      <section>
        <div class="bannerimg position-relative" style="background: url('{{ asset('frontend/frontAssets/img/top-cover.jpg') }}') center center / cover no-repeat; height: 280px;">
        <div class="header-text d-flex align-items-center justify-content-center h-100">
            <div class="text-center text-white">
                <ol class="breadcrumb justify-content-center bg-transparent mb-0" style="font-family: 'Poppins', sans-serif;">
                    @foreach(generate_breadcrumbs() as $breadcrumb)
                        @if ($breadcrumb['url'])
                            <li class="">
                                <a href="{{ $breadcrumb['url'] }}" class="text-white-50">{{ $breadcrumb['name'] }}/</a>
                            </li>
                        @else
                            <li class="breadcrumb-item active text-white" aria-current="page">
                                {{ $breadcrumb['name'] }}
                            </li>
                        @endif
                    @endforeach
                </ol>
            </div>
        </div>
        </div>
    </section>
    
    </div>
</section>

{{-- start  main content --}}
<section>
    <div class="container">
        <div class="row py-4">
             <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4 col-md-12 mb-4">
                <div class="card  shadow-sm rounded-3">
                    <div class="card-header text-center bg-primary text-white">
                        <h4 class="mb-0">My Dashboard</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="profile-pic mb-3">
                            <span class="bg-success dots" data-bs-toggle="tooltip" title="Online"></span>
                            @if($user->image)
                                <img src="{{ asset($user->image) }}" alt="user">
                            @else
                                <img src="{{ asset('frontend/assets/images/users/female/25.jpg') }}" alt="user">
                            @endif
                        </div>
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <p class="text-muted">(ID: {{ $user->user_id }})</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li><a class="list-group-item" href="{{ route('student.information') }}">Edit Profile</a></li>
                        <li><a class="list-group-item" href="{{ route('student.change-password') }}">Change Password</a></li>
                        <li><a class="list-group-item" href="{{ route('student.my-courses') }}">My Courses</a></li>
                        <li><a class="list-group-item" href="{{ route('student.join-class') }}">Join Class</a></li>
                        <li><a class="list-group-item" href="{{ route('student.homework-submit') }}">Homework Submit</a></li>
                        <li><a class="list-group-item" href="{{ route('student.student-exam') }}">Exam</a></li>
                        <li><a class="list-group-item" href="{{ route('student.result') }}">Result</a></li>
                        <li><a class="list-group-item" href="{{ route('student.notice') }}">Notice</a></li>
                        <li><a class="list-group-item" href="{{ route('student.askaquestion') }}">Ask a Question</a></li>
                        <li><a class="list-group-item" href="{{ route('student.viewallquestions') }}">View Questions</a></li>
                        <li><a class="list-group-item" href="{{ route('student.study-material') }}">Study Material</a></li>
                        <li><a class="list-group-item" href="{{ route('student.student.order') }}">Orders</a></li>
                        <li>
                            <a class="list-group-item text-danger" href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

                 <!-- Orders List -->
            <div class="col-xl-9 col-lg-8 col-md-12">
                <div class="card shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white">
                        <h3 class="card-title mb-0" style="font-size:16px;font-weight:600;">Orders List</h3>
                    </div>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <p class="alert alert-info">{{ Session::get('success') }}</p>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-nowrap" style="font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Course Name</th>
                                        <th>Date</th>
                                        <th>Fees</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $item)
                                        <tr>
                                            <td class="text-primary">{{ $item->id }}</td>
                                            <td>{{ $item->course->title??"" }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                                            <td>{{ $item->amount }}</td>
                                            <td>
                                                @if ($item->status == 0)
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif($item->status == 2)
                                                    <span class="badge bg-danger">Canceled</span>
                                                @else
                                                    <span class="badge bg-success">Completed</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        {{-- <nav class="mt-3">
                            {{ $orders->links('pagination::bootstrap-5') }}
                        </nav> --}}
                    </div>
                </div>
            </div>
            </div>

        </div>
    </div>
</section>
<!--User Dashboard-->



@endsection


