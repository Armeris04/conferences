@extends ('layouts.app')
@section ('title', 'Conference')


@section('content')
    @if (session('status'))
    <div style="background-color:green; color:lime;">{{ session('status') }}</div>
    @endif
    <h1>{{ $conference['title'] }}</h1>
    <p>{{ $conference['date'] }}</p>
    <p>{{ $conference['location'] }}</p>
    <p>{{ $conference['content'] }}</p>

@endsection 
