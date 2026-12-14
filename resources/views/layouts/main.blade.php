<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventHub - School Event Registration')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @include('partials.flash-messages')
        @yield('content')
    </main>

    <footer class="bg-white border-t py-4 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} EventHub — WEBDEV3 Final Project
    </footer>

</body>
</html>