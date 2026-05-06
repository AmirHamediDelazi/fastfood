<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>پنل مدیریت | @section('title') پیشخوان @show</title>
    {{-- Tell the browser to be responsive to screen width --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ Vite::asset('resources/images/burger-transparent.png') }}">
    @vite(['resources/css/admin.css','resources/js/admin.js'])
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    {{-- navbar --}}
    @include('admin.partials.header')
    {{-- end navbar --}}

    {{-- Main Sidebar Container --}}
    @include('admin.partials.sidebar')

    {{-- Content Wrapper. Contains page content --}}
    <div class="content-wrapper">
        <div class="container-fluid cont-height">
            <div class="row justify-content-center align-items-center cont-height">
                <div class="cater3-movingBG"></div>
                @yield('main-content')
            </div>
        </div>
    </div>
    {{-- /.content-wrapper --}}

    {{-- footer --}}
    @include('admin.partials.footer')
    {{-- end footer --}}

    {{-- Control Sidebar --}}
    <aside class="control-sidebar control-sidebar-dark">
        {{-- Control sidebar content goes here --}}
    </aside>
    {{-- /.control-sidebar --}}
</div>
{{-- ./wrapper --}}

{{-- Jquery --}}
<script src="{{ asset('admin/js/jquery-3.6.1.min.js') }}"></script>
{{-- Bootstrap --}}
<script src="{{ asset('admin/js/bootstrap.bundle.min.js') }}"></script>
{{-- Adminlte --}}
<script src="{{ asset('admin/js/adminlte.min.js') }}"></script>
{{-- Bootstrap Date Time Picker --}}
<script src="{{ asset('admin/js/mds.bs.datetimepicker.js') }}"></script>

@include('sweetalert::alert')

@yield('script')

</body>
</html>
