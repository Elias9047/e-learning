@extends('layouts.app')

@section('content')

   

 <!-- Banner Section -->
@include('student.layouts.breadcrumb')


    <!--User Dashboard-->
    <section class="sptb mt-5">
        <div class="container">
            <div class="row">

                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="card mb-0">
                        <div class="card-header">
                            <h3 class="card-title"> Notice Description </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Batch</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $course->title ?? 'N/A' }}</td>
                                            <td>{{ $batch->name ?? 'N/A' }}</td>
                                            <td>{!! $notice->description ?? 'No Description' !!}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section><!--/User Dashboard-->

@stop
