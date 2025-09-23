<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('backend.partials.head')
    @stack('css')

    <script src="{{ asset('jquery-3.7.1.min.js') }}"></script>
</head>

<body class="bg-body-bg">

    @include('backend.partials.preloader')

    @include('backend.partials.sidebar')

    <div class="container-fluid">
        <div class="main-content d-flex flex-column">

            @include('backend.partials.header')

            @yield('content')

            <div class="flex-grow-1"></div>

            @include('backend.partials.footer')
        </div>
    </div>

    <x-backend.theme-settings />

    @include('backend.partials.footer-scripts')
    @stack('scripts')
</body>

</html>
