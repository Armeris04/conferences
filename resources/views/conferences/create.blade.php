@extends ('layouts.app')

@section ('title', __(app()->getLocale() . '.form_title'))

@section ('content')
@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<h4>{{ __(app()->getLocale() . '.form_title') }}</h4>
<form action="{{ route('conferences.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="title-input">{{ __(app()->getLocale() . '.title') }}</label>
        <input class="form-control" id="title-input" type="text" name="title">
    </div>
    <div class="mb-3">
        <label class="form-label" for="date-input">{{ __(app()->getLocale() . '.date') }}</label>
        <input class="form-control @error('date') is-invalid @enderror" id="date-input" type="date" name="date">
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="location-input">{{ __(app()->getLocale() . '.location') }}</label>
        <input class="form-control" id="location-input" type="text" name="location">
    </div>
    <div class="mb-3">
        <label class="form-label" for="content-input">{{ __(app()->getLocale() . '.content') }}</label>
        <textarea class="form-control" id="content-input" name="content"></textarea>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">{{ __(app()->getLocale() . '.create') }}</button>
    </div>
</form>

@endsection