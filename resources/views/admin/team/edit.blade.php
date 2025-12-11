@extends('admin.layouts.app')
@section('title')
    <title>Edit Team</title>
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
                                <h4 class="mb-0 font-size-18">Edit Team</h4>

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

                                    <form method="post" action="{{route('admin.team.update',$team->id)}}" enctype="multipart/form-data">
                                        @csrf
                                         @method('PUT')
                                        <div class="row">
                                        	<div class="col-md-4">
		                                        <div class="form-group">
		                                            <label for="simpleinput">Name <span class="text-danger">*</span></label>
		                                            <input type="text" value="{{ old('name', $team->name) }}" name="name" id="simpleinput" class="form-control" value="{{old('name')}}" required>
		                                        </div>
                                        	</div>


                                            <div class="col-md-4">

                                                <div class="form-group">
                                                    <label for="simpleinput">Designation <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{ old('designation', $team->designation) }}" name="designation" id="simpleinput" value="" class="form-control" required>
                                                </div>

                                            </div>

                                            {{-- social link --}}
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="simpleinput">Facebook link <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{ old('facebook', $team->facebook) }}" name="facebook" id="simpleinput" value="" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="simpleinput">Instagram link <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{ old('instagram', $team->instagram) }}" name="instagram" id="simpleinput" value="" class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="simpleinput">Linkdin link <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{ old('linkedin', $team->linkedin) }}" name="linkdin" id="simpleinput" value="" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="simpleinput">Twitter link <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{ old('twitter', $team->twitter) }}" name="twitter" id="simpleinput" value="" class="form-control" required>
                                                </div>
                                            </div>


               

                                            <div class="col-md-4">

                                                <div class="form-group">
                                                      <label for="image" class="form-label">Image</label>
                                                    <input type="file" name="image" id="image" class="form-control">
                                                    @if($team->image)
                                                        <img src="{{ asset('storage/'.$team->image) }}" alt="Team Image" width="100" class="mt-2">
                                                    @endif
                                                </div>

                                            </div>


                                            <div class="col-md-4">

                                                <div class="form-group">
                                                    <label for="simpleinput">Status</label>
                                                    <select name="status" class="form-control" id="" >
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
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
