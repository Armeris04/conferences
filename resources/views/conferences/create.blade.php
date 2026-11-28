@extends ('layouts.app')

@section ('title', 'Conference Creation Form')

@section ('content')
<h4>Conference creation form</h4>
<form action="{{ route('conferences.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="title-input">Title</label>
        <input class="form-control" id="title-input" type="text" name="title">
    </div>
    <div class="mb-3">
        <label class="form-label" for="date-input">Date</label>
        <input class="form-control @error('date') is-invalid @enderror" id="date-input" type="date" name="date">
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="location-input">Location</label>
        <input class="form-control" id="location-input" type="text" name="location">
    </div>
    <div class="mb-3">
        <label class="form-label" for="content-input">Content</label>
        <textarea class="form-control" id="content-input" name="content"></textarea>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Create</button>
    </div>
</form>

@endsection