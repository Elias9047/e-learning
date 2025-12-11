@extends('realstate_layouts.master')

@section('content')

<style>
    .card-header:hover{
        background: orange;
        transition: cubic-bezier(0.075, 0.82, 0.165, 1);
    }

    .card-body{
        font-size: 18px;
        font-family:sans-serif;
    }
    .price{
        color: coral;
    }
</style>

<div class="container ">
    <div class="row" style="margin-top: 130px">
        <h3 class="text-center">Newly listed properties</h3>
        @foreach($realStates as $item)
        <div class="col-md-4 mt-5">
            <div class="card">
                <img class="card-img-top" src="{{ asset($item->image) }}" alt="Card image" style="width:100%">
                <div class="card-body">
                    <div class="card-title">
                       {{$item->title}}
                    </div>
                     BDT :<span class="price"> {{$item->price}}</span><br>
                    <span class="property-address">
                        <i class="fas fa-map-marker-alt fa-xs"></i> {{$item->location}}
                    </span>
                    <br><br>
                    <div class="card-header text-center" >
                         <a class="text-dark" style="text-align: center" href="{{ route('realstate_details',$item->id) }}">See Details</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
    
</div>

</div>
@endsection