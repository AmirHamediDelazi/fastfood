@extends('site.master')

@section('main-content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 margin-top-bottom">
                <div class="authentication-details">
                    <div class="authentication-details-item active" data-authentication-details="1">
                        <form method="post" action="{{ route('register') }}">
                            @csrf
                            <div class="form-group mb-20">
                                <div class="input-group">
                                    <input dir="rtl" name="name" value="{{ old('name') }}" type="text"
                                           class="form-control text-dark @error('name') is-invalid @enderror" placeholder="نام" />
                                </div>
                            </div>
                            <div class="form-group mb-20">
                                <div class="input-group">
                                    <input name="email" value="{{ old('email') }}" type="email"
                                           class="form-control text-dark @error('email') is-invalid @enderror" placeholder="نام کاربری" />
                                </div>
                            </div>
                            <div class="form-group mb-20">
                                <div class="input-group">
                                    <input name="password" value="{{ old('password') }}" type="password"
                                           class="form-control text-dark @error('password') is-invalid @enderror" placeholder="کلمه عبور" />
                                </div>
                            </div>
                            <div class="form-group mb-20">
                                <div class="input-group">
                                    <input name="password_confirmation" value="{{ old('password_confirmation') }}" type="password"
                                           class="form-control text-dark @error('password_confirmation') is-invalid @enderror" placeholder="تکرار دوباره کلمه عبور" />
                                </div>
                            </div>
                            @if($errors->any())
                                <ul>
                                @foreach($errors->all() as $error)
                                    <li class="text-danger">{{ $error }}</li>
                                @endforeach
                                </ul>
                            @endif
                            <div class="authentication-action mb-20">
                                <div class="authentication-action-item">
                                    <a href="forget-password.html">فراموشی رمز؟</a>
                                </div>
                                <div class="authentication-action-item">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="check3">
                                        <label class="custom-control-label" for="check3">مرا به خاطر بسپار</label>
                                    </div>
                                </div>
                            </div>
                            <div class="authentication-btn">
                                <button type="submit" name="register" class="btn full-width btn-border mb-20">ثبت نام</button>
                                <button class="btn full-width"><i class="icofont-google-plus"></i>ورود با گوگل</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
