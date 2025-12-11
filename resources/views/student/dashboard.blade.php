@extends('layouts.app')

@section('content')

<!-- Custom Premium Styling -->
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

<section class="sptb">
    <div class="container my-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4 col-md-12 mb-4">
                <div class="card shadow-sm rounded-3">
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
                        <li><a class="list-group-item" href="{{ route('student.courseVideo') }}">Course video</a></li>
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

            <!-- Main Content -->
            <div class="col-xl-9 col-lg-8 col-md-12">
                <div class="card shadow-sm rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Information</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @include('student.layouts.notify')

                        <form method="post" action="{{ route('student.update-profile') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">User ID</label>
                                    <input type="text" class="form-control" value="{{ $user->user_id }}" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">NID</label>
                                    <input type="text" name="nid" value="{{ $user->nid }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Father's Name</label>
                                    <input type="text" name="father_name" value="{{ $user->father_name }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mother's Name</label>
                                    <input type="text" name="mother_name" value="{{ $user->mother_name }}" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" value="{{ $user->address }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">District</label>
                                    <select class="form-control" name="district_id" required>
                                        <option value="">--Select--</option>
                                        @foreach($districts as $item)
                                            <option value="{{ $item->id }}" {{ $user->district_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Thana/Upazilla</label>
                                    <select class="form-control" name="thana_id" required>
                                        <option value="">--Select--</option>
                                        @foreach($thanas as $item)
                                            <option value="{{ $item->id }}" {{ $user->thana_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Upload Image</label>
                                    <input class="form-control" type="file" name="image">
                                    @if($user->image)
                                        <a href="{{ asset($user->image) }}" target="_blank">
                                            <img src="{{ asset($user->image) }}" class="mt-2 rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
