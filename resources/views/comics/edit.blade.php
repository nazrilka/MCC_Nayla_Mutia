@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/edit.css') }}">

<div class="form-wrapper">

    <h2>Edit Comic</h2>

    <form method="POST" action="/comics/{{ $comic->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ $comic->title }}" required>
        </div>

        <div class="form-group">
            <label>Author</label>
            <input type="text" name="author" value="{{ $comic->author }}">
        </div>

        <div class="form-group">
            <label>Change Poster</label>
            <input type="file" name="poster">
        </div>

        <div class="form-submit">
            <button type="submit">Update Comic</button>
        </div>

    </form>

</div>

@endsection
