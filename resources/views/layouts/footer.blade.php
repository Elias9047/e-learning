<?php 
$sitesetting= DB::table('site_settings')->first();
$quick_links= DB::table('pages')->where('type','link')->latest();
$descs= DB::table('pages')->where('type','description')->get();
?>  
  {{-- // pages --}}
  <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">

    @if($quick_links->count() > 0)
        <h4 class="text-white mb-3">{{ $quick_links->first()->title }}</h4>
    @endif

    @foreach($descs as $item)
        <a class="btn btn-link" href="{{ route('page-details', $item->slug) }}">
            {{ $item->title }}
        </a>
    @endforeach

</div>

                {{-- Contact --}}
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>{{ $sitesetting->address }}</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>{{ $sitesetting->phone }}</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>{{ $sitesetting->email }}</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="{{ $sitesetting->twitter }}"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href="{{ $sitesetting->facebook }}"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="{{ $sitesetting->youtube}}"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="{{ $sitesetting->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-12 text-center  mb-3 mb-md-0">
                        Copyright &copy;All Right Reserved. <a class="border-bottom" href="{{ url('/') }}">{{ $sitesetting->name }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>