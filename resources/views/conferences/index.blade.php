@extends('layouts.app')

@section('title', 'Conferences')

@section('header-actions')
    @auth
        <a href="{{ route('conferences.create') }}" class="btn btn-primary">Create new reference +</a>
    @endauth
@endsection

@section('content')
    <div class="py-4">
        @foreach ($conferences as $conference)
        <div class="conference-card border border-2 border-dark p-3 d-flex flex-column mb-3">
        <p>{{ $conference['title'] }}</p>
        <p>{{ $conference['date'] }}</p>
        <p>{{ $conference['location'] }}</p>
        <a class="btn btn-primary mb-3" href="{{ route("conferences.show", $conference) }}">More</a>
        @auth
            <a class="btn btn-primary mb-3" href="{{ route('conferences.edit', $conference) }}">Edit conference</a>
            <form action="{{ route('conferences.destroy', $conference) }}", method="POST">
                @csrf
                @method ('DELETE')
                <button class="btn btn-danger mb-3" name="delete" type="submit">Delete conference</button>
            </form>
            @endauth
        </div>
        @endforeach
    </div>
@endsection