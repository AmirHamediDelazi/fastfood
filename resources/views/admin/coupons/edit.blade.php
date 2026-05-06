@extends('admin.master')

@section('title','ویرایش کوپن')
@section('main-content')
    <div class="col-md-8 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form role="form" method="post" action="{{  route('admin.coupons.update', ['coupon' => $coupon->id])  }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">نام</label>
                        <input type="text" name="name" class="form-control" id="name"
                               value="{{ $coupon->name }}">
                    </div>
                    <div class="form-group">
                        <label for="code">کد</label>
                        <input type="text" name="code" class="form-control" id="code"
                               value="{{ $coupon->code }}">
                    </div>
                    <div class="form-group">
                        <label for="type">انتخاب نوع تخفیف</label>
                        <select class="form-select" name="type" id="type">
                            <option value="">انتخاب کنید</option>
                            <option {{ $coupon->type == 'amount' ? 'selected' : '' }} value="amount">تخفیف مبلغی
                            </option>
                            <option {{ $coupon->type == 'percentage' ? 'selected' : '' }} value="percentage">تخفیف
                                درصدی
                            </option>
                        </select>
                    </div>
                    <div class="form-group amt">
                        <label for="amount">مبلغ</label>
                        <input type="text" name="amount" class="form-control" id="amount" value="{{ $coupon->amount }}">
                    </div>
                    <div class="form-group prt">
                        <label for="percentage">درصد</label>
                        <input type="text" name="percentage" class="form-control" id="percentage"
                               value="{{ $coupon->percentage }}">
                    </div>
                    <div class="form-group mx-amt">
                        <label for="max_amount">سقف مبلغ درصدی</label>
                        <input type="text" name="max_amount" class="form-control" id="max_amount"
                               value="{{ $coupon->max_amount }}">
                    </div>
                    <div class="form-group" dir="ltr">
                        <label for="expired_at">تاریخ انقضاء</label>
                        <div class="input-group">
                            <div class="input-group-prepend order-2">
                                <span class="input-group-text" id="expire_span">
                                    <i class="fas fa-calendar"></i>
                                </span>
                            </div>
                            <input type="text" name="expired_at" class="form-control text-right"
                                   data-name="expire" id="expired_at" value="{{ $coupon->expired_at }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea name="body" class="form-control" id="body" rows="5">{{ $coupon->body }}</textarea>
                    </div>
                    <div class="form-group">
                        <ul>
                            @foreach( $errors->all() as $error )
                                <li class="text-danger small">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">ویرایش کوپن</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const sel = $('[name="type"]');

        const dtp1Instance = new mds.MdsPersianDateTimePicker(document.getElementById('expire_span'), {
            targetTextSelector: '[data-name="expire"]',
            enableTimePicker: true
        });

        function selected() {
            if (sel.val() === 'amount') {
                $('.amt').css('display', 'block');
                $('.prt').css('display', 'none');
                $('.mx-amt').css('display', 'none');
            } else if (sel.val() === 'percentage') {
                $('.amt').css('display', 'none');
                $('.prt').css('display', 'block');
                $('.mx-amt').css('display', 'block');
            }
        }

        $(document).ready(function () {
            if (sel.val() != null) {
                selected();
            }
            sel.change(function () {
                selected();
            });
        });
    </script>
@endsection
