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
								<h3 class="card-title text-white">My Questions</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

									<div class="tab-content">
										<div class="tab-pane active table-responsive userprof-tab" id="tab1">
											<table class="table table-bordered table-hover mb-0 text-nowrap">
												<thead>
													<tr>
														<th>Question ID</th>
														<th>Course</th>
														<th>Date</th>
														<th>Title</th>
														<th>Status</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>

													@foreach($questions as $item)
													<?php
														$course = DB::table('courses')->where('id', $item->course_id)->first();
													?>
													<tr>
														<td>#{{ $item->question_id }}</td>
														<td>{{ $course->title }}</td>
														<td> {{ Carbon\Carbon::parse($item->date)->format('d/m/Y') }} </td>
														<td> {{ $item->question_title }} </td>

		                                            	<td>
			                                                @if($item->status == 1)
			                                                    <span class="btn  btn-success btn-sm">Answered</span>
			                                                @else
			                                                    <span class="btn btn-danger btn-sm">Not Answer Yet</span>
			                                                @endif
			                                            </td>

			                                            <td>

															<a href="{{ route('student.view-answer', $item->id) }}" target="_blank" class="btn btn-info btn-sm">
			                                                    <i class="fa fa-eye"></i>
			                                                </a>

															<a href="{{ route('student.delete-question', $item->id) }}" class="btn btn-danger btn-sm">
			                                                    <i class="fa fa-trash"></i>
			                                                </a>

			                                            </td>

													</tr>
													@endforeach

												</tbody>
											</table>
										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
			</div>




  



@stop
