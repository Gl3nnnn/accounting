<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div id="wrapper">
        <div id="container">
            <div id="header">
                <div id="header-content">
                    <img src="{{ asset('images/logo.png') }}" id="header_logo" alt="Logo">
                    @include('partials.menu')
                </div>
            </div>

            <div id="main-column">
                <div id="main-content">
                    @yield('content')
                </div>
            </div>

            @include('partials.footer')
        </div>
    </div>
</body>
</html>

