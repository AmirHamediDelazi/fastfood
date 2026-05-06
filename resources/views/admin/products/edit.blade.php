@extends('admin.master')

@section('title','ویرایش محصول')
@section('main-content')
    <div class="col-md-8 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form role="form" method="post" action="{{ route('admin.products.update', ['product' => $product->id]) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="card-body">
                    <div class="form-group">
                        <label for="category_id">دسته بندی</label>
                        <select class="form-select" name="category_id" id="">
                            <option value="">انتخاب کنید</option>
                            @foreach($categories as $category)
                                <option value="{{  $category->id  }}"
                                    {{  $product->category_id == $category->id ? 'selected' : ''  }}>
                                    {{  $category->name  }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">نام محصول</label>
                        <input type="text" name="name" class="form-control" id="name"
                                value="{{ $product->name }}">
                        @error('name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea name="body" class="form-control" id="body" rows="5">{{ $product->body }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">قیمت اصلی</label>
                        <input type="text" name="price" class="form-control" id="price"
                                value="{{ $product->price }}">
                        @error('price')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="sale_price">قیمت ویژه</label>
                        <input type="text" name="sale_price" class="form-control" id="sale_price"
                                value="{{ $product->sale_price }}">
                        @error('sale_price')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">تصویر محصول</label>
                        <input type="file" class="form-control" name="image" id="image">
                        <div class="frameTransparent my-3">
                            <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $product->image) }}" alt="" class="frameMat">
                        </div>
                        @error('image')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="is_active">وضعیت</label>
                        <select class="form-select" name="is_active" id="is_active">
                            <option value="">انتخاب کنید</option>
                            <option value="1" {{ $product->is_active ? 'selected' : '' }}>
                                فعال
                            </option>
                            <option value="0" {{ $product->is_active ? '' : 'selected' }}>
                                غیر
                                فعال
                            </option>
                        </select>
                        @error('is_active')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">ویرایش محصول</button>
                </div>
            </form>
        </div>
    </div>
@endsection
