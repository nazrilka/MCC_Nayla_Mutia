@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<div class="page-header">
    <h2>{{ ucfirst($status) }}</h2>

    <a href="/comics/create?status={{ $status }}" class="add-btn">
        + Add Comics
    </a>
</div>

<div class="comics-grid">

@forelse ($comics as $comic)

    <div class="comic-card">

        @if ($comic->poster)
            <img src="{{ asset('storage/' . $comic->poster) }}" alt="poster">
        @endif

        <h3 class="comic-title">{{ $comic->title }}</h3>

        @if ($comic->author)
            <p class="comic-author">{{ $comic->author }}</p>
        @endif

        <div class="card-actions">
            <a href="/comics/{{ $comic->id }}/edit">Edit</a>

            <form method="POST" action="/comics/{{ $comic->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </div>

        @if ($status === 'ongoing')
            <form method="POST" action="/comics/{{ $comic->id }}/chapter">
            Ch:
                @csrf
                @method('PATCH')
                <input type="number"
                       name="current_chapter"
                       value="{{ $comic->current_chapter ?? 0 }}"
                       min="0"
                       class="chapter-input"
                       style="width:60px;">
            </form>

            <form method="POST" action="/comics/{{ $comic->id }}/finished">
                @csrf
                @method('PATCH')
                <button class="small-btn success">Mark as Finished</button>
            </form>
        @endif

        @if ($status === 'wishlist')
            <form method="POST" action="/comics/{{ $comic->id }}/ongoing">
                @csrf
                @method('PATCH')
                <button class="small-btn primary">Mark as Ongoing</button>
            </form>
        @endif

    </div>

@empty
    <p>No comics yet.</p>
@endforelse

</div>

<script>
document.querySelectorAll('.chapter-input').forEach(input => {
    input.addEventListener('change', function () {
        this.closest('form').submit();
    });
});
</script>

@endsection
