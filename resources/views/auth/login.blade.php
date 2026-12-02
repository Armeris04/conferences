<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
</head>
<body>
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
        </div>
    <div class="login-form-sizing p-3 mt-3 m-auto w-50">
    <form action="{{ route('login') }}" method="POST">
        @csrf

        
        <div class="mb-3">
        <label class="form-label" for="title-input">{{  __(app()->getLocale() . '.username')}}</label>
        <input class="form-control" type="text" id="title-input" name="username" value="{{ old('username') }}">
        @error('username');
        <p>{{ $message }}</p>
        @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password-input">{{  __(app()->getLocale() . '.password')}}</label>
            <input class="form-control" type="password" id="password-input" name="password" value="{{ old('password') }}">
             @error('password')
        <p>{{ $message }}</p>
        @enderror
        </div>
        
        <div class="mt-2 mb-2">
            <label for="remember-input">{{  __(app()->getLocale() . '.remember')}}</label>
            <input type="checkbox" id="remember-input" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
        </div>


        <div class="d-flex justify-content-between">
            <div><input class="btn btn-primary" type="submit" value="{{  __(app()->getLocale() . '.login')}}"></div>
           <div class="mt-2"><a href="{{ route('conferences.index') }}">{{  __(app()->getLocale() . '.continue_guest')}}</a></div>
        </div>
 
    </form>
    
    
    </div>
</body>
</html>