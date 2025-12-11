@extends('admin.layouts.app')
@section('title')
    <title>Edit Event</title>
@endsection
@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page title -->
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 font-size-18">Edit Event</h4>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-secondary">Back to Events</a>
                </div>
            </div>

            @include('admin.layouts.notify')

            <div class="card">
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Event Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $event->title) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="slug" class="form-label">Slug (optional)</label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $event->slug) }}">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $event->description) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control"  required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $event->location) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="organizer_name" class="form-label">Organizer Name</label>
                                <input type="text" name="organizer_name" id="organizer_name" class="form-control" value="{{ old('organizer_name', $event->organizer_name) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="organizer_email" class="form-label">Organizer Email</label>
                                <input type="email" name="organizer_email" id="organizer_email" class="form-control" value="{{ old('organizer_email', $event->organizer_email) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="organizer_phone" class="form-label">Organizer Phone</label>
                                <input type="text" name="organizer_phone" id="organizer_phone" class="form-control" value="{{ old('organizer_phone', $event->organizer_phone) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">Event Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                                @if($event->image)
                                    <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" class="mt-2" style="width:120px; height:auto; border-radius:5px;">
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" {{ $event->status ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !$event->status ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                        </div> <!-- end row -->

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Update Event</button>
                            <a href="{{ route('admin.event.index') }}" class="btn btn-secondary">Back</a>
                        </div>

                    </form>

                </div> <!-- card-body -->
            </div> <!-- card -->

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    @include('admin.layouts.footer')
</div>
<!-- end main content-->

@endsection
