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
					        <div class="card-header bg-primary">
					            <h3 class="card-title text-white">Ask a question</h3>
					        </div>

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

					        <form method="post" action="{{ route('student.save_question') }}" enctype="multipart/form-data">
					            @csrf

					            <div class="card-body">
					                <div class="row">


					                    <div class="col-sm-6 col-md-6">
					                        <div class="form-group">
					                            <label class="form-label">Question ID</label>
					                            <input type="text" class="form-control" name="question_id" required>
					                        </div>
					                    </div>


					                    <div class="col-sm-6 col-md-6">
					                        <div class="form-group">
					                            <label class="form-label">Course</label>
					                            <select class="form-control" name="course_id" onchange="getBatch(this.value)" required>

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




					                    <div class="col-sm-12 col-md-12">
					                        <div class="form-group">
					                            <label class="form-label">Question Title</label>
					                            <input type="text" class="form-control" name="question_title" required>
					                        </div>
					                    </div>



					                    <div class="col-sm-12 col-md-12">
					                        <div class="form-group">
					                            <label class="form-label">Question Description</label>
					                            <textarea name="question_description" class="form-control summernote" cols="30" rows="10" required></textarea>
					                        </div>
					                    </div>


					                </div>
					            </div>
					            <div class="card-footer">
					                <button type="submit" class="btn btn-primary">Save Question</button>



					            </div>


					        </form>

					    </div>
					</div>
			</div>


     



@stop
