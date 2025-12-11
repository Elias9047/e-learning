@extends('admin.layouts.app')
@section('title')
    <title>Add About</title>
@endsection
@section('content')


    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 font-size-18">Add About</h4>

                        </div>
                    </div>
                </div>
                <!-- end page title -->


                @include('admin.layouts.notify')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">

                                <form method="post" action="{{ route('admin.about.store') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="simpleinput">Introduction</label>
                                                <input type="text" name="introduction" id="simpleinput" class="form-control"
                                                    value="{{ old('introduction') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="simpleinput">Our Vision</label>
                                                <textarea name="vision" class="form-control summernote"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="simpleinput">Our Mission</label>
                                                <textarea name="mission" class="form-control summernote"></textarea>

                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Image</label>
                                                <input type="file" name="image" id="simpleinput" class="form-control">
                                            </div>
                                        </div>

                                         <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="simpleinput">Title</label>
                                                <input type="text" name="title" id="simpleinput" class="form-control"
                                                    value="{{ old('title') }}" >
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Offline Image</label>
                                                <input type="file" name="offline_image" id="simpleinput" class="form-control">
                                                <input type="text" name="offline_course" placeholder="offline_course title" id="simpleinput" class="form-control mt-2"
                                                    value="{{ old('offline_course') }}">
                                                
                                            </div>
                                        </div>

                                         <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Online Image</label>
                                                <input type="file" name="online_image" id="simpleinput" class="form-control">
                                                <input type="text" name="online_course" placeholder="online_course title" id="simpleinput" class="form-control mt-2"
                                                    value="{{ old('online_course') }}">
                                            </div>
                                        </div>

                                         <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Record Image</label>
                                                <input type="file" name="record_image" id="simpleinput" class="form-control">
                                                <input type="text" name="record_classes" placeholder="record_classes title" id="simpleinput" class="form-control mt-2"
                                                    value="{{ old('record_classes') }}">
                                            </div>
                                        </div>

                                             <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Certifications</label>
                                                <input type="file" name="certificate_image" id="simpleinput" class="form-control">
                                                <input type="text" name="certification" placeholder="certification title" id="simpleinput" class="form-control mt-2"
                                                    value="{{ old('certification') }}">
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="simpleinput">Status</label>
                                                <select name="status" class="form-control" id="">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                            </div>

                                        </div>

                                    </div>


                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>


                                </form>
                            </div>
                            <!-- end card-body-->
                        </div>
                        <!-- end card -->

                    </div> <!-- end col -->



                </div>
                <!-- end row-->






            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        @include('admin.layouts.footer')

    </div>
    <!-- end main content-->


@stop
