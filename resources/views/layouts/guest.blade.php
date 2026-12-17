<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Fashion Store</title>
    @include('partials.style')
    @stack('head')
</head>
<body class="guest">
    @yield('content')
    @stack('scripts')
</body>
</html>
