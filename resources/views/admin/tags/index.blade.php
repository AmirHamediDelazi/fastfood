@extends('admin.master')

@section('title','لیست تگ ها')
@section('main-content')
    <div class="col-md-6 col-10 margin-top-bottom">
        <div class="jumbotron jum-table">
            <table class="table table-primary table-striped table-bordered table-responsive-sm">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام</th>
                    <th>نمایش</th>
                    <th>حذف</th>
                    <th>ویرایش</th>
                </tr>
                </thead>
                <tbody>
                @php
                    $row = 1;
                @endphp
                @foreach ($tags as $tag)
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $tag->name }}</td>
                        <td>
                            <a href="{{ route('admin.tags.show', ['tag' => $tag->id]) }}"
                               class="btn btn-primary rounded-pill">نمایش</a>
                        </td>
                        <td>
                            {{-- This works too --}}
                            {{--<form role="form" method="post" action="{{ route('admin.tags.destroy', ['tag' => $tag->id]) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-transparent border-transparent" data-confirm-delete="true">
                                    <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>--}}

                            {{-- This works with delete confirmation alert by real rashid sweet alert --}}
                            <a href="{{ route('admin.tags.destroy', ['tag' => $tag->id]) }}"
                               data-confirm-delete="true">
                                <i style="font-size: 30px; color: #007bff;" class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.tags.edit', ['tag' => $tag->id]) }}">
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
