@extends('layouts.app')

@section('content')

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Banner Section -->
@include('student.layouts.breadcrumb')

<style>
/* Sidebar hover effect */
.sidebar-menu .list-group-item a {
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
}
.sidebar-menu .list-group-item{
    padding:10px;
}

.sidebar-menu .list-group-item a:hover,
.sidebar-menu .list-group-item.active a {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 5px;
    padding-left: 10px;
}
</style>
<!-- Dashboard Section -->
            <div class="row">
                <div class="col-md-4">
            @include('student.layouts.sidebar')
        </div>
    <!-- Main Content -->
            <div class=" col-md-8 py-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h3 style='color:white' class="card-title mb-0">My Active Courses</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 text-nowrap align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Course</th>
                                        <th>Category</th>
                                        <th>Fees</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $item)
                                    @php
                                        $course = DB::table('courses')->where('id', $item->item_id)->first();
                                        $category = DB::table('categories')->where('id', $course->category_id??"")->first();
                                    @endphp
                                    <tr>
                                        <td>#{{ $item->order_id }}</td>
                                        <td class="d-flex align-items-center">
                                            {{-- <img src="{{ $course->image ? asset($course->image ) : asset('frontend/assets/images/default-course.jpg') }}" alt="Course" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;"> --}}
                                            <div>
                                                <h6 class="mb-1">{{ $course->title ?? '' }}</h6>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($course->created_at ??"")->format('d M Y') }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $category->name ?? '' }}</td>
                                        <td class="fw-bold">{{ $course->price ?? '' }}/-</td>
                                        <td>
                                            @if($item->status == 1)
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            </div>
@stop
