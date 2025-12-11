@extends('admin.layouts.app')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row mb-4">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold">Dashboard</h4>
                    <ol class="breadcrumb mb-0 bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="#">Lunoz</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3">
                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-1">Students</h6>
                            <h2 class="fw-bold mb-0">{{$students}}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-1">Course Purchase</h6>
                            <h2 class="fw-bold mb-0">{{$purchase}}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-1">Today Students</h6>
                            <h2 class="fw-bold mb-0">{{$today_student}}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-1">Today Purchase</h6>
                            <h2 class="fw-bold mb-0">{{$today_purchase}}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Purchases & Latest Students -->
            <div class="row mt-4 g-3">
                <div class="col-xl-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Recent Purchases</h5>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Student</th>
                                            <th>Student ID</th>
                                            <th>Purchase By</th>
                                            <th>Course</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latest_purchase as $item)
                                            @php
                                                $user = App\Models\User::where('user_id',$item->student_id)->first();
                                            @endphp
                                            <tr>
                                                <td>{{$user->name ?? ''}}</td>
                                                <td>{{$user->user_id}}</td>
                                                <td><span class="badge bg-success">{{$item->admin_id}}</span></td>
                                                <td>{{$item->course->title ?? ''}}</td>
                                                <td>{{$item->item_price ?? ''}}</td>
                                                <td>{{$item->created_at->format('d M, Y')}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Latest Students -->
                <div class="col-xl-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Latest Students</h5>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Refer By</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latest_students as $item)
                                            <tr>
                                                <td>{{$item->name}}</td>
                                                <td>{{$item->phone}}</td>
                                                <td>{{$item->contact_person}}</td>
                                                <td>{{$item->created_at->format('d M, Y')}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div>
    @include('admin.layouts.footer')
</div>
@endsection
