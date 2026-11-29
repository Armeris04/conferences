@extends ('layouts.app')
@section ('title', 'Conference')


@section('content')
    @if (session('status'))
    <div style="background-color:green; color:lime;">{{ session('status') }}</div>
    @endif
    <div class="show-card">
        <div class="h1 pb-2 mb-4 border-bottom border-2">
           {{ $conference['title'] }}
        </div>
    <p>{{ $conference['date'] }}</p>
    <p>{{ $conference['location'] }}</p>
    <p>{{ $conference['content'] }}</p>
    </div>
    <a href="{{ route('conferences.index') }}" class="btn btn-primary">{{ __(app()->getLocale() . '.back') }}</a>

@endsection 
