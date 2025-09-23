<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-backend.partials.head />
    @stack('css')
</head>

<body class="bg-body-bg">

    @include('components.backend.partials.preloader')

    <x-backend.sidebar />

    <div class="container-fluid">
        <div class="main-content d-flex flex-column">

            <x-backend.header />

            @yield('content')

            <div class="flex-grow-1"></div>


            <x-backend.footer />
        </div>
    </div>

    <x-backend.partials.footer-scripts />
    @stack('scripts')
</body>

</html>
