@extends ('layouts.app')

@section ('title', 'Home')

@section('content')
    @foreach ($articles as $article )
    <h1>{{ $article['title'] }}</h1>
    <p>{{ $article['content'] }}</p>
    <br>
    
    @endforeach
@endsection