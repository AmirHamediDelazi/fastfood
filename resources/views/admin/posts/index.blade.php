@extends('admin.master')

@section('title','لیست پست ها')
@section('main-content')
    <div class="col-10 col-md-11 col-xl-auto margin-top-bottom">
        <div class="jumbotron jum-table">
            <table class="table table-responsive table-primary table-striped table-bordered">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>عنوان</th>
                    <th>نویسنده</th>
                    <th>تصویر</th>
                    <th>نمایش</th>
                    <th>حذف</th>
                    <th>ویرایش</th>
                </tr>
                </thead>
                <tbody>
                @php($row = 1)
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->writer }}</td>
                        <td><img class="product" src="{{ asset(env('UPLOAD_IMAGE_PATH') . $post->image) }}" alt="عکس محصول"></td>
                        <td>
                            <a href="{{ route('admin.posts.show', ['post' => $post->id]) }}"
                               class="btn btn-primary rounded-pill">نمایش</a>
                        </td>
                        <td>
                            {{-- This works too --}}
                            {{--<form role="form" method="post" action="{{ route('admin.posts.destroy', ['post' => $post->id]) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-transparent border-transparent" data-confirm-delete="true">
                                    <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>--}}

                            {{-- This works with delete confirmation alert by real rashid sweet alert --}}
                            <a href="{{ route('admin.posts.destroy', ['post' => $post->id]) }}"
                               data-confirm-delete="true">
                                <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.posts.edit', ['post' => $post->id]) }}">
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
