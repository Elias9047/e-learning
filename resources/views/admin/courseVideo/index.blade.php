@extends('admin.layouts.app')

@section('title')
<title>All Course Videos</title>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <h4 class="mb-3">All Course Videos</h4>

            @include('admin.layouts.notify')

            <a href="{{ route('admin.courseVideo.create') }}" class="btn btn-primary mb-3">Add New Video</a>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Title</th>
                        <th>Video</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courseVideos as $key => $video)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $video->course?->title }}</td>
                        <td>{{ $video->title }}</td>
                        <td>
                            <a href="{{ $video->video_link }}" target="_blank">View</a>
                        </td>
                        <td>
                            @if($video->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.courseVideo.edit', $video->id) }}" class="btn btn-sm btn-info">Edit</a>
                            <form action="{{ route('admin.courseVideo.destroy', $video->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
