@extends('admin.layouts.app')
@section('title')
    <title>Discount Request</title>
@endsection
@section('content')


        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0 font-size-18">Discount Request</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Messages</a></li>
                                        <li class="breadcrumb-item active">All Discount Requests</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->



                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">


                    				@include('admin.layouts.notify')


                                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Sending Time</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Course</th>
                                                <th>Mentor Name</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>


                                        <tbody>

                                        	@foreach($datas as $key => $item)
                                            <tr>
                                                <td> {{ $key + 1 }} </td>
                                                <td> {{ Carbon\Carbon::parse($item->created_at)->format('d-M-Y') }} </td>
                                                <td> {{ $item->name }} </td>
                                                <td> {{ $item->phone }} </td>
                                                <td> {{ $item->course->title ??'' }} </td>
                                                <td> {{ $item->mentor_id }} </td>
                                                <td> {{ $item->note }} </td>



                                            </tr>
                                            @endforeach

                                        </tbody>
                                    </table>


                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->


                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            @include('admin.layouts.footer')

        </div>





@endsection
