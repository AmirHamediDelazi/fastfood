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
                    <h1>منو ما</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('siteHome') }}">صفجه اصلی</a></li>
                            <li class="breadcrumb-item active" aria-current="page">منو ما</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="menu-section bg-black p-tb-100">
        <div class="container position-relative">
            <div class="section-title">
                <small>منو غذایی</small>
                <h2 class="color-white">غذای مورد نظر را انتخاب کنید</h2>
            </div>
            <div class="menu-main-carousel-area">
                <div class="menu-main-thumb-nav">
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 2]) }}">
                                <img src=" {{ asset('site/images/menu-2.png') }}" alt="menu">
                            </a>
                            <p>پیتزا</p>
                        </div>
                    </div>
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 1]) }}">
                                <img src=" {{ asset('site/images/menu-1.png') }}" alt="menu">
                            </a>
                            <p>همبرگر</p>
                        </div>
                    </div>
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 3]) }}">
                                <img src=" {{ asset('site/images/menu-3.png') }}" alt="menu">
                            </a>
                            <p>ساندویچ</p>
                        </div>
                    </div>
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 4]) }}">
                                <img src=" {{ asset('site/images/menu-4.png') }}" alt="menu">
                            </a>
                            <p>اسنک</p>
                        </div>
                    </div>
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 5]) }}">
                                <img src=" {{ asset('site/images/menu-5.png') }}" alt="menu">
                            </a>
                            <p>بستنی</p>
                        </div>
                    </div>
                    <div class="menu-main-thumb-item menu-main-thumb-black">
                        <div class="menu-main-thumb-inner">
                            <a href="{{ route('menu', ['category' => 6]) }}">
                                <img src=" {{ asset('site/images/menu-6.png') }}" alt="menu">
                            </a>
                            <p>دسر</p>
                        </div>
                    </div>
                </div>
                <div class="menu-main-details-for">
                    <div class="menu-main-details-item">
                        <div class="receipe-grid receipe-grid-three">
                            @foreach($products as $product)
                                <div class="receipe-item receipe-item-black pb-30 receipe-grid-item">
                                    <div class="receipe-item-inner">
                                        <div class="receipe-image">
                                            <img class="w-100" src=" {{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}" alt="receipe">
                                        </div>
                                        <div class="receipe-content">
                                            <div class="receipe-info">
                                                <h3><a href="{{ route('showProduct', ['product' => $product->id]) }}">{{ $product->name }}</a></h3>
                                                @if($product->sale_price != 0)
                                                    <h4>{{ $NumberHelper::toPersianNumbers($product->sale_price) }}<del>{{ $NumberHelper::toPersianNumbers($product->price) }}</del></h4>
                                                @else
                                                    <h4>{{ $NumberHelper::toPersianNumbers($product->price) }}</h4>
                                                @endif

                                            </div>
                                            <div class="receipe-cart">
                                                <a href="{{ route('site.addToCart', ['product' => $product->id]) }}">
                                                    <i class="flaticon-supermarket-basket"></i>
                                                    <i class="flaticon-supermarket-basket"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center">
                            <a href="pro" class="btn load-more-btn">
                                <span class="load-more-text">مشاهده بیشتر</span>
                                <span class="load-more-icon"><i class="icofont-refresh"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="step-section p-tb-100 bg-black">
        <div class="container">
            <div class="section-title">
                <h2 class="color-white">مراحل رزرو غذا چگونه است؟</h2>
            </div>
            <div class="steps-box">
                <div class="row">
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="steps-item">
                            <h3>مرحله اول</h3>
                            <p>ابتدا از لیست محصولات غذای مورد نظر را انتخاب کنید .</p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <div class="steps-item">
                            <h3>مرحله دوم</h3>
                            <p>سپس هزینه غذاهایی که انتخاب کردید را اینترنتی پرداخت نمایید..</p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4 offset-md-3 offset-lg-0">
                        <div class="steps-item">
                            <h3>مرحله سوم</h3>
                            <p>غذاای انتخاب شده را درب منزل تحویل بگیرید و از خوردن آنها لذت ببرید .</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
