@extends('admin.master')
@section('title','نمایش نظر')
@section('main-content')
    <div class="col-md-6 margin-top-bottom">
        <div class="jumbotron jum-table">
            <form>
                <div class="card-body">
                    {{ $comment->body }}
                </div>
            </form>
        </div>
        {{-- This works as well --}}
        {{--<a href="{{ route('admin.comments.index') }}" class="btn btn-primary rounded-pill">بازگشت</a>--}}
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded-pill mt-5">بازگشت</a>
    </div>
@endsection
