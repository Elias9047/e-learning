@extends('admin.layouts.app')
@section('title')
    <title>Edit Slider</title>
@endsection

@section('content')

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Edit Slider</h4>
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

                            <!-- Update form -->
                            <form action="{{ route('admin.slider.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Slider Image</label><br>
                                            
                                            <!-- old image preview -->
                                            @if ($data->image)
                                                <img src="{{ asset($data->image) }}" alt="Slider Image" width="150" class="mb-2 rounded shadow">
                                            @endif
                                            
                                            <input type="file" name="image" class="form-control">
                                            <small class="text-muted">Leave blank if you don’t want to change the image.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" name="title" class="form-control" value="{{ old('title', $data->title) }}">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="description" class="form-control" rows="4">{{ old('description', $data->description) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" class="form-control">
                                                <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Update Slider</button>
                                <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary waves-effect">Cancel</a>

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

@endsection
