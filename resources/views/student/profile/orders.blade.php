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
                {{-- Main content --}}
                    <div class="col-xl-8 py-5 col-lg-12 col-md-12">

                        <div class="card mb-0">
                            <div class="card-header bg-primary">
                                <h3 class="card-title text-white">Orders List</h3>
                            </div>
                            @if (Session::has('success'))
                                <p class="alert alert-info">{{ Session::get('success') }}</p>
                            @endif
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover text-nowrap">
                                        <thead>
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
                                                    <td>{{ $item->course->title ?? "" }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                                                    <?php
                                                    $orderr = DB::table('orders')
                                                        ->where('id', $item->id)
                                                        ->first();
                                                    ?>
                                                    <td>{{ $orderr->amount }}</td>
                                                    <td>
                                                        @if ($item->status == 0)
                                                            <a href="javascript:void(0);"
                                                                class="text-primary badge badge-warning">Pending</a>
                                                        @elseif($item->status == 2)
                                                            <a href="javascript:void(0);"
                                                                class="text-danger badge badge-danger">Canceled</a>
                                                        @else
                                                            <a href="javascript:void(0);"
                                                                class="text-success badge badge-success">Approved</a>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <ul class="pagination">
                                    <li class="page-item page-prev disabled">
                                        <a class="page-link" href="javascript:void(0);" tabindex="-1">Prev</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="javascript:void(0);">1</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                                    <li class="page-item page-next">
                                        <a class="page-link" href="javascript:void(0);">Next</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
        </div>






@stop
