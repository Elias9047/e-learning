<section class="sptb py-5">
    <div class="container">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-xl-12s col-lg-12 col-md-12 mb-4">
                <div class="card shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-white card-title mb-0" style="font-size: 16px;">My Dashboard</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="profile-pic position-relative mb-3">
                            <span class="bg-success rounded-circle position-absolute top-0 start-100 translate-middle p-2 border border-white" data-bs-toggle="tooltip" title="Online"></span>
                            @if($user->image)
                                <img src="{{asset($user->image)}}" class="rounded-circle border border-light" alt="user" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{asset('frontend/assets/images/users/female/25.jpg')}}" class="rounded-circle border border-light" alt="user" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                        </div>
                        <a href="{{ route('student.information') }}" class="text-dark"><h5 class="mb-0 fw-semibold" style="font-size:14px;">{{ $user->name }}</h5></a>
                        <small class="text-muted" style="font-size:12px;">(ID: {{ $user->user_id }})</small>
                    </div>

                    <ul class="list-group list-group-flush sidebar-menu" style="font-size: 13px;">
                        <li class="list-group-item"><a href="{{ route('student.information') }}"><i class="typcn typcn-edit fs-6 me-2"></i>Edit Profile</a></li>
                        <li class="list-group-item"><a href="{{ route('student.change-password') }}"><i class="typcn typcn-edit fs-6 me-2"></i>Change Password</a></li>
                        <li class="list-group-item"><a href="{{ route('student.my-courses') }}"><i class="typcn typcn-briefcase fs-6 me-2"></i>My Courses</a></li>
                         <li class="list-group-item"><a href="{{ route('student.courseVideo') }}"><i class="typcn typcn-briefcase fs-6 me-2"></i>Course video</a></li>
                        <li class="list-group-item"><a href="{{ route('student.join-class') }}"><i class="typcn typcn-briefcase fs-6 me-2"></i>Join Class</a></li>
                        <li class="list-group-item"><a href="{{ route('student.homework-submit') }}"><i class="typcn typcn-briefcase fs-6 me-2"></i>Homework Submit</a></li>
                        <li class="list-group-item"><a href="{{ route('student.student-exam') }}"><i class="typcn typcn-pen fs-6 me-2"></i>Exam</a></li>
                        <li class="list-group-item"><a href="{{ route('student.result') }}"><i class="typcn typcn-pen fs-6 me-2"></i>Result</a></li>
                        <li class="list-group-item"><a href="{{ route('student.notice') }}"><i class="typcn typcn-pen fs-6 me-2"></i>Notice</a></li>
                        <li class="list-group-item"><a href="{{ route('student.askaquestion') }}"><i class="typcn typcn-pen fs-6 me-2"></i>Ask a Question</a></li>
                        <li class="list-group-item"><a href="{{ route('student.viewallquestions') }}"><i class="typcn typcn-pen fs-6 me-2"></i>View All Questions</a></li>
                        <li class="list-group-item"><a href="{{ route('student.study-material') }}"><i class="typcn typcn-pen fs-6 me-2"></i>Study Material</a></li>
                        <li class="list-group-item"><a href="{{route('student.student.order')}}"><i class="typcn typcn-shopping-cart fs-6 me-2"></i>Orders</a></li>
                        <li class="list-group-item"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="typcn typcn-power-outline fs-6 me-2"></i>Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                {{ csrf_field() }}
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
