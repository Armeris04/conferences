@extends('layouts.app')

@section('title', 'Conferences')

@section('header-actions')
    @auth
        <a href="{{ route('conferences.create') }}" class="btn btn-primary">{{ __(app()->getLocale() . '.to_create') }} +</a>
    @endauth
@endsection

@section('content')
    <div class="py-4">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @foreach ($conferences as $conference)
        <div class="conference-card border border-2 border-dark p-3 d-flex flex-column mb-3">
        <p>{{ $conference['title'] }}</p>
        <p>{{ $conference['date'] }}</p>
        <p>{{ $conference['location'] }}</p>
        <a class="btn btn-primary mb-3" href="{{ route("conferences.show", $conference) }}">{{ __(app()->getLocale() . '.more' )}}</a>
        @auth
            <a class="btn btn-primary mb-3" href="{{ route('conferences.edit', $conference) }}">{{ __(app()->getLocale() . '.edit_conference') }}</a>
            <form action="{{ route('conferences.destroy', $conference) }}", method="POST">
                @csrf
                @method ('DELETE')
                <button class="btn btn-danger mb-3" name="delete" type="submit">{{ __(app()->getLocale() . '.delete_conference') }}</button>
            </form>
            @endauth
        </div>
        @endforeach
    </div>
@endsection