@extends('layouts.app2')

@section('content')
<!--Section-->
<div class="banner-1 cover-image  bg-background2"
    data-image-src="{{ asset('frontend') }}/assets/images/banners/banner1.jpg">




    {{-- @include('layouts.header') --}}


    <section style="margin-bottom:60px">
        <div class="sptb-2 sptb-tab">
            <div class="header-text mb-0">
                <div class="container">
                    <div class="text-center text-white mb-7">
                        <h1 class="mb-1">COURSES</h1>
                        <p>Home/ Courses/ {{$data->title ?? null}}</p>
                    </div>

                </div>
            </div>
        </div>
    </section>


</div>
<!--/Section-->
<!-- <section> -->
<section class="mt-5" >
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-9 col-sm-12">
                <h4 style="font-weight:700">{{$data->title ?? null}}</h4>
                <div class="d-flex justify-content-between mt-3" style="width:200px">
                    <button class="badge badge-success border-0">Best Seller</button>
                    <div class="d-flex">
                        <i class="fa fa-star text-warning me-1" style="font-size:20px" aria-hidden="true"></i>
                        <i class="fa fa-star text-warning me-1" style="font-size:20px" aria-hidden="true"></i>
                        <i class="fa fa-star text-warning me-1" style="font-size:20px" aria-hidden="true"></i>
                        <i class="fa fa-star text-warning me-1" style="font-size:20px" aria-hidden="true"></i>
                        <i class="fa fa-star-o" style="font-size:20px" aria-hidden="true"></i>


                    </div>
                </div>
                <div class="d-flex justify-content-between mt-3" style="width:200px">
                    <h5><i class="fa fa-users me-3" aria-hidden="true"></i>{{$data->total_enrolled ?? null }} students enrolled
                    </h5>

                </div>
                <div class="mt-3 mb-4" style="border-radius:10px">
                    <img src="{{ asset($data->image) }}" style="width:100%;height:470px;border-radius:10px;" ></img>
                </div>
                <div class="card p-3">
                    <h3 style="font-weight:600" class="mb-3">Overview</h3>
                    <h4 style="font-weight:600" style="font-size:15px">Course Description</h4>
                    <p style="font-size:17px">{{$data->title ?? null}} Course Details: Total Classes: {{$data->course_duration ?? null}}
                        Class Duration- {{$data->daily_hour ?? null}} Hours. Class Room: Offline Lab Room</p>

                </div>

                <div class="card p-3">
                    <h3>Course Content</h3>
                    <p>{!! $data->description !!}</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-12">
                <div class="card p-3">
                    <h3 class="text-center" style="font-weight:600">৳ {{$data->price ?? null}}</h3>
                    <a class="btn btn-success btn-block addToCart w-75 mt-2 mb-3"
                        style="margin:0 auto;border-radius:20px;color:white;font-weight:600"
                        href="{{ route('add.to.cart', $data->id) }}">Enroll Course</a>
                    <h5 class="mt-3 mb-2">Includes</h5>
                    <h5 style="font-size:17px"><i class="fa fa-key me-3 mb-2" aria-hidden="true"></i>Full time access
                    </h5>
                    <h5 style="font-size:17px"><i class="fa fa-television me-3 mb-2" aria-hidden="true"></i>Access on
                        mobile and Tv</h5>
                    <h5 style="font-size:17px"><i class="fa fa-bolt me-3 mb-2" aria-hidden="true"></i>Assignments</h5>
                    <h5 style="font-size:17px"><i class="fa fa-trophy me-3" aria-hidden="true"></i>Certificate of
                        completion</h5>

                </div>
                <style>
                .features hr {
                    margin-top: 0rem !important;
                    margin-bottom: 1rem !important;
                }
                </style>
                <div class="card p-3 mt-4">
                    <h3 style="font-weight:600">Course Features</h3>
                    <div class="w-75 mt-3 features">
                        <div class="d-flex justify-content-between mb-2">
                            <h4>Lectures</h4>
                            <h4>{{$data->lectures ?? null}}</h4>
                        </div>
                        <hr>
                        </hr>

                        <div class="d-flex justify-content-between mb-2">
                            <h4>Quizzes</h4>
                            <h4>{{$data->quizzes ?? null}}</h4>
                        </div>
                        <hr>
                        </hr>
                        <div class="d-flex justify-content-between mb-2">
                            <h4>Skill level</h4>
                            <h4>{{$data->skill_level ?? null}}</h4>
                        </div>
                        <hr>
                        </hr>
                        <div class="d-flex justify-content-between mb-2">
                            <h4>Assessments</h4>
                            <h4>{{$data->assessments ?? null}}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection




