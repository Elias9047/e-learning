@extends('admin.layouts.app')
@section('title')
    <title>Events List</title>
@endsection
@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page title -->
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 font-size-18">Events List</h4>
                    <a href="{{ route('admin.event.create') }}" class="btn btn-success">Add Event</a>
                </div>
            </div>

            @include('admin.layouts.notify')

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                <tr>
                                    <td>
                                        @if($event->image)
                                            <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $event->title }}</td>
                                    <td>{{ $event->start_date }}</td>
                                    <td>{{ $event->end_date ?? 'N/A' }}</td>
                                    <td>{{ $event->location ?? 'N/A' }}</td>
                                    <td>
                                        @if($event->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('admin.event.destroy', $event->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $events->links() }}
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    @include('admin.layouts.footer')
</div>
<!-- end main content-->

@endsection
