@extends('admin.layouts.app')

@section('title')
    <title>Edit RealState Property</title>
@endsection

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Edit RealState Property: {{ $realState->title }}</h4>
                    </div>
                </div>
            </div>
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

                            <form method="POST" action="{{ route('admin.realState.update', $realState->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT') <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control" value="{{ old('title', $realState->title) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Price</label>
                                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $realState->price) }}" placeholder="Enter price">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Location</label>
                                            <input type="text" name="location" class="form-control" value="{{ old('location', $realState->location) }}" placeholder="e.g. Dhaka, Banani">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Property Type</label>
                                            <select name="property_type" class="form-control">
                                                @php $currentType = old('property_type', $realState->property_type); @endphp
                                                <option value="">Select Type</option>
                                                <option value="Apartment" @selected($currentType == 'Apartment')>Apartment</option>
                                                <option value="Flat" @selected($currentType == 'Flat')>Flat</option>
                                                <option value="Office" @selected($currentType == 'Office')>Office</option>
                                                <option value="Land" @selected($currentType == 'Land')>Land</option>
                                                <option value="Commercial" @selected($currentType == 'Commercial')>Commercial</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Size (sqft)</label>
                                            <input type="number" step="0.01" name="size" class="form-control" value="{{ old('size', $realState->size) }}" placeholder="Enter size">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Completion Year</label>
                                            <input type="number" name="completion_year" class="form-control" value="{{ old('completion_year', $realState->completion_year) }}" placeholder="e.g. 2020">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bedroom</label>
                                            <input type="number" name="bedroom" class="form-control" value="{{ old('bedroom', $realState->bedroom) }}" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bathroom</label>
                                            <input type="number" name="bathroom" class="form-control" value="{{ old('bathroom', $realState->bathroom) }}" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Balcony</label>
                                            <input type="number" name="balcony" class="form-control" value="{{ old('balcony', $realState->balcony) }}" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Lift</label>
                                            <select name="lift" class="form-control">
                                                <option value="No" >No</option>
                                                <option value="Yes" >Yes</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Parking</label>
                                            <select name="parking" class="form-control">
                                                <option value="No" >No</option>
                                                <option value="Yes">Yes</option>
                                            </select>
                                        </div>
                                    </div> --}}

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Purpose</label>
                                            <select name="purpose" class="form-control">
                                                @php $currentPurpose = old('purpose', $realState->purpose); @endphp
                                                <option value="">Select</option>
                                                <option value="Sale">Sale</option>
                                                <option value="Rent">Rent</option>
                                                <option value="Lease">Lease</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" class="form-control" id="status" >
                                                <option value="1" >Active</option>
                                                <option value="0" >Inactive</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-xl-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <label>Image</label>
                                                <p>Current Image:</p>
                                                @if($realState->image)
                                                    <img src="{{ asset($realState->image) }}" alt="Current Image" style="max-width: 150px; margin-bottom: 15px;">
                                                @else
                                                    <p>No image uploaded yet.</p>
                                                @endif
                                                <p>Upload New Image (Leave blank to keep current):</p>
                                                <input type="file" name="image" class="dropify" data-max-file-size="2M" data-default-file="" />
                                                <small class="text-muted">Upload a new image to replace the current one.</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="description" class="form-control summernote" rows="5">{{ old('description', $realState->description) }}</textarea>
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Update Property</button>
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
