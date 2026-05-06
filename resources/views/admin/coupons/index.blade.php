@extends('admin.master')

@section('title','لیست کوپن ها')
@section('main-content')
    <div class="col-10 col-md-11 col-xl-11 margin-top-bottom">
        <div class="jumbotron jum-table">
            <table class="table table-responsive-sm table-primary table-striped table-bordered">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام</th>
                    <th>کد</th>
                    <th>نوع</th>
                    <th>تاریخ انقضاء</th>
                    <th>نمایش</th>
                    <th>حذف</th>
                    <th>ویرایش</th>
                </tr>
                </thead>
                <tbody>
                @php($row = 1)
                @foreach ($coupons as $coupon)
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $coupon->name }}</td>
                        <td>{{ $coupon->code }}</td>
                        <td>{{ $coupon->type == 'amount' ? 'مبلغی' : 'درصدی' }}</td>
                        <td>{{ verta($coupon->expired_at) }}</td>
                        <td>
                            <a href="{{ route('admin.coupons.show', ['coupon' => $coupon->id]) }}"
                               class="btn btn-primary rounded-pill">نمایش</a>
                        </td>
                        <td>
                            {{-- This works too --}}
                            {{--<form role="form" method="post" action="{{ route('admin.coupons.destroy', ['coupon' => $coupon->id]) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-transparent border-transparent" data-confirm-delete="true">
                                    <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>--}}

                            {{-- This works with delete confirmation alert by real rashid sweet alert --}}
                            <a href="{{ route('admin.coupons.destroy', ['coupon' => $coupon->id]) }}"
                               data-confirm-delete="true">
                                <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.coupons.edit', ['coupon' => $coupon->id]) }}">
                                <i style="font-size: 30px;" class="fa-solid fa-pen-nib"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('admin/js/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.table').DataTable({
                "language": {
                    "url": "{{ asset('admin/js/language.json') }}"
                }
            })
        })
    </script>
@endsection
