@extends('admin.layouts.app')
@section('title')
    <title>Edit Course Video</title>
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
                        <h4 class="mb-0 font-size-18">Edit Course Video</h4>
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

                            <form method="POST" action="{{ route('admin.courseVideo.update', $courseVideo->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <!-- Course Select -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="simpleinput">Course</label>
                                            <select name="course_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($courses as $item)
                                                    <option value="{{ $item->id }}" {{ $item->id == $courseVideo->course_id ? 'selected' : '' }}>
                                                        {{ $item->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="simpleinput">Title</label>
                                            <input type="text" name="title" id="simpleinput" class="form-control" value="{{ old('title', $courseVideo->title) }}">
                                        </div>
                                    </div>

                                    <!-- Video Link -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="simpleinput">Video Link (YouTube Embed URL)</label>
                                            <input type="text" name="video_link" id="simpleinput" class="form-control" value="{{ old('video_link', $courseVideo->video_link) }}">
                                            <small class="text-muted">👉 Example: https://www.youtube.com/embed/VIDEO_ID</small>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="simpleinput">Status</label>
                                            <select name="status" class="form-control">
                                                <option value="1" {{ $courseVideo->status == 1 ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ $courseVideo->status == 0 ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                                <a href="{{ route('admin.courseVideo.index') }}" class="btn btn-secondary waves-effect waves-light">Back</a>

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
