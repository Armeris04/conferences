<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @yield('content')
    <header class="m-10 d-flex justify-content-between align-items-center">
        <div>
            @yield('header-actions')
        </div>
        @guest
            <a href="{{ route('login.form') }}">Login</a>
        @else
            <form action="{{ route('logout') }}" method="POST" id="logout-form" class="mb-0">
                @csrf
                <button type="submit" id="logout-btn" class="btn btn-primary">Logout ({{ auth()->user()->name }})</button>
            </form>
        @endguest
    </header>
    <!-- <script src="{{ mix('js/app.js') }}"></script> -->
</body>
</html>
