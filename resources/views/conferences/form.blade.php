@extends('layouts.app')

@section('title', 'Forms')

@section('content')
    <div class="container py-4">
        <form method="post" action="">
            <div class="mb-3">
                <label class="form-label" for="fName">@yield('name')</label>
                <input class="form-control" id="fName" name="fName">
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email">
            </div>
        </form>
        <a href="home?">Continue as guest</a>
    </div>
@endsection