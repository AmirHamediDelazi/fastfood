@extends('admin.master')

@section('title','نمایش کوپن')
@section('main-content')
    <div class="col-md-6 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">نام</label>
                        <input type="text" id="name" class="form-control" value="{{ $coupon->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="code">کد</label>
                        <input type="text" class="form-control" id="code" value="{{ $coupon->code }}" readonly>
                    </div>
                    <div class="form-group">
                        <div class="form-group">
                            <label for="type">نوع تخفیف</label>
                            <select class="form-select" name="type" id="type" disabled>
                                <option {{ $coupon->type == 'amount' ? 'selected' : '' }} value="amount">مبلغی</option>
                                <option {{ $coupon->type == 'percentage' ? 'selected' : '' }} value="percentage">درصدی</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group amt">
                        <label for="amount">مبلغ</label>
                        <input type="text" class="form-control" id="amount" value="{{ $coupon->amount }}" readonly>
                    </div>
                    <div class="form-group prt">
                        <label for="percentage">درصد</label>
                        <input type="text" class="form-control" id="percentage" value="{{ $coupon->percentage }}" readonly>
                    </div>
                    <div class="form-group mx-amt">
                        <label for="max_amount">سقف مبلغ درصدی</label>
                        <input type="text" class="form-control" id="max_amount" value="{{ $coupon->max_amount }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="expired_at">تاریخ انقضاء</label>
                        <input type="text" class="form-control text-right" id="expired_at" value="{{ verta($coupon->expired_at) }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea class="form-control" id="body" rows="5" readonly>{{ $coupon->body }}</textarea>
                    </div>
                </div>
            </form>
        </div>
        {{-- This works as well --}}
        {{--<a href="{{ route('admin.coupons.index') }}" class="btn btn-primary rounded-pill">بازگشت</a>--}}
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded-pill mt-5">بازگشت</a>
    </div>
@endsection

@section('script')
    <script>
        const sel = $('[name="type"]');

        function selected() {
            if (sel.val() === 'amount')
            {
                $('.amt').css('display', 'block');
                $('.prt').css('display', 'none');
                $('.mx-amt').css('display', 'none');
            }
            else if (sel.val() === 'percentage')
            {
                $('.amt').css('display', 'none');
                $('.prt').css('display', 'block');
                $('.mx-amt').css('display', 'block');
            }
        }

        $(document).ready(function () {
            selected()
        });
    </script>
@endsection
