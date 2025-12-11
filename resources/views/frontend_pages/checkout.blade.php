@extends('layouts.app')

@section('content')
<style>
    /* General Table Styling */
    .tabl tbody tr th {
        font-weight: 800 !important;
        font-size: 16px;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    .tabl tbody tr td {
        font-size: 15px;
        font-family: 'Poppins', sans-serif;
        color: #555;
    }

    /* Shopping Cart Item Card */
    .shopping-cart-detail-item {
        background-color: #fcfdf7;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        font-family: 'Poppins', sans-serif;
    }

  


    /* Buttons */
    .btn-success, .btn-secondary {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 20px;
    }

    /* Cart Totals */
    .list-items li {
        font-size: 16px;
        font-weight: 700;
    }

    /* Banner Section */
    .banner-1 {
        position: relative;
        background-size: cover;
        background-position: center;
        padding: 80px 0 60px 0;
        border-radius: 12px;
        margin-bottom: 40px;
    }

    /* Coupon Input */
    #add_coupon input.form-control {
        border-radius: 8px;
        padding-left: 40px;
    }
    /* Cart Icon Styling */
section .fa-shopping-cart {
    font-size: 28px;
    color: #4c12e0;
    transition: 0.3s;
}

section .fa-shopping-cart:hover {
    color: #007bff;
}

#cart-count {
    font-size: 12px;
    font-weight: 700;
    padding: 4px 7px;
    color: white;
    background-color: #ff4d4f;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

@media(max-width:767px){
    section .fa-shopping-cart {
        font-size: 22px;
    }
    #cart-count {
        font-size: 10px;
        padding: 3px 6px;
    }
}
    /* Responsive Fix */
    @media(max-width:767px){
        #plus, #minus {
            width: 30px;
            height: 30px;
            font-size: 14px;
        }
        .shopping-cart-detail-item {
            padding: 20px;
        }
    }
</style>
<?php
$user = Auth::user();
$settings = DB::table('settings')->first();
$sitesetting=DB::table('site_settings')->first();
$url = url('/');
?>     



{{-- // cart details --}}
<section>
    <div class="container-fluid">
        <!-- Banner Section -->
<section>
    <div class="bannerimg position-relative" style="background: url('{{ asset('frontend/frontAssets/img/top-cover.jpg') }}') center center / cover no-repeat; height: 280px;">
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
        {{-- Cart Icon & Count Section --}}
            <section class="py-3 bg-light border-bottom">
                <div class="container">
                    <div class="d-flex justify-content-end align-items-center">
                        <div class="row">
                            <div class="col"></div>
                        </div>
                        <a href="{{ route('my.cart') }}" class="position-relative text-decoration-none text-dark me-3" style="font-size: 20px;">
                            <i class="fa fa-shopping-cart"></i>
                            <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ \Gloudemans\Shoppingcart\Facades\Cart::content()->count() }}
                            </span>
                        </a>
                    </div>
                </div>
            </section>
    </div>
</section>
{{-- Card & Order Page --}}
<section style="margin-top: 50px;">
    <?php 
       $student = Auth::user()->id; 
       $student = DB::table('users')->where('id', $student)->first();
    ?>
    <style>
        /* General Font & Container */
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .personal, .order, .order-details-card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }

        .personal h4, .order h5, .order-details-card h4 {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .personal hr {
            margin: 0.5rem 0;
            border-color: #eee;
        }

        .order h3 {
            font-weight: 700;
            font-size: 18px;
            color: #222;
        }

        .order select, .order input {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 6px 10px;
            font-size: 13px;
        }

        .order button {
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .order-details-card img {
            border-radius: 10px;
            object-fit: cover;
        }

        .order-details-card h2 {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px){
            .personal h4, .order h5, .order-details-card h4 {
                font-size: 13px;
            }

            .order h3 {
                font-size: 16px;
            }
        }
    </style>

    <div class="container">
        <div class="row g-4">
            <!-- Personal Info -->
            <div class="col-md-7 col-sm-12">
                <div class="card p-4 personal">
                    <h4>Name: {{$student->name}}</h4>
                    <hr>
                    <h4>Address: {{$student->address}}</h4>
                    <hr>
                    <h4>Mobile: {{$student->phone}}</h4>
                    <hr>
                    <h4>Email: {{$student->email}}</h4>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-5 col-sm-12">
                <form action="{{route('confirm.order')}}" method="POST">
                    @csrf
                    <input type="hidden" name="coupon_id" value="{{$coupon ?? NULL}}">
                    <input type="hidden" name="quantity" value="{{$total_count ?? 1}}">
                    <input type="hidden" name="amount" value="{{$final_price}}">

                    <div class="card p-4 order">
                        <h3>Order Summary</h3>
                        <hr>
                        <div class="pt-2 pb-3">
                            <div class="d-flex justify-content-between">
                                <h5>Total Price:</h5>
                                <h5>{{$final_price + $coupon_discount}}</h5>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h5>Coupon Discount:</h5>
                                <h5>{{$coupon_discount}}</h5>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h5>Net Price:</h5>
                                <h5>{{$final_price}}</h5>
                            </div>

                            <div class="mt-3">
                                <label for="payment_method"><strong>Pay To</strong></label>
                                <select name="payment_method_id" id="payment_method" class="form-control">
                                    <option value="" selected>--Select--</option>
                                    @foreach ($payment_methods as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="payment" class="mt-3">
                                <div class="mb-2">
                                    <label>Payment Number</label>
                                    <input type="text text-primary"  class="form-control" id="payment_number" readonly>
                                </div>
                                <div class="mb-2">
                                    <label>Transaction Id</label>
                                    <input type="text" class="form-control" name="transaction_id" placeholder="Enter Transaction Id">
                                </div>
                                <div class="mb-2">
                                    <label>Transaction Mobile Number</label>
                                    <input type="text" class="form-control" name="payment_transition_number" placeholder="Enter Transaction Mobile Number">
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-3">
                                <button type="submit" class="btn btn-success">Confirm Order</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Details -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card p-3 order-details-card">
                    <h2>Order Details</h2>
                    <div class="row align-items-center">
                        <div class="col-md-2 col-sm-3">
                            <img src="{{asset($course->image ?? '')}}" width="150px" height="100px" alt="Course Image">
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <h4>{{$course->title ?? ''}}</h4>
                        </div>
                        <div class="col-md-2 col-sm-3">
                            <h4>{{$total_count ?? 1}}</h4>
                        </div>
                        <div class="col-md-2 col-3">
                            <h4>{{$final_price}}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
<script>
    // Initial Totals
    let ctotal = parseInt($('#ctotal').text()) || 0;
    $('#stotal').text(ctotal);
    let discount = parseInt($('#discount').text()) || 0;
    let final_total = ctotal - discount;
    $('#final_total').text(final_total);
    $('#final_price').val(final_total);

    // Quantity Plus Button
    $('#plus').on('click', function(){
        let cprice = parseInt($('#cprice').text());
        let number_count = parseInt($('#number-count').val()) || 1;
        number_count++;
        $('#number-count').val(number_count);
        $('#number-count-total').val(number_count);
        $('#ctotal').text(cprice*number_count);
        $('#stotal').text(cprice*number_count);
        let final_total = cprice*number_count - discount;
        $('#final_total').text(final_total);
        $('#final_price').val(final_total);
    });

    // Quantity Minus Button
    $('#minus').on('click', function(){
        let cprice = parseInt($('#cprice').text());
        let number_count = parseInt($('#number-count').val()) || 1;
        if(number_count > 1) number_count--;
        $('#number-count').val(number_count);
        $('#number-count-total').val(number_count);
        $('#ctotal').text(cprice*number_count);
        $('#stotal').text(cprice*number_count);
        let final_total = cprice*number_count - discount;
        $('#final_total').text(final_total);
        $('#final_price').val(final_total);
    });

    // Coupon Submit
    $(document).on('submit', 'form#add_coupon', function(e) {
        e.preventDefault();
        toastr.options = {
            "closeButton": true,
            "newestOnTop": true,
            "positionClass": "toast-top-center"
        };
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: 'coupon-submit',
            method: "POST",
            contentType: false,
            processData: false,
            data: new FormData(this),
            dataType: "json",
            success: function(res) {
                if(res.errorr) toastr.error(res.errorr);
                if(res.error) toastr.error(res.error);
                if(res.success){
                    toastr.success(res.success);
                    $('#apply').prop("disabled", true);
                    $('#discount').text(res.discount);
                    discount = parseInt(res.discount);
                    let stotal = parseInt($('#stotal').text());
                    let final_total = stotal - discount;
                    $('#final_total').text(final_total);
                    $('#final_price').val(final_total);
                }
                document.getElementById('add_coupon').reset();
            }
        });
    });

    // payment method number show
    $('#payment').css("display", "none");
    //divison change
    $(document).on('change', '#payment_method', function() {
        $('#payment').css("display", "block");
        let id = $(this).val();
        // alert(id);
        $.ajax({
            method: "GET",
            url:"{{ route('get.payment.method') }}",
            data:{'id':id},
            dataType: 'json', //return data will be json
            success: function(data) {
                $('#payment_number').val(data.account_no);
               
            },
            error: function() {
            }
        });
    });

</script>



@endsection