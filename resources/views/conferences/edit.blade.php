@extends('layouts.app')


@section('content')
<div class="login-form-sizing">
    <form action="{{ route('conferences.update', $conference) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="title-input">{{  __(app()->getLocale() . '.title')}}</label>
            <input class="form-control" id="title-input" type="text" name="title" value="{{ old('title', $conference->title) }}">
        </div>
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <div class="mb-3">
            <label class="form-label" for="date-input">{{  __(app()->getLocale() . '.date')}}</label>
            <input class="form-control @error('date') is-invalid @enderror" id="date-input" type="date" name="date" value="{{ old('date', $conference->date) }}">
            @error('date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label" for="location-input">{{  __(app()->getLocale() . '.location')}}</label>
            <input class="form-control" id="location-input" type="text" name="location" value="{{ old('location', $conference->location) }}">
        </div>
        @error('location')
            <p>{{ $message }}</p>
        @enderror

        <div class="mb-3">
            <label class="form-label" for="content-input">Con{{  __(app()->getLocale() . '.content')}}ent</label>
            <textarea class="form-control" id="content-input" name="content">{{ old('content', $conference->content) }}</textarea>
        </div>
        @error('content')
            <p>{{ $message }}</p>
        @enderror

        <button class="btn btn-primary" type="submit">{{  __(app()->getLocale() . '.update')}}</button>
    </form>
</div>

@endsection
