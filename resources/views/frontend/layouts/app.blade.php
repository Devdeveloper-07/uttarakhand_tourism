<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Uttarakhand Travels — calm, curated hotels and holiday packages across the Himalayas.">
    <meta name="theme-color" content="#173a30">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo/logo333.png') }}">

    <title>@yield('title', 'Uttarakhand Travels')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/main.css') }}?v={{ filemtime(public_path('frontend/css/main.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/details.css') }}?v={{ filemtime(public_path('frontend/css/details.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/home-hero.css') }}?v={{ filemtime(public_path('frontend/css/home-hero.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/premium-ui.css') }}?v={{ filemtime(public_path('frontend/css/premium-ui.css')) }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/premium-sober.css') }}?v={{ filemtime(public_path('frontend/css/premium-sober.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/tour-design-v2.css') }}?v={{ filemtime(public_path('frontend/css/tour-design-v2.css')) }}">
</head>

<body class="frontend-site @yield('body_class')">

    @include('frontend.partials.header')

    <main>

        @yield('content')

    </main>

    @include('frontend.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('frontend/js/script.js') }}?v={{ filemtime(public_path('frontend/js/script.js')) }}"></script>

    @stack('scripts')

</body>

</html>
