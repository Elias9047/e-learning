@extends('layouts.app')

@section('content')

<style>
  
    /* Blog Card */
    .blog-card {
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    .blog-card img {
        height: 220px;
        width: 100%;
        object-fit: cover;
    }
    .blog-card .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        min-height: 48px;
    }
    .blog-card .card-text {
        font-size: 0.95rem;
        color: #555;
    }
    .blog-tag {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
    }

    /* Banner Fix */
    .page-top-wrap ul {
    list-style: none;
    padding: 0;
    margin: 0;
    }

    .page-top-wrap ul li {
    list-style: none;
    }

    .page-top {
        padding: 120px 0 80px 0;
        position: relative;
        z-index: 1;
    }
    .page-top:before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
    }
    .page-top-wrap h1 {
        font-size: 48px;
        font-weight: 700;
    }
    .page-top-wrap ul {
        gap: 5px;
    }
</style>

<main>

    <!-- Banner Section -->
    <section class="page-top margin-top"
        style="
            background-image: url({{ asset('frontend/frontAssets/img/top-cover.jpg') }});
            background-size: cover;
            background-position: center;
        ">
        <div class="page-top-wrap text-center text-white">
            <h1 class="heading text-light">Latest Blogs</h1>
            <ul class="d-flex justify-content-center">
                <li><a href="/" class="link text-white">Home</a></li>
                <li><span class="mx-2"><i class="fa-solid fa-angle-right"></i></span></li>
                <li><a href="#" class="link text-white">Blogs</a></li>
            </ul>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blogs section-padding" style="padding: 70px 0;">
        <div class="container">

            <div class="section-top text-center mb-5">
                <h5 class="section-heading">Latest Blogs</h5>
                <h1 class="section-title">It may help you to grow</h1>
                <p class="text-muted w-75 mx-auto">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam tempora officiis odit distinctio iste sed?
                </p>
            </div>

            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4">

                @foreach ($blogs as $blog)
                <div class="col d-flex">
                    <div class="blog-card card shadow-sm h-100">
                        <img src="{{ asset($blog->image ?? '') }}" class="card-img-top" alt="{{ $blog->title }}">
                        
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted">
                                    {{ Carbon\Carbon::parse($blog->created_at)->format('d-M-Y') }}
                                </small>
                                <span class="blog-tag badge bg-warning">
                                    {{ $blog->category->name }}
                                </span>
                            </div>

                            <h5 class="card-title">{{ $blog->title }}</h5>

                            <p class="card-text flex-grow-1 mt-2">
                                {{ Str::limit(strip_tags($blog->description), 120, '...') }}
                            </p>

                            <a href="{{ route('blog-details',$blog->slug) }}" class="link mt-auto text-primary">
                                Read more <i class="fa-solid fa-arrow-right-long ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>

</main>
@endsection
