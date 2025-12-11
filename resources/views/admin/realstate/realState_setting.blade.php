@extends('admin.layouts.app')
@section('title')
    <title>RealState Setting</title>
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
                                <h4 class="mb-0 font-size-18">RealState Setting</h4>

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

                                    <form method="post" action="{{route('admin.realStateMsg.store')}}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">

                                            <div class="col-md-6">

		                                        <div class="form-group">
		                                            <label for="simpleinput">Logo</label>
                                                    {{-- @if(isset($data->logo))
                                                    <img src="{{asset($data->logo)}}" width="50px" alt="">
                                                  @endif --}}
		                                            <input type="file" name="logo" id="simpleinput" class="form-control">
		                                        </div>

                                        	</div>

                                              <div class="form-group mt-3">
                                                <label>Status:</label>
                                                <select name="status" class="form-control">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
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
