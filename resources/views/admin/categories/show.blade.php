@extends('admin.master')

@section('title','نمایش')
@section('main-content')
    <div class="col-md-6">
        <div class="jumbotron jum-table">
            <form>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">نام دسته</label>
                        <input type="text" class="form-control" id="name" value="{{ $category->name }}" readonly>
                    </div>
                </div>
            </form>

        </div>
        {{-- This works as well --}}
        {{--<a href="{{ route('admin.categories.index') }}" class="btn btn-primary rounded-pill">بازگشت</a>--}}
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded-pill mt-5">بازگشت</a>
    </div>
@endsection
