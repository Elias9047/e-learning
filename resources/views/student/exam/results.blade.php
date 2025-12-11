@extends('layouts.app')

@section('content')

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Breadcrumb Section -->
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
								<h3 class="card-title text-white">All Result</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

							        <div class="row">

							        	@foreach($results as $item)
							        	<?php

							        		$course = App\Models\Course::findOrFail($item->course_id);
											$lesion = App\Models\Lesion::findOrFail($item->lesion_id);

							        	?>
							        	<div class="col-md-4 col-sm-6 col-6" style="margin: 10px;">
							        		<div class="result">

												<div class="card">
												  <div class="card-body">
												    <p class="" style="font-weight: bold;">Date: {{ Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</p>


												    <p class="" style="font-weight: bold;">Course: {{ $course->title }}</p>
												    <p class="" style="font-weight: bold;">Lesion: {{ $lesion->name }}</p>

												    <p class="" style="font-weight: bold;">Correct: {{ $item->correct }}</p>
												    <p class="" style="font-weight: bold;">Wrong: {{ $item->wrong }}</p>
												    <p class="" style="font-weight: bold;">Mark: {{ $item->mark }}</p>




												  </div>
												</div>

							        		</div>
							        	</div>

							        	@endforeach

							        </div>

								</div>
							</div>
						</div>
					</div>

        </div>
 





@stop
