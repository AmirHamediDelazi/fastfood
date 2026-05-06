@extends('site.master')

@section('main-content')
    <div class="header-bg header-bg-page">
        <div class="header-padding position-relative">
            <div class="header-page-shape">
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-1.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-2.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-3.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-1.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-4.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-1.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-3.png') }}" alt="shape">
                </div>
            </div>
            <div class="container">
                <div class="header-page-content">
                    <h1>وبلاگ</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">صفجه اصلی</a></li>
                            <li class="breadcrumb-item active" aria-current="page">وبلاگ</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <section class="blog-section p-tb-100 bg-black">
        <div class="container">
            <div class="row">
                @foreach($posts as $post)
                    <div class="col-sm-12 col-md-6 col-lg-4 pb-30 blog-grid-item">
                        <div class="blog-card blog-card-maincolor">
                            <div class="blog-card-thumb">
                                <a href="{{ route('blogDetails', ['post' => $post->id]) }}">
                                    <img class="w-100" src="{{ asset(env('UPLOAD_IMAGE_PATH') . $post->image) }}"
                                         alt="blog">
                                </a>
                            </div>
                            <div class="blog-card-content">
                                <ul class="blog-entry">
                                    <li><i class="flaticon-calendar-1"></i>{{ verta($post->created_at) }}</li>
                                    <li><i class="flaticon-man-user"></i> بوسیله {{ $post->writer }}</li>
                                </ul>
                                <h3><a href="{{ route('blogDetails', ['post' => $post->id]) }}">{{ $post->title }}</a></h3>
                                <p>توضیحات کوتاه در مورد خبر در این بخش است</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center">
                <a href="#" class="btn load-more-btn">
                    <span class="load-more-text">مشاهده بیشتر</span>
                    <span class="load-more-icon"><i class="icofont-refresh"></i></span>
                </a>
            </div>
        </div>
    </section>
@endsection
