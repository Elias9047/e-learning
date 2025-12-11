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

    /* Delete Button Hover */

      #delete-cart{
        background-color: white;
        color: red;
    }
    #delete-cart:hover {
        background-color: #ff4d4f;
        color: white;
    }

    /* Quantity Buttons */
    #plus, #minus {
        border-radius: 50%;
        width: 36px;
        height: 36px;
        padding: 0;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 1px solid #ccc;
        background-color: #fff;
        transition: 0.3s;
        color:rgb(76, 18, 224);
    }

    #plus:hover, #minus:hover {
        background-color: #007bff;
        color: #fff;
        border-color: #007bff;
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
<section class="mt-2">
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
            {{-- cart-details --}}
        <div class="card-body mb-5">
            <div class="table-responsive push">
                <table class="tabl table table-bordered table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Product Details</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($cart)
                        <tr>     
                            <td class="text-center">1</td>
                            <td>
                                <p class="font-w600 mb-1">{{$cart->name ?? ''}}</p>
                            </td>
                            <td class="text-center" id="cprice">{{$cart->price ?? ''}}</td>
                            <td class="d-flex justify-content-between align-items-center">
                                <button id="minus" class="btn btn-default"><i class="fa fa-minus"></i></button>
                                <input type="number" id="number-count" min="1" class="form-control text-center w-25" name="total_count" value="{{$cart->qty ?? ''}}">
                                <button id="plus" class="btn btn-default"><i class="fa fa-plus"></i></button>
                            </td>
                            <td class="text-center" id="ctotal">{{$cart->price ?? ''}}</td>
                            <td class="text-center">
                                <button id="delete-cart" delete_id="{{ $cart->rowId ?? '' }}" class="btn btn-default"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <!-- Coupon Section -->
            <div class="col-md-6 col-sm-12">
                <div class="shopping-cart-detail-item">
                    <h3 class="widget-title font-size-20">Coupon Code</h3>
                    <div class="shopping-cart-content pt-2">
                        <p class="line-height-26">
                            To get discount apply coupon code.
                        </p>
                        <div class="contact-form-action pt-3">
                            <form action="" id="add_coupon" method="POST">
                                @csrf
                                <div class="form-group position-relative">
                                    <i class="la la-pencil input-icon position-absolute" style="top:50%; left:12px; transform:translateY(-50%);"></i>
                                    <input class="form-control ps-4" type="text" name="coupon" placeholder="Enter Coupon code">
                                </div>
                                <button type="submit" class="btn mt-2 btn-secondary btn-sm text-light" id="apply">Apply code</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>
            <!-- Cart Totals Section -->
            <div class="col-md-4 col-sm-12">
                <div class="shopping-cart-detail-item">
                    <h3 class="widget-title font-size-20">Cart Totals</h3>
                    <div class="shopping-cart-content pt-2">
                        <ul class="list-items">
                            <li class="d-flex align-items-center justify-content-between">
                                <span class="primary-color">Subtotal:</span>
                                <span class="primary-color-3">BDT <span id="stotal">0</span></span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span class="primary-color">Discount:</span>
                                <span class="primary-color-3">BDT <span id="discount">0</span></span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span class="primary-color">Total:</span>
                                <span class="primary-color-3">BDT <span id="final_total">0</span></span>
                            </li>
                        </ul>
                        <div class="btn-box mt-4">
                           <form action="{{route('login.checkout')}}" method="POST">
                            @csrf
                            <input type="text" id="final_price" name="final_price" hidden>
                            <input type="number" id="number-count-total" min="1" class="form-control" name="total_count" hidden>
                            <button type="submit" class="btn btn-success text-light">Next</button>
                           </form>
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
</script>
@endsection
