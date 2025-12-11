@extends('admin.layouts.app')
@section('title')
    <title>RealState message</title>
@endsection
@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">RealState message</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">RealState message</a></li>
                                <li class="breadcrumb-item active">All message</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>     
            <!-- end page title -->

            @include('admin.layouts.notify')

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>name</th>
                                         <th>email</th>
                                        <th>phone</th>
                                        <th>message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($realState_msgs as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td> {{ $item->email}} </td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->message }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div> <!-- end card body -->
                    </div> <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

    @include('admin.layouts.footer')
</div>

@endsection
