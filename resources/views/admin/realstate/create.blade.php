@extends('admin.layouts.app')

@section('title')
    <title>Add RealState</title>
@endsection

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Add RealState Property</h4>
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

                            <form method="POST" action="{{ route('admin.realState.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <!-- Title -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Title <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control" required>
                                        </div>
                                    </div>

                                      <!-- Price -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Price</label>
                                        
                                            <textarea name="price" id="" class="form-control" placeholder="Enter price" cols="5" rows="5"></textarea>
                                        </div>
                                    </div>

                                    <!-- Location -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Location</label>
                                            <input type="text" name="location" class="form-control" placeholder="e.g. Dhaka, Banani">
                                        </div>
                                    </div>

                                    <!-- Property Type -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Property Type</label>
                                            <select name="property_type" class="form-control">
                                                <option value="">Select Type</option>
                                                <option value="Apartment">Apartment</option>
                                                <option value="Flat">Flat</option>
                                                <option value="Office">Office</option>
                                                <option value="Land">Land</option>
                                                <option value="Commercial">Commercial</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Size -->
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Size (sqft)</label>
                                            <input type="number" step="0.01" name="size" class="form-control" placeholder="Enter size">
                                        </div>
                                    </div> --}}

                                    <!-- Completion Year -->
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Completion Year</label>
                                            <input type="number" name="completion_year" class="form-control" placeholder="e.g. 2020">
                                        </div>
                                    </div> --}}

                                    <!-- Bedroom -->
                                    {{-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bedroom</label>
                                            <input type="number" name="bedroom" class="form-control" placeholder="0">
                                        </div>
                                    </div> --}}

                                    <!-- Bathroom -->
                                    {{-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bathroom</label>
                                            <input type="number" name="bathroom" class="form-control" placeholder="0">
                                        </div>
                                    </div> --}}

                                    <!-- Balcony -->
                                    {{-- <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Balcony</label>
                                            <input type="number" name="balcony" class="form-control" placeholder="0">
                                        </div>
                                    </div> --}}

                                    <!-- Lift -->
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Lift</label>
                                            <select name="lift" class="form-control">
                                                <option value="no">No</option>
                                                <option value="Yes">Yes</option>
                                            </select>
                                        </div>
                                    </div> --}}

                                    <!-- Parking -->
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Parking</label>
                                            <select name="parking" class="form-control">
                                                <option value="no">No</option>
                                                <option value="Yes">Yes</option>
                                            </select>
                                        </div>
                                    </div> --}}

                                    <!-- Purpose -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Purpose</label>
                                            <select name="purpose" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Sale">Sale</option>
                                                <option value="Rent">Rent</option>
                                                <option value="Lease">Lease</option>
                                            </select>
                                        </div>
                                    </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="simpleinput">Status</label>
                                                    <select name="status" class="form-control" id="" >
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                    {{-- <!-- Project ID -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Project ID (Optional)</label>
                                            <input type="number" name="project_id" class="form-control" placeholder="Enter Project ID if applicable">
                                        </div>
                                    </div> --}}
                                    <!-- Image Upload -->
                                    <div class="col-xl-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <label>Image <span class="text-danger">*</span></label>
                                                <input type="file" name="image"  class="dropify" data-max-file-size="2M" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="description" class="form-control summernote" rows="5"></textarea>
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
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
