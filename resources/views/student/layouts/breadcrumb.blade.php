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