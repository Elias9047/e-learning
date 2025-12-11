
<?php 

// $settings = DB::table('settings')->first();
$sitesetting= DB::table('site_settings')->first();
$quick_links= DB::table('pages')->where('type','link')->get();
$descs= DB::table('pages')->where('type','description')->get();
?>

<style>
    
footer.footer {
    background-color: #004AAD; 
    color: #fff;
    position: relative;
    width: 100%;
}

/* Ensure full page height to push footer to bottom */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
}

/* Main content wrapper to push footer down */
body > .container, body > main, body > .content-wrapper {
    flex: 1 0 auto;
}

/* Footer stays at bottom, no matter content height */
footer.footer {
    flex-shrink: 0;
    padding-bottom: 30px;
}

/* Optional: remove white space issue in small devices */
@media (max-width: 992px) {
    body {
        padding-bottom: 0 !important;
    }
    footer.footer {
        padding-bottom: 50px;
    }
}
</style>

 <footer class="footer section-padding pb-0">
        <div class="container">
            <div class="row">
                <div class="col-6 col-lg-3">

                    <div class="footer-card">
                         <img src="{{ asset($site_setting->logo ?? '') }}" alt="Logo" height="60" width="auto">

                        <ul class="footer-link pt-2 pt-md-3">

                            <li class="link"><a href="javascript:void(0);" class="link"><i class="fa-solid fa-envelope-open me-2"></i>{{$sitesetting->email ?? ''}}</a></li>
                            <li class="link"><a href="javascript:void(0);" class="link"><i class="fa-solid fa-phone me-2"></i>{{$sitesetting->phone ?? ''}}</a></li>
                            <!-- <li class="link"><i class="fa-solid fa-location-dot me-2"></i>Malibag, Dhaka, Bangladesh</li> -->
                        </ul>
                    </div>

                </div>

                <div class="col-6 col-lg-3">
                    <div class="footer-card">
                        @foreach ($quick_links as $item)
                            <h2 class="sub-heading"><a class="text-white" href="{{$item->link}}">{{$item->title}}</a></li>
                        @endforeach

                        <ul class="footer-link">
                             @foreach ($descs as $item)
                             <li class="link"><a class="link" href="{{ route('page-details', $item->slug) }}" ><i class="fa-solid fa-angle-right me-2"></i>{{$item->title}}</a></li>
                             @endforeach

                        </ul>
                    </div>
                </div>


                <div class="col-12 col-lg-6">
                    <div class="footer-card">
                        <h2 class="sub-heading">Subscribe</h2>

                        <p class="card-text pt-2">Subscribe our news later to get more information in 2x faster!</p>

                        <form class="row g-2 mt-1 mt-md-2">
                            <div class="col-8">
                                <label for="subscrive-mail" class="visually-hidden">Email</label>
                                <input type="email" class="form-control" id="subscriveMail" placeholder="Enter your email">
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary">subscribe</button>
                            </div>
                        </form>

                    </div>

                </div>
            </div>



            <hr class="mb-0 mt-4">
            <div class="d-flex justify-content-between py-2 py-md-3">
                <small class="copy-right">&copy;2025 reserved by - <span class="brand-name">Go Learn Bangladesh</span></small>
                {{-- //social media icon --}}
                <ul class="d-flex social-media m-0">
                    <li class="social-link pb-0"><a href="{{$sitesetting->facebook ?? ''}}"><i class="fa-brands fa-facebook"></i></a></li>
                    <li class="social-link pb-0"><a href="{{$sitesetting->linkedin ?? ''}}"><i class="fa-brands fa-linkedin"></i></a></li>
                    <li class="social-link pb-0"><a href="{{$sitesetting->twitter ?? ''}}"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li class="social-link pb-0"><a href="{{$sitesetting->instagram ?? ''}}"><i class="fa-brands fa-instagram"></i></a></li>
                    <li class="social-link pb-0"><a href="{{$sitesetting->youtube ?? ''}}"><i class="fa-brands fa-youtube"></i></a></li>
                </ul>

            </div>
        </div>

    </footer>
