@extends('admin.master')

@section('title','ویرایش دیته بندی')
@section('main-content')
    <div class="col-md-8">
        <div class="jumbotron jum-table">
            <form role="form" method="post" action="{{ route('admin.categories.update', ['category' => $category->id]) }}">
                @csrf
                @method('PATCH')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">نام دسته</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name"
                               placeholder="نام دسته را وارد کنید" value="{{ $category->name }}">
                    </div>
                    @if($errors->has('name'))
                        <div class="form-group">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li class="text-danger small">{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">ویرایش دسته</button>
                </div>
            </form>
        </div>
    </div>
@endsection
