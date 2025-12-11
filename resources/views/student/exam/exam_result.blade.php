@extends('layouts.app')

@section('content')


        <!--Section-->
        @include('student.layouts.second_style')
        <!--Topbar-->


            {{-- @include('layouts.header') --}}


            <!--Breadcrumb Section-->
        @include('student.layouts.breadcrumb')




        <!--User Dashboard-->
        <section class="sptb">
            <div class="container">
                <div class="row">


                    @include('layouts.dashboard_sidebar')


					<div class="col-xl-9 col-lg-12 col-md-12">
						<div class="card mb-0">
							<div class="card-header">
								<h3 class="card-title">Exam Result</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">

									<div class="tab-content">
										<div class="tab-pane active table-responsive userprof-tab" id="tab1">

									        <p style="font-size: 17px;color: black;font-weight: 700;">Course: {{ $course->title }}</p>

									        <p style="font-size: 17px;color: black;font-weight: 700;">Lesion: {{ $lesion->name }} </p>

									        <p style="font-size: 17px;color: black;font-weight: 700;">Correct: {{ $correct->count() }} </p>

									        <p style="font-size: 17px;color: black;font-weight: 700;">Wrong: {{ $wrong->count() }} </p>

									        <p style="font-size: 17px;color: black;font-weight: 700;">Mark: {{ $correct->sum('mark') }}</p>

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
