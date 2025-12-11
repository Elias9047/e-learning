@extends('layouts.app')

@section('content')


<div class="blog-details" style="background-color: #F7F7F7;">
    <div class="container" style="margin-top:50px">
        <img src="{{ asset($blog->image ??'') }}" class="w-100 h-20 mt-5" style="height:447px;object-fit: cover;" alt="">
        <div class="blog-detail pb-5" style="width:80%;margin:0 auto;margin-top:-80px">
             <div class="card p-3 border-0">
                <h5 class="text-danger fw-bolder mb-3">{{ $blog->category->name??"" }}</h5>
                <p class="acthor mb-3">{{ Carbon\Carbon::parse($blog->created_at??"")->format('M d,Y') }}
                </p>
                <div class="details-content">
                   {!! $blog->description??"" !!}
                </div>
             </div>
        </div>
    </div>

</div>


@stop
