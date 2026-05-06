<!DOCTYPE html>
<html lang="en">
<head>

    <meta name="description" content="Fafo">
    <meta name="keywords" content="HTML,CSS,JavaScript">
    <meta name="author" content="HiBootstrap">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <title>Fafo - قالب رستوران و فست فود</title>
    <link rel="icon" href="{{ asset('site/images/logo-black.png') }}" type="image/png" sizes="16x16">

    <link rel="stylesheet" href="{{ asset('site/css/bootstrap-reboot.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('site/css/bootstrap.rtl.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/animate.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/owl.carousel.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('site/css/owl.theme.default.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/slick.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('site/css/slick-theme.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/jquery-ui.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/jquery.timepicker.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/meanmenu.min.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/magnific-popup.min.css') }}" type="text/css" media="all" />

    <link rel='stylesheet' href="{{ asset('site/css/icofont.min.css') }}" type="text/css" media="all" />

    <link rel='stylesheet' href="{{ asset('site/css/flaticon.css') }}" type="text/css" media="all" />

    <link rel='stylesheet' href="{{ asset('site/css/settings.css') }}" type="text/css" media="all" />
    <link rel='stylesheet' href="{{ asset('site/css/layers.css') }}" type="text/css" media="all" />
    <link rel='stylesheet' href="{{ asset('site/css/navigation.css') }}" type="text/css" media="all" />

    <link rel='stylesheet' href="{{ asset('site/css/jquery-jvectormap-2.0.5.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/style.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/responsive.css') }}" type="text/css" media="all" />

    <link rel="stylesheet" href="{{ asset('site/css/rtl.css') }}" type="text/css" media="all" />

    <link href="{{ asset('site/fonts.css@ver=5.6.2.css') }}" rel="stylesheet" />
</head>
<body>

@include('site.partials.header')


@yield('main-content')


@include('site.partials.footer')


<script src="{{ asset('site/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('site/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('site/js/jquery-ui.js') }}"></script>

<script src="{{ asset('site/js/jquery.timepicker.min.js') }}"></script>

<script src="{{ asset('site/js/jquery.magnific-popup.min.js') }}"></script>

<script src="{{ asset('site/js/owl.carousel.min.js') }}"></script>

<script src="{{ asset('site/js/slick.min.js') }}"></script>

<script src="{{ asset('site/js/jquery.themepunch.revolution.min.js') }}"></script>
<script src="{{ asset('site/js/jquery.themepunch.tools.min.js') }}"></script>

<script src="{{ asset('site/js/extensions/revolution.extension.actions.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.carousel.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.migration.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.parallax.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ asset('site/js/extensions/revolution.extension.video.min.js') }}"></script>

<script src="{{ asset('site/js/jquery-jvectormap-2.0.5.min.js') }}"></script>
<script src="{{ asset('site/js/jquery-jvectormap-world-mill.js') }}"></script>

<script src="{{ asset('site/js/wow.min.js') }}"></script>

<script src="{{ asset('site/js/jquery.ajaxchimp.min.js') }}"></script>

<script src="{{ asset('site/js/form-validator.min.js') }}"></script>

<script src="{{ asset('site/js/contact-form-script.js') }}"></script>

<script src="{{ asset('site/js/jquery.meanmenu.min.js') }}"></script>

<script src="{{ asset('site/js/script.js') }}"></script>

<script src="/dist/mds.bs.datetimepicker.js"></script>

@include('sweetalert::alert')

</body>
</html>
