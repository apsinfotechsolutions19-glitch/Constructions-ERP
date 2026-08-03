<!doctype html>
<html class="no-js" lang="en">

<head>
<meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'APS ERP')</title>
    <meta name="description" content="APS ERP - construction project management, approvals, procurement, warehouse, site progress, and reporting platform">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('landing/assets/img/favicon.png') }}">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/fontello.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/default-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/tg-cursor.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/main.css') }}">
</head>

<body>
    @include('landing.partials.header')

    @yield('content')

    @include('landing.partials.footer')

<!-- JS here -->
    <script src="{{ asset('landing/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/jquery.odometer.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('landing/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/jquery.marquee.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/tg-cursor.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('landing/assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/svg-inject.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/tween-max.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/aos.js') }}"></script>
    <script src="{{ asset('landing/assets/js/main.js') }}"></script>
    <script>
        SVGInject(document.querySelectorAll("img.injectable"));
    </script>
</body>

</html>
