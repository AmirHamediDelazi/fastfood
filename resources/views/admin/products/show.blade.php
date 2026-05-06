@extends('admin.master')

@section('title','نمایش کوپن')
@section('main-content')
    <div class="col-md-6 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form>
                <div class="card-body">
                    <div class="form-group">
                        <label for="category_id">دسته</label>
                        <input type="text" id="category_id" class="form-control" value="{{ $product->category->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="name">نام</label>
                        <input type="text" class="form-control" id="name" value="{{ $product->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea class="form-control" id="body" rows="5" readonly>{{ $product->body }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">قیمت اصلی</label>
                        <input type="text" class="form-control" id="price" value="{{ $product->price }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="sale_price">قیمت ویژه</label>
                        <input type="text" class="form-control" id="sale_price" value="{{ $product->sale_price }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="image">تصویر محصول</label>
                        <div class="frameTransparent my-3">
                            <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}" alt="" class="frameMat">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="is_active">وضعیت</label>
                        <input type="text" class="form-control" value="{{ $product->is_active ? 'فعال' : 'غیر فعال' }}"
                               id="is_active" readonly>
                    </div>
                </div>
            </form>
        </div>
        {{-- This works as well --}}
        {{--<a href="{{ route('admin.categories.index') }}" class="btn btn-primary rounded-pill">بازگشت</a>--}}
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded-pill mt-5">بازگشت</a>
    </div>
@endsection
