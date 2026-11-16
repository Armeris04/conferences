@extends('layouts.app')

@section('title', 'Conferences')

@section('content')
    <div class="py-4">
        @foreach ($conferences as $conference)
        <div class="conference-card border border-2 border-dark p-3">
        <p>{{ $conference['title'] }}</p>
        <p>{{ $conference['content'] }}</p>
        </div>
        @endforeach
    </div>
    <a href="{{ route('conferences.create') }}" class="btn btn-primary">Create new conference</a>
@endsection