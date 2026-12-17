
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/daisyui-5.css') }}">

    <script src="{{ asset('assets/js/tailwindcss-4.js') }}"></script>

    <title>@yield('title', 'LMS Dashboard')</title>
</head>

<body class="bg-base-200 font-sans text-base-content antialiased">


    @include('components.sidebar')

    @yield('content')

    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
