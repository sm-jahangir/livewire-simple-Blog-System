<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 dark:bg-zinc-800 dark:text-gray-100">
    {{ $slot }}
    @stack('scripts')
</body>
</html>
