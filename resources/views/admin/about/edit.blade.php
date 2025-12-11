@extends('admin.layouts.app')

@section('title')
    <title>Edit About</title>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Edit About</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                                <li class="breadcrumb-item active">Edit About</li>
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

                            <form action="{{ route('admin.about.update', $about->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <div class="col-md-12 mb-3">
                                        <label for="introduction">Introduction</label>
                                        <input type="text" name="introduction" class="form-control" value="{{ old('introduction',$about->introduction) }}" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="vision">Our Vision</label>
                                        <textarea name="vision" class="form-control summernote">{{ old('vision',$about->vision) }}</textarea>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="mission">Our Mission</label>
                                        <textarea name="mission" class="form-control summernote">{{ old('mission',$about->mission) }}</textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="image">Image</label><br>
                                        @if($about->image)
                                            <img src="{{ asset($about->image) }}" width="100" class="mb-2"><br>
                                        @endif
                                        <input type="file" name="image" class="form-control">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title',$about->title) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="offline_image">Offline Image</label><br>
                                        @if($about->offline_image)
                                            <img src="{{ asset($about->offline_image) }}" width="100" class="mb-2"><br>
                                        @endif
                                        <input type="file" name="offline_image" class="form-control mt-1">
                                        <input type="text" name="offline_course" class="form-control mt-2" placeholder="Offline course title" value="{{ old('offline_course',$about->offline_course) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="online_image">Online Image</label><br>
                                        @if($about->online_image)
                                            <img src="{{ asset($about->online_image) }}" width="100" class="mb-2"><br>
                                        @endif
                                        <input type="file" name="online_image" class="form-control mt-1">
                                        <input type="text" name="online_course" class="form-control mt-2" placeholder="Online course title" value="{{ old('online_course',$about->online_course) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="record_image">Record Image</label><br>
                                        @if($about->record_image)
                                            <img src="{{ asset($about->record_image) }}" width="100" class="mb-2"><br>
                                        @endif
                                        <input type="file" name="record_image" class="form-control mt-1">
                                        <input type="text" name="record_classes" class="form-control mt-2" placeholder="Record classes title" value="{{ old('record_classes',$about->record_classes) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="certificate_image">Certifications</label><br>
                                        @if($about->certificate_image)
                                            <img src="{{ asset($about->certificate_image) }}" width="100" class="mb-2"><br>
                                        @endif
                                        <input type="file" name="certificate_image" class="form-control mt-1">
                                        <input type="text" name="certification" class="form-control mt-2" placeholder="Certification title" value="{{ old('certification',$about->certification) }}">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" {{ $about->status == 1 ? 'selected':'' }}>Active</option>
                                            <option value="0" {{ $about->status == 0 ? 'selected':'' }}>Inactive</option>
                                        </select>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">Back</a>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @include('admin.layouts.footer')
</div>
@endsection
