<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/assets/scss/app.scss', 'resources/assets/js/app.js'])
    <title>@yield('page-title', 'Dishcovery')</title>
</head>
<body class="{{isset($backgroundColor) ? $backgroundColor : ''}}" data-page= @yield('page')>
    @include('partials.header')
    <h1 class="visually-hidden">{{$pageHeadingName}}</h1>
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
