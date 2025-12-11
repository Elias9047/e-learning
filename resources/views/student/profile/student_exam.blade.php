@extends('layouts.app')

@section('content')

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Banner Section -->
@include('student.layouts.breadcrumb')

<style>
/* Sidebar hover effect */
.sidebar-menu .list-group-item a {
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
	font-size: 1rem;
}

.sidebar-menu .list-group-item a:hover,
.sidebar-menu .list-group-item.active a {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 5px;
    padding-left: 10px;
}
</style>
		<!-- Dashboard Section -->
            <div class="row">
                <div class="col-md-4">
            		@include('student.layouts.sidebar')
        		</div>

			{{-- main content --}}
			<div class="col-xl-8 py-5 col-lg-12 col-md-12">
						<div class="card mb-0">
							<div class="bg-primary card-header">
								<h3 class="text-white card-title">Student Exam</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

									<div class="tab-content">
										<div class="tab-pane active table-responsive userprof-tab" id="tab1">

									        @if ($errors->any())
									            <div class="alert alert-danger">
									                <ul>
									                    @foreach ($errors->all() as $error)
									                        <li>{{ $error }}</li>
									                    @endforeach
									                </ul>
									            </div>
									        @endif

									        @include('student.layouts.notify')

									        <form method="get" action="{{ route('student.questions') }}" enctype="multipart/form-data">
									            @csrf

									            <div class="card-body">
									                <div class="row">


									                    <div class="col-sm-4 col-md-4">
									                        <div class="form-group">
									                            <label class="form-label">Enrolled Course</label>
									                            <select class="form-control select2-show-search border-bottom-1 w-100 select2-show-search" data-placeholder="Select" name="course_id" onchange="getLesion(this)" required>
									                                    <option value="">--Select--</option>

																	@foreach($purchases as $item)
    																	<?php
        																	$course = DB::table('courses')->where('id', $item->item_id)->first();
    																	?>
    																	@if($course)
        																	<option value="{{ $course->id }}">{{ $course->title }}</option>
    																	@endif
																	@endforeach

									                            </select>
									                        </div>
									                    </div>

									                    <div class="col-sm-4 col-md-4">
									                        <div class="form-group">
									                            <label class="form-label">Lesion</label>
									                            <select class="form-control select2-show-search border-bottom-1 w-100 select2-show-search lesion_id" data-placeholder="Select" name="lesion_id" required>
									                                <option value="">Select</option>


									                            </select>
									                        </div>
									                    </div>

									                    <div class="col-sm-4 py-4 col-md-4">
									                            <button type="submit" class="btn btn-primary">Start Exam</button>
									                    </div>


									                </div>
									            </div>


									        </form>

										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
			</div>


@stop
