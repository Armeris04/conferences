@extends ('layouts.app')

@section ('title', 'Conference Creation Form')

@section ('content')
<h4>Conference creation form</h4>
<form action="{{ route('conferences.store') }}" method="POST">
    @csrf
    <div>
        <label for="title-input">Title</label>
        <input id="title-input" type="text" name="title">
    </div>
    <div>
        <label for="date-input">Date</label>
        <input id="date-input" type="date" name="date">
    </div>
    <div>
        <label for="location-input">Location</label>
        <input id="location-input" type="text" name="location">
    </div>
    <div>
        <label for="content-input">Content</label>
        <textarea id="content-input" type="text" name="content"></textarea> 
    </div>
    <br>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div>
        <input type="submit" value="Create">
    </div>
</form>

@endsection