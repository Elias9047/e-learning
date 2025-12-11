@extends('layouts.app')

@section('content')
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

     

    

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Banner Section -->
@include('student.layouts.breadcrumb')






		<!-- sidebar/Dashboard Section -->
            <div class="row">
                <div class="col-md-4">
            	@include('student.layouts.sidebar')
				</div>

				{{-- main content --}}


								<div class="col-xl-8 py-5 col-lg-12 col-md-12">
						<div class="card mb-0">
							<div class="card-header bg-primary">
								<h3 class="text-white card-title">Search your class</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

									<div class="tab-content">
										<div class="tab-pane active table-responsive userprof-tab" id="tab1">

									        <form method="post" action="{{ route('student.update-profile') }}" enctype="multipart/form-data">
									            @csrf
												
									            <div class="card-body">
									                <div class="row">
									                    <div class="col-sm-6 col-md-6">
									                        <div class="form-group">
									                            <label class="form-label">Course</label>
									                            <select class="form-control" name="course_id"onchange="getBatch(this.value)" required>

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
	
													<div class="col-sm-6 col-md-6">
    													<div class="form-group">
        													<label class="form-label">Batch</label>
        													<select class="form-control batch_id" name="batch_id" onchange="getClass(this.value)" required>
            													<option value="">--Select--</option>
            													{{-- @foreach($batches as $batch)
                													<option value="{{ $batch->id }}">
                    													{{ $batch->name ?? 'Unnamed Batch' }}
                													</option>
            													@endforeach --}}
        													</select>
    													</div>
													</div>

									                </div>
									            </div>


									        </form>

									        <div class="searching" style="display: none; text-align: center;">
									        	<p>Loading...</p>
									        </div>

									        <div class="online_class">

									        </div>

										</div>

									</div>
								</div>
							</div>
						</div>
					</div>

        	</div>



      





@stop
