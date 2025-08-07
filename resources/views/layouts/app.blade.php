<!DOCTYPE html>
<html lang="en">
<head>

    <title>@yield('title', 'Laravel App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="">

    @include('layouts.navbar')

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
