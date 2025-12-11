@extends('layouts.master')

@section('content')
<div style="margin-top:100px;"></div> 

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* Sidebar hover effect */
.sidebar-menu .list-group-item a {
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    padding: 10px 12px;
}
.sidebar-menu .list-group-item a:hover,
.sidebar-menu .list-group-item.active a {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 6px;
    padding-left: 14px;
}

/* Card Design */
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    font-family: 'Poppins', sans-serif;
}
.card-header {
    background: #0d6efd;
    border-radius: 12px 12px 0 0;
    padding: 15px 20px;
}
.card-header .card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
}
.form-label {
    font-weight: 500;
    font-size: 13px;
    color: #333;
}
.form-control {
    border-radius: 8px;
    font-size: 14px;
    padding: 10px;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
}
.btn-primary {
    background: #0d6efd;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: #0b5ed7;
}
</style>

<!-- Banner & breadcrumb  Section -->
<section>
    <div class="bannerimg position-relative" style="background: url('{{ asset('frontend/frontAssets/img/top-cover.jpg') }}') center center / cover no-repeat; height: 180px;">
        <div class="header-text d-flex align-items-center justify-content-center h-100">
            <div class="text-center text-white">
                <ol class="breadcrumb justify-content-center bg-transparent mb-0" style="font-family: 'Poppins', sans-serif;">
                    @foreach(generate_breadcrumbs() as $breadcrumb)
                        @if ($breadcrumb['url'])
                            <li class="">
                                <a href="{{ $breadcrumb['url'] }}" class="text-white-50">{{ $breadcrumb['name'] }}/</a>
                            </li>
                        @else
                            <li class="breadcrumb-item active text-white" aria-current="page">
                                {{ $breadcrumb['name'] }}
                            </li>
                        @endif
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>


            <!-- Main Content -->
           	<!--Section-->
		<section class="sptb mt-5">
			<div class="container ">
				<div class="row">
					<div class="col-xl-12 col-lg-12 col-md-12">
						<div class="card blog-detail">
							<div class="card-body">
								<a href="javascript:void(0);" class="text-dark"><h2 class="font-weight-semibold">{{ $item->title }}</h2></a>
								
								<div class="item7-card-desc d-flex mb-2 mt-3">
									<a href="javascript:void(0);" class="text-muted"><i class="fa fa-calendar-o me-2"></i>{{ Carbon\Carbon::parse($item->created_ay)->format('d-M-Y') }}</a>
									<div class="ms-auto">
										<!-- <a href="javascript:void(0);" class="text-muted"><i class="fa fa-comment-o me-2"></i>2 Comments</a> -->
									</div>
								</div>
								<p>{!! $item->description !!}</p>
							</div>
						</div>
				
					</div>
        </div>
    </div>
</section>
@stop
