@extends('admin.master')
@section('title','لیست نظرات')
@section('main-content')
    <div class="col-md-8 col-10 margin-top-bottom">
        <div class="jumbotron jum-table">
            <table class="table table-primary table-striped table-bordered table-responsive-sm">
                <thead>
                <tr>
                    <th style="width: 10px">ردیف</th>
                    <th>نام نظر دهنده</th>
                    <th>نام محصول</th>
                    <th>وضعیت</th>
                    <th>نمایش</th>
                    <th>حذف</th>
                </tr>
                </thead>
                <tbody>
                @php( $row = 1 )
                @foreach ( $comments as $comment )
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $comment->user->name }}</td>
                        <td>{{ $comment->product->name }}</td>
                        <td>
                            <a class="btn text-white {{ $comment->is_active ? 'btn-success' : 'btn-danger' }}"
                                href="{{ route('admin.comments.state', ['comment' => $comment->id]) }}">
                                {{ $comment->is_active ? 'فعال' : 'غیر فعال' }}
                            </a>
                        </td>
                        <td><a href="{{ route('admin.comments.show', ['comment' => $comment->id]) }}" class="btn btn-primary">نمایش</a></td>
                        <td>
                            {{-- This works too --}}
                            {{--<form role="form" method="post"
                                  action="{{ route('admin.comments.destroy', ['comment' => $comment->id]) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-transparent border-0">
                                    <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>--}}
                            <a href="{{ route('admin.comments.destroy', ['comment' => $comment->id]) }}"
                               data-confirm-delete="true">
                                <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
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
    <script>
        $(document).ready(function () {
            $('.table').DataTable({
                "language": {
                    "url": "{{asset('admin/js/language.json')}}"
                }
            })
        })
    </script>
@endsection
