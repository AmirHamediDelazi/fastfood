@extends('admin.master')

@section('title','لیست محصولات')
@section('main-content')
    <div class="col-10 col-md-11 col-xl-11 margin-top-bottom">
        <div class="jumbotron jum-table">
            <table class="table table-responsive table-primary table-striped table-bordered">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام</th>
                    <th>دسته</th>
                    <th>قیمت اصلی</th>
                    <th>قیمت ویژه</th>
                    <th>تصویر</th>
                    <th>وضععیت</th>
                    <th>نمایش</th>
                    <th>حذف</th>
                    <th>ویرایش</th>
                </tr>
                </thead>
                <tbody>
                @php($row = 1)
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->sale_price }}</td>
                        <td><img class="product" src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}" alt="عکس محصول"></td>
                        <td>{{ $product->is_active == 1 ? 'فعال' : 'غیر فعال' }}</td>
                        <td>
                            <a href="{{ route('admin.products.show', ['product' => $product->id]) }}"
                               class="btn btn-primary rounded-pill">نمایش</a>
                        </td>
                        <td>
                            {{-- This works too --}}
                            {{--<form role="form" method="post" action="{{ route('admin.products.destroy', ['product' => $product->id]) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-transparent border-transparent" data-confirm-delete="true">
                                    <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>--}}

                            {{-- This works with delete confirmation alert by real rashid sweet alert --}}
                            <a href="{{ route('admin.products.destroy', ['product' => $product->id]) }}"
                               data-confirm-delete="true">
                                <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', ['product' => $product->id]) }}">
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
