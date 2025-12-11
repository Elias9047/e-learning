@extends('layouts.app')

@section('content')



          <!-- Breadcrumb Section -->
@include('student.layouts.breadcrumb')



        <!--User Dashboard-->
        <section class="sptb">
            <div class="container">
                <div class="row">
					<div class="col-xl-12 col-lg-12 col-md-12">
						<div class="card mb-0">
							<div class="card-header">
								<h3 class="card-title">Your Home work - Course: {{ $course->title }} -  Batch: {{ $batch->name }}</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

									<div class="tab-content">
										<div class="tab-pane active table-responsive userprof-tab" id="tab1">


											{!! $home_work->description !!}



										</div>

									</div>
								</div>
							</div>
						</div>
					</div>


                </div>
            </div>
        </section><!--/User Dashboard-->





@stop
