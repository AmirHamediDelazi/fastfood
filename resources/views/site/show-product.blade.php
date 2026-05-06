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

                </div>
                <div class="header-page-shape-item">
                    <img src="{{ asset('site/images/header-shape-1.png') }}" alt="shape">
                </div>
                <div class="header-page-shape-item">

                </div>
            </div>
            <div class="container">
                <div class="header-page-content">
                    <h1>جزییات محصول</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">صفجه اصلی</a></li>
                            <li class="breadcrumb-item active" aria-current="page">جزییات محصول</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <div class="product-details-section pt-100 pb-70 bg-black">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-5 pb-30">
                    <div class="product-details-item">
                        <div class="product-details-slider">
                            <div class="product-details-for popup-gallery">
                                <div class="product-for-item">
                                    <a href="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"><img
                                            src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                            alt="product"></a>
                                </div>
                                <div class="product-for-item">
                                    <a href="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"><img
                                            src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                            alt="product"></a>
                                </div>
                                <div class="product-for-item">
                                    <a href="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"><img
                                            src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                            alt="product"></a>
                                </div>
                            </div>
                            <div class="product-details-nav">
                                <div class="product-nav-item">
                                    <div class="product-nav-item-inner">
                                        <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                             alt="product">
                                    </div>
                                </div>
                                <div class="product-nav-item">
                                    <div class="product-nav-item-inner">
                                        <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                             alt="product">
                                    </div>
                                </div>
                                <div class="product-nav-item">
                                    <div class="product-nav-item-inner">
                                        <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}"
                                             alt="product">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 pb-30">
                    <div class="product-details-item">
                        <div class="product-details-caption">
                            <div class="product-status product-status-danger mb-20">
                                جدید
                            </div>
                            <h3 class="mb-20 color-white">{{ $product->name }}</h3>
                            <h4 class="mb-20 product-id">شناسه :{{ $product->id }}</h4>
                            <div class="review-star mb-20">
                                <ul>
                                    <li class="full-star"><i class="flaticon-star-1"></i></li>
                                    <li class="full-star"><i class="flaticon-star-1"></i></li>
                                    <li class="full-star"><i class="flaticon-star-1"></i></li>
                                    <li class="full-star"><i class="flaticon-star-1"></i></li>
                                    <li class="full-star"><i class="flaticon-star-2"></i></li>
                                </ul>
                                <p>امتیاز 4</p>
                            </div>
                            <div class="product-details-price mb-20">
                                <h4 style="display: inline-block">قیمت اصلی: <h4 style="color: #ffcc00; display: inline-block; margin-right: 5px;">{{ $NumberHelper::toPersianNumbers($product->price) }}</h4>
                                </h4>
                                @if( $product->sale_price != 0 )
                                    <br>
                                    <h4 style="display: inline-block"> قیمت ویژه: <h4 style="color: #ffcc00; display: inline-block; margin-right: 5px;">{{ $NumberHelper::toPersianNumbers($product->sale_price) }}</h4>
                                    </h4>
                                @endif
                            </div>
                            <div class="product-details-para mb-20">
                                <p>{{ $product->body }}</p>
                            </div>
                            <div class="product-action-info mb-20">
                                <h4>دسته بندی:</h4>
                                <ul class="product-size-list">
                                    <li class="active">{{ $product->category->name }}</li>
                                </ul>
                            </div>
                            <div class="product-action-info mb-20">
                                <div class="d-flex flex-wrap align-items-center
                                    product-quantity">
                                    <button class="btn btn-icon product-quantity-item">
                                        خرید آنلاین
                                        <i class="flaticon-shopping-cart-black-shape"></i>
                                    </button>
                                    <div class="cart-quantity product-quantity-item">
                                        <button class="qu-btn dec">-</button>
                                        <input type="text" class="qu-input" value="1">
                                        <button class="qu-btn inc">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="product-action-info">
                                <div class="product-add-wishlist">
                                    <a href="#"><i class="flaticon-heart"></i>علاقه مندی ها</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product-details-tab below-border">
                <ul class="product-details-tab-list">
                    <li class="{{ $errors->any() ? '' : 'active' }}" data-product-tab-list="1">توضیحات</li>
                    <li class="{{ $errors->any() ? 'active' : '' }}" data-product-tab-list="2">نطرات <span>({{ $NumberHelper::toPersianNumbers($comments->count()) }})</span></li>
                </ul>
                <div class="product-tab-information">
                    <div class="product-tab-information-item active {{ $errors->any() ? '' : 'active' }}" data-product-details-tab="1">
                        <div class="product-description mb-30">
                            <p>{{ $product->body }}</p>
                        </div>
                    </div>
                    <div class="product-tab-information-item {{ $errors->any() ? 'active' : '' }}" data-product-details-tab="2">
                        <div class="product-review-list">
                            @foreach($comments as $comment)
                                <div class="testimonial-carousel-item bg-main product-review-item">
                                <p class="carousel-para">{{ $comment->body }}</p>
                                <div class="carousel-info-grid">
                                    <div class="carousel-info text-end">
                                        <div class="review-star">
                                            <ul class="justify-content-end">
                                                <li class="full-star"><i class="flaticon-star-1"></i></li>
                                                <li class="full-star"><i class="flaticon-star-1"></i></li>
                                                <li class="full-star"><i class="flaticon-star-1"></i></li>
                                                <li class="full-star"><i class="flaticon-star-1"></i></li>
                                                <li class="full-star"><i class="flaticon-star-1"></i></li>
                                            </ul>
                                        </div>
                                        <h3 class="carousel-name">{{ $comment->user->name }}</h3>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="product-review-area">
                            <div class="sub-section-title">
                                <h3 class="color-white">اضافه کردن نظر</h3>
                            </div>
                            <form method="post" action="{{ route('site.comments.store') }}">
                                @csrf
                                <div class="form-review mb-20">
                                    <fieldset class="rating">
                                        <ul>
                                            <li>
                                                <input type="radio" id="star5" name="rating" value="5"/>
                                                <label class="full" for="star5"></label>
                                                <input type="radio" id="star4half" name="rating" value="4 and a half"/>
                                                <label class="half" for="star4half"
                                                       title="Pretty good - 4.5 stars"></label>
                                            </li>
                                            <li>
                                                <input type="radio" id="star4" name="rating" value="4"/>
                                                <label class="full" for="star4"></label>
                                                <input type="radio" id="star3half" name="rating" value="3 and a half"/>
                                                <label class="half" for="star3half"></label>
                                            </li>
                                            <li>
                                                <input type="radio" id="star3" name="rating" value="3"/>
                                                <label class="full" for="star3"></label>
                                                <input type="radio" id="star2half" name="rating" value="2 and a half"/>
                                                <label class="half" for="star2half"></label>
                                            </li>
                                            <li>
                                                <input type="radio" id="star2" name="rating" value="2"/>
                                                <label class="full" for="star2"></label>
                                                <input type="radio" id="star1half" name="rating" value="1 and a half"/>
                                                <label class="half" for="star1half"></label>
                                            </li>
                                            <li>
                                                <input type="radio" id="star1" name="rating" value="1"/>
                                                <label class="full" for="star1"></label>
                                                <input type="radio" id="starhalf" name="rating" value="half"/>
                                                <label class="half" for="starhalf"></label>
                                            </li>
                                        </ul>
                                    </fieldset>
                                    <h4>افزودن امتیاز</h4>
                                </div>
                                <div class="comment-input-area">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <div class="form-group mb-20">
                                                <div class="input-group">
                                                    <textarea name="body" class="form-control @error('body') is-invalid @enderror" id="body" rows="5"
                                                              placeholder="اضافه کردن نظر*"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <div class="form-group mb-20">
                                                @if( $errors->any() )
                                                    <ul>
                                                        @foreach( $errors->all() as $error )
                                                            <li class="text-danger">{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="custom-control custom-checkbox mb-20">
                                                <input type="checkbox" class="custom-control-input" id="review1">
                                                <label class="custom-control-label" for="review1">یک متن مرتبط در زمینه
                                                    عنوان مورد نظر را در این بخش می نویسیم تا مفهوم کلیه بخش مورد نظر را
                                                    به کاربر برسانیم .این بخش برای آگاهی کاربر از بخش مربوطه بسیار مهم
                                                    است.

                                                    .</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <input type="hidden" name="product_id" class="form-control" value="{{ $product->id }}">
                                            <button type="submit" class="btn full-width">ارسال نظر</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="related-product mt-50">
                <div class="sub-section-title">
                    <h3 class="color-white">محصولات مشابه</h3>
                </div>
                <div class="receipe-grid receipe-grid-three">
                    @foreach($similarProducts as $similarProduct)
                        <div class="receipe-item receipe-item-black pb-30">
                            <div class="receipe-item-inner">
                                <div class="receipe-image">
                                    <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $similarProduct->image) }}"
                                         alt="receipe">
                                </div>
                                <div class="receipe-content">
                                    <div class="receipe-info">
                                        <h3><a href="shop-details.html">{{ $similarProduct->name }}</a></h3>
                                        @if($similarProduct->sale_price != 0)
                                            <h4>{{ $NumberHelper::toPersianNumbers($similarProduct->sale_price) }}
                                                <del>{{ $NumberHelper::toPersianNumbers($similarProduct->price) }}</del>
                                            </h4>
                                        @else
                                            <h4>{{ $NumberHelper::toPersianNumbers($similarProduct->price) }}</h4>
                                        @endif

                                    </div>
                                    <div class="receipe-cart receipe-cart-main">
                                        <a href="#">
                                            <i class="flaticon-supermarket-basket"></i>
                                            <i class="flaticon-supermarket-basket"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
