<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="m-10 d-flex justify-content-between align-items-center">
        <div>
            @yield('header-actions')
        </div>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('locale.update') }}" method="POST" class="mb-0">
                @csrf
                <input type="hidden" name="locale" value="en">
                <button type="submit" class="btn btn-sm {{ app()->isLocale('en') ? 'btn-primary' : 'btn-outline-primary' }}">
                    English
                </button>
            </form>
            <form action="{{ route('locale.update') }}" method="POST" class="mb-0">
                @csrf
                <input type="hidden" name="locale" value="lt">
                <button type="submit" class="btn btn-sm {{ app()->isLocale('lt') ? 'btn-primary' : 'btn-outline-primary' }}">
                    Lietuvių
                </button>
            </form>
        @guest
            <a href="{{ route('login.form') }}" class="btn btn-primary">{{ __(app()->getLocale() . '.login') }}</a>
        @else
            <form action="{{ route('logout') }}" method="POST" id="logout-form" class="mb-0">
                @csrf
                <button type="submit" id="logout-btn" class="btn btn-primary">{{ __(app()->getLocale() . '.logout') }} ({{ auth()->user()->name }})</button>
            </form>
        @endguest
        </div>
    </header>
    @yield('content')
    <!-- <script src="{{ mix('js/app.js') }}"></script> -->
</body>
</html>