<!-- @extends('layouts.app2')

@section('content')
<main>
    <section id="banner" class="home_banner course-details-banner">
       <div class="container">
          <h1 class="text-center mb-3">{{ $data->title }}</h1>
          <p class="text-center">Home/ <span class="text-danger">{{ $data->title }}</span></p>
       </div>
    </section>

 </main>
 <section class="course-details">
    <div class="container">
       <div class="row">
          <div class="col-md-8 col-12">
             <div class="course-details-image mt-5">
                <img src="{{ asset($data->image ?? null)}} " class="w-100" alt>

             </div>
             <div class="course-intro mt-2">
                <h1 style="color:#121053;font-weight:600">{{ $data->title ?? null}}</h1>
                <p style="color:#121053">{{ $data->short_description ?? null}}</p>

             </div>
             <div class="course-module mt-4">
                <div class="row">
                   <h3 class="pb-3">কোর্স মডিউল</h3>
                     <p>{!! $data->description !!}
                </div>
             </div>
             <div class="course-time">
                <h3 class="pb-4">ক্লাসের সময়</h3>
                <table class="table table-bordered shadow">
                   <thead>
                      <tr class="text-center" style="background-color:#A4D3FF">

                         <th scope="col">সাপ্তাহিক</th>
                         <th scope="col">কোর্স সময়কাল
                         </th>

                      </tr>
                   </thead>
                   <tbody>
                      <tr class="text-center">

                         <td>{{ $data->day ?? null}} দিন </td>
                         <td>{{ $data->course_duration ?? null}} মাস
                         </td>

                      </tr>

                   </tbody>
                </table>
             </div>
             <div class="course-education mt-5">
                <div class="row">
                  {!! $data->description_long ?? null !!}
                     {{-- <div class="col-md-5 col-12 pt-3">
                        <h2 class="pb-3">শিক্ষা</h2>
                        <p><i class="fa fa-check"></i> লোগো ডিজাইন করতে পারবে</p>
                        <p><i class="fa fa-check"></i> ব্যানার ডিজাইন করতে
                           পারবে</p>
                        <p><i class="fa fa-check"></i> ল্যাবেল ডিজাইন করতে
                           পারবে</p>
                        <p><i class="fa fa-check"></i> বক্স ডিজাইন করতে পারবে</p>
                        <p><i class="fa fa-check"></i> ফ্লায়ার ডিজাইন করতে
                           পারবে</p>

                     </div>
                     <div class="col-md-2 col-12">

                     </div>
                     <div class="col-md-5 col-12">
                        <h2 class="pb-3">সুবিধা</h2>
                        <p><i class="fa fa-check"></i> বাসায় বসে ফ্রিলেন্সিং
                           মার্কেটপ্লেসে কাজ করে উপার্জন করার সুযোগ</p>
                        <p><i class="fa fa-check"></i> প্রোফেশনার কোম্পানি তে
                           পার্ট টাইম বা ফুল টাইম চাকরি করার সুযোগ</p>

                     </div> --}}
                </div>
             </div>
             <div class="curriculam mt-5">
                <div class="container">
                   <table class="table table-bordered">
                      <thead>
                         <tr class="text-center">
                            <th scope="col" style="background-color: #F6F6FC;" id="curriculamm"><i
                                  class="fa fa-building"></i>
                               <span>Curriculam</span>
                            </th>
                            <th scope="col" style="background-color: #EFEFF9;" id="instuctor"><i
                                  class="fa fa-graduation-cap"></i> <span>Instructor</span></th>
                            <th scope="col" style="background-color: #EFEFF9;" id="success"><i
                                  class="fa fa-trophy"></i>
                               <span>Success</span>
                            </th>

                         </tr>
                      </thead>

                   </table>
                  @if($datas != '')
                     @foreach($datas as $item)
                        @if($data->id == $item->course_id)
                           <div id="curicullams{{$item->id}}">
                              <div class="accordion" id="accordionExample">
                                 <div class="accordion-item mb-3">
                                    <h2 class="accordion-header" id="headingOne">
                                       <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                             data-bs-target="#collapseOne{{$item->id}}" aria-expanded="true" aria-controls="collapseOne">
                                             ক্লাস {{$item->class ?? null}}
                                       </button>
                                    </h2>
                                    @php
                                    $lessons = json_decode($item->lesson);
                                    @endphp
                                    @foreach($lessons as $lesson)
                                       <div id="collapseOne{{$item->id}}" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                          data-bs-parent="#accordionExample">
                                          <div class="accordion-body">

                                             <p><i class="fa fa-play-circle" aria-hidden="true"></i> {{ $lesson }}</p>

                                          </div>
                                       </div>
                                    @endforeach
                                 </div>
                              </div>
                           </div>
                        @endif
                     @endforeach
                  @endif
                   {{-- <div id="teacher">
                      <p>Lorem ipsum dolor, sit amet consectetur
                         adipisicing elit. Quo dolorem facere ipsa
                         inventore id veritatis numquam assumenda
                         perspiciatis sint iusto?</p>
                   </div>
                   <div id="successs">
                      <a href="#">স্টুডেন্টদের সফলতা দেখতে এখানে ক্লিক করুন</a>
                   </div> --}}
                </div>
             </div>
          </div>
          <div class="col-md-4 col-12">
             <div class="course-category mt-5">
                <h5>Categories : <span>{{ $data->category->name ?? null}}</span></h5>
                <h5>Reviews : <i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star"
                      aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star"
                      aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i></h5>
                <h5>Price : {{ $data->regular_price }}</h5>
                <a class="btn discount_course" data-bs-toggle="modal"
                data-bs-target="#exampleModal"
                >
                    {{ $data->discount_percent }}%  ডিস্কাউন্ট পেতে ক্লিক করুন
                </a>
                <br>
                <a href="#" class="btn text-white fw-bolder mt-2" style="background-color: #F48D0C;">Register Now <i
                      class="fa fa-long-arrow-right text-light"></i>
                </a>

             </div>
             <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('discount.request') }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Discount Request Form</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Hidden Course ID -->
                                <input type="hidden" name="course_id" value="{{ $data->id }}">

                                <!-- Name Field -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>

                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone" required>
                                </div>
                                <!-- Mentor ID Field -->
                                <div class="mb-3">
                                    <label for="mentor_id" class="form-label">Mentor Name</label>
                                    <input type="text" class="form-control" id="mentor_id" name="mentor_id" required>
                                </div>
                                <!-- Note Field -->
                                <div class="mb-3">
                                    <label for="note" class="form-label">Note</label>
                                    <textarea class="form-control" id="note" name="note" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
             <div class="course-features">
                <h4 class="mt-4">Course Features</h3>
                   <div class="course-features-item mt-4">
                      <p><span class="first-part"><i class="fa fa-clock-o"></i>
                         </span><span class="second-part">সময়কাল :</span><span class="third-part">{{ $data->course_duration }} মাস</span></p>
                      <p><span class="first-part"><i class="fa fa-bell fs-6" aria-hidden="true"></i>
                         </span><span class="second-part">দক্ষতা প্রয়োজনীয়তা
                            :</span><span class="third-part">বিগেনার</span></p>
                      <p><span class="first-part"><i class="fa fa-globe" aria-hidden="true"></i>

                         </span><span class="second-part">ভাষা :</span><span class="third-part">বাংলা</span></p>
                      <p><span class="first-part"><i class="fa fa-users fs-6"></i>
                         </span><span class="second-part">শিক্ষার্থী :</span><span class="third-part">{{ $data->student_or_pro }}</span></p>
                      <p><span class="first-part"><i class="fa fa-smile-o fs-5"></i>
                         </span><span class="second-part">এসাইনমেন্ট :</span><span class="third-part">{{ $data->assessments }}</span></p>
                   </div>
             </div>
             <div class="course-talk">
                <p>
                   {{ $data->teacher->description ?? null}}
                </p>
             </div>
             <div class="course-talks mt-5 mb-5">
                <div class="row">
                   <div class="col-md-3 col-3">
                      <img
                         src="{{ asset($data->teacher->user->image ?? null) }}"
                         alt>
                   </div>
                   <div class="col-md-9 col-9">
                      <h4 class="fw-bold">{{ $data->teacher->user->name ?? null }}</h4>
                      <p>{{ $data->teacher->qualification ?? null}}</p>

                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>

 </section>
@endsection -->
