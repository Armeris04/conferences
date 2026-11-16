@extends ('layouts.app');
@section ('title', 'Articles');


@section('content')
    <h1>{{ $conference['title'] }}</h1>
    <p>{{ $conference['content'] }}</p>

@endsection 
