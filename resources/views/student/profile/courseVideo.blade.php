@extends('layouts.app')

@section('content')

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

@include('student.layouts.breadcrumb')

<style>
/* Sidebar hover effect */
.sidebar-menu .list-group-item a {
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    font-size: 0.95rem;
}
.sidebar-menu .list-group-item a:hover,
.sidebar-menu .list-group-item.active a {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 6px;
    padding-left: 18px;
}

/* Course Video Section */
.courseVideo-section {
    background: #f9fbfd;
    padding: 50px 25px;
    border-radius: 12px;
    font-family: 'Poppins', sans-serif;
}
.courseVideo-section .section-top h5 {
    font-weight: 600;
    color: #0d6efd;
    letter-spacing: 1px;
}
.courseVideo-section .section-title {
    color: #6c757d;
    font-size: 0.95rem;
}
.courseVideo-card {
    transition: all 0.4s ease;
    border-radius: 12px;
    overflow: hidden;
}
.courseVideo-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
.courseVideo-card iframe {
    border: none;
    border-radius: 8px 8px 0 0;
}
.courseVideo-card .card-body {
    background: #fff;
    padding: 15px;
}
.courseVideo-card .card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-top: 10px;
}
</style>

<div class="row">
    <!-- Sidebar -->
    <div class="col-md-4" style="background-color: #f9fbfd">
        @include('student.layouts.sidebar')
    </div>

    <!-- Main Content -->
    <div class="col-xl-8 col-lg-12 col-md-12">
        <section class="courseVideo-section">
            <div class="section-top text-center mb-5">
                <h5 class="section-heading text-uppercase fw-bold">My Course Videos</h5>
            </div>

            @if($courseVideos->count() > 0)
                <div class="row g-4 justify-content-center">
                    @foreach($courseVideos as $courseVideo)
                        <div class="col-md-6 col-sm-12"> <!-- Desktop 2 per row, mobile full width -->
                            <div class="card courseVideo-card shadow-sm border-0 h-100">
                                <div class="ratio ratio-16x9" style="min-height: 300px;"> <!-- Video height -->
                                    @if($courseVideo && $courseVideo->video_link)
                                        {!! $courseVideo->video_link !!}
                                    @else
                                        <p class="text-muted text-center p-4">No video available</p>
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <h4 class="card-title text-dark">{{ $courseVideo->title }}</h4>
                                    @if($courseVideo->short_description)
                                        <p class="text-muted small">{{ Str::limit($courseVideo->short_description, 120) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">😔 You haven’t purchased any courses yet!</h5>
                    <a href="{{ route('courses') }}" class="btn btn-primary mt-3">Browse Courses</a>
                </div>
            @endif
        </section>
    </div>
</div>

@stop
