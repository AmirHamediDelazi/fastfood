@extends('admin.master')

@section('title','ثبت پست')
@section('main-content')
    <div class="col-md-8 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form role="form" method="post" action="{{  route('admin.posts.store')  }}" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">عنوان</label>
                        <input type="text" name="title" class="form-control" id="title"
                               placeholder="عنوان را وارد کنید" value="{{ old('title') }}">
                        @error('title')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="writer">نویسنده</label>
                        <input type="text" name="writer" class="form-control" id="writer"
                               placeholder="نام نویسنده را وارد کنید" value="{{ old('writer') }}">
                        @error('writer')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea name="body" class="form-control" id="body" rows="5">{{ old('body') }}</textarea>
                        @error('body')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">تصویر</label>
                        <input type="file" class="form-control" name="image" id="image">
                        @error('image')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">ثبت پست</button>
                </div>
            </form>
        </div>
    </div>
@endsection
