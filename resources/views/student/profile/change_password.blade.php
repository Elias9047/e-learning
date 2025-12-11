@extends('layouts.app')

@section('content')
<div style="margin-top:100px;"></div> 

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* Sidebar hover effect */
.sidebar-menu .list-group-item a {
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    padding: 10px 12px;
}
.sidebar-menu .list-group-item a:hover,
.sidebar-menu .list-group-item.active a {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 6px;
    padding-left: 14px;
}

/* Card Design */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    font-family: 'Poppins', sans-serif;
}
.card-header {
    background: #0d6efd;
    border-radius: 12px 12px 0 0;
    padding: 15px 20px;
}
.card-header .card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
}
.form-label {
    font-weight: 500;
    font-size: 13px;
    color: #333;
}
.form-control {
    border-radius: 8px;
    font-size: 14px;
    padding: 10px;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
}
.btn-primary {
    background: #0d6efd;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: #0b5ed7;
}
</style>

<!-- Banner & breadcrumb  Section -->
@include('student.layouts.breadcrumb')






<!-- User Dashboard -->
<section class="sptb">
    <div class="container">
        <div class="row">

            <!-- Sidebar -->
            
				<div class="col-md-4">
					@include('student.layouts.sidebar')
				</div>
			

            <!-- Main Content -->
            <div class="col-md-8 py-5">
                <div class="card mb-0">
                    <div class="card-header">
                        <h3 class="card-title">Change Password</h3>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger m-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li style="font-size: 13px;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @include('student.layouts.notify')

                    <form method="post" action="{{ route('student.update-password') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" class="form-control" name="current_password" required>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@stop
