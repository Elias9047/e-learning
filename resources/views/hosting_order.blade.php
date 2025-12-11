@extends('layouts.app2')

@section('content')
    <div class="blog-header pt-5" id="banner" style="margin-top:110px;padding-bottom:50px">
        <h1 class="text-center text-dark fw-bolder">Order {{ $data->title }} Hosting Plan</h1>
    </div>
    <div class="hosting_order mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-12">
                    <div class="card shadow p-3 border-0 mb-4">
                        <h2 class="fw-bolder">নিচের তথ্য গুলো দিয়ে আপনার অডারটি নিশ্চিত করুন ।</h2>
                        <form action="{{ route('hosting.order.submit') }}" class="mt-4" method="POST">
                            @csrf
                            <div class="mb-4">

                                <input type="text" class="form-control" name="domain_name"
                                    placeholder="ডোমেইন নাম আবশ্যিক " value="{{ old('domain_name') }}" required>
                                    <input type="hidden" name="webhosting_id" value="{{ $data->id }}">
                            </div>
                            <div class="mb-4">

                                <input type="text" class="form-control" value="{{ old('customer_name') }}" name="customer_name"
                                    placeholder="আপনার নাম" required>
                            </div>
                            <div class="mb-4">

                                <input type="email" class="form-control" name="email"
                                    placeholder="ইমেইল এড্রেস"  value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-4">

                                <input type="text" class="form-control"  value="{{ old('phone') }}" name="phone"
                                    placeholder=" ফোন নম্বর " required>
                            </div>
                            <div class="mb-4">

                                <input type="text" class="form-control" value="{{ old('address') }}" name="address"
                                    placeholder="এড্রেস  ">
                            </div>

                            <div class="image">
                                <img src="https://softtech-it.com/wp-content/uploads/2022/12/bkash_payment_logo.png" style="width:100%" alt="">
                                <p>আপনার বিকাশ অ্যাকাউন্ট থেকে মোট {{ $data->price }} টাকা বিকাশ করুন । তারপর অনুগ্রহ করে নিচের ফর্মটি ফিল আপ করুন ।</p>
                                <p class="mt-3 mb-3">Bkash Personal Number: <span class="text-success fw-bolder">{{ $data->payment_number }}</span></p>
                            </div>
                            <div class="mb-4">
                                 <label for="">Your BKash Number</label>
                                <input type="text" class="form-control" value="{{ old('customer_bkash_number') }}" name="customer_bkash_number"
                                    placeholder="Bkash Number" required>
                            </div>
                            <div class="mb-4">
                                <label for="">BKash Transaction ID</label>
                               <input type="text" class="form-control" value="{{ old('transaction_id') }}" name="transaction_id"
                                  required>
                           </div>
                           <div class="mb-4">
                            <label for="">Order Note</label>
                            <textarea name="order_note"class="form-control" placeholder="Order Note"></textarea>
                           </div>
                           <div>
                             <button class="btn btn-outline-warning w-100">অর্ডার নিশ্চিত করুন</button>
                           </div>
                        </form>

                    </div>

                </div>
                <div class="col-md-4 col-12">
                     <h2 class="fw-bolder mb-3">Order Summary</h2>
                     <p>{{ $data->title }} Plan : {{ $data->price }}</p>
                     <hr>
                     <p class="fw-bolder">Total Due Today = {{ $data->price }}BDT</p>
                </div>
            </div>
        </div>
    </div>
@endsection
