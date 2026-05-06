@extends('admin.master')

@section('title','نمایش')
@section('main-content')
    <div class="col-md-6 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form>
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">عنوان</label>
                        <input type="text" id="title" class="form-control" value="{{ $post->title }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="writer">نویسنده</label>
                        <input type="text" class="form-control" id="writer" value="{{ $post->writer }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="body">توضیحات</label>
                        <textarea class="form-control" id="body" rows="5" readonly>{{ $post->body }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">تصویر</label>
                        <div class="frameTransparent my-3">
                            <img src="{{ asset(env('UPLOAD_IMAGE_PATH') . $post->image) }}" alt="" class="frameMat">
                        </div>
                    </div>
                </div>
            </form>
        </div>
        {{-- This works as well --}}
        {{--<a href="{{ route('admin.categories.index') }}" class="btn btn-primary rounded-pill">بازگشت</a>--}}
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded-pill mt-5">بازگشت</a>
    </div>
@endsection
