@extends ('layouts.app')

@section ('title', 'Atvaizdavimas')

@section('content')
    <h1>{{ $articles['title'] }}</h1>
    <p>{{ $articles['content'] }}</p>
@endsection