@extends('layouts.app')

@section('content')



           <!-- Breadcrumb Section -->
@include('student.layouts.breadcrumb')




        <!--User Dashboard-->
        <section class="sptb mt-5">
            <div class="container">
                <div class="row">


                    @include('layouts.dashboard_sidebar')


					<div class="col-xl-9 col-lg-12 col-md-12">
						<div class="card mb-0">
							<div class="card-header">
								<h3 class="card-title">Your Question: {{$data->question_title}}</h3>
							</div>
							<div class="card-body">
								<div class="ads-tabs">


									<p><b>Question Desciption: </b></p>
									{!! $data->question_description !!}


									<br>


									<p><b>Answer:</b> </p>
									{!! $data->question_answer !!}

								</div>
							</div>
						</div>
					</div>


                </div>
            </div>
        </section><!--/User Dashboard-->





@stop
