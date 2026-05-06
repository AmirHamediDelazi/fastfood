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
                    <h1>سبد خرید</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('siteHome') }}">صفجه اصلی</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop') }}">فروشگاه</a></li>
                            <li class="breadcrumb-item active" aria-current="page">سبد خرید</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <section class="cart-section pt-100 pb-70 bg-black">
        <div class="container">
            <div class="cart-table cart-table-dark">
                <table>
                    <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>نام محصول</th>
                        <th>شناسه</th>
                        <th>قیمت تکی</th>
                        <th>تعداد</th>
                        <th>مجموع هزینه</th>
                    </tr>
                    </thead>
                    <tbody>
                    <form id="quantity_form" action="{{ route('site.cart.update') }}" method="post">
                        @csrf
                        @method('PUT')
                        @foreach( Cart::getContent() as $cart )
                            <tr>
                                <td class="cancel"><a href="{{ route('site.cart.remove', ['id' => $cart->id]) }}"><i
                                            class='flaticon-cancel'></i></a></td>
                                <td>
                                    <div class="product-table-info">
                                        <div class="product-table-thumb">
                                            <img
                                                src="{{ asset(env('UPLOAD_IMAGE_PATH') . $cart->associatedModel->image) }}"
                                                alt="product">
                                        </div>
                                    </div>
                                </td>
                                <td class="td-product-name">{{ $cart->name }}</td>
                                <td>{{ $cart->id }}</td>
                                <td>{{ $cart->price }}</td>
                                <td>
                                    <div class="cart-quantity">
                                        <button class="qu-btn dec">-</button>
                                        <input type="text" class="qu-input" name="quantity[{{ $cart->id }}]"
                                               value="{{ $cart->quantity }}">
                                        <button class="qu-btn inc">+</button>
                                    </div>
                                </td>
                                <td class="td-total-price">{{ Cart::get($cart->id)->getPriceSum() }}</td>
                            </tr>
                        @endforeach
                    </form>
                    </tbody>
                </table>
            </div>
            <div class="row justify-content-between align-items-center mt-30">
                <div class="col-sm-12 col-md-4 col-lg-5">
                    <div class="cart-coupon cart-info-item">
                        <form method="post" action="{{ route('site.coupon.check') }}">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="code" class="form-control"
                                       placeholder="کد تخفیف را وارد کنید ">
                                <button type="submit" class="btn">افزودن کد تخفیف</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-3">
                    <div class="cart-update cart-info-item">
                        <a href="{{ route('site.cart.clear') }}" class="btn full-width">خالی کردن سبد خرید</a>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 col-lg-3">
                    <div class="cart-update cart-info-item">
                        <button type="submit" class="btn full-width" form="quantity_form">بروزرسانی کارت</button>
                        {{-- Had to use input outside of form so i wouldn't have to rearrange ui elements!! --}}
                        {{--<input type="submit" class="btn full-width" form="quantity_form" value="بروزرسانی کارت">--}}
                        {{--<a href="#" class="btn full-width">
                            بروزرسانی کارت
                        </a>--}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-8 col-lg-6 pb-30 offset-lg-3 offset-md-2">
                    <div class="cart-details mt-20">
                        <h3 class="cart-details-title color-white">مجموع هزینه ها</h3>
                        <div class="cart-total-box">
                            <div class="cart-total-item">
                                <h4>مجموع</h4>
                                <p>{{ number_format(Cart::getTotal()) }}</p>
                            </div>
                            <div class="cart-total-item">
                                <h4>کوپن تخفیف</h4>
                                <p>{{ number_format(session()->get('coupon.amount')) }}</p>
                            </div>


                            <div class="cart-total-item">
                                <h4>حمل و نقل</h4>
                                <p>{{ number_format(10000) }} تومان</p>
                            </div>
                            <div class="cart-total-item cart-total-bold">
                                <h4 class="color-white">مجموع</h4>
                                <p>{{ number_format(Cart::getTotal() - session()->get('coupon.amount') + 10000) }}</p>
                            </div>
                        </div>
                        <a href="{{ route('site.checkout') }}" class="btn">ورود به صفحه پرداخت</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
