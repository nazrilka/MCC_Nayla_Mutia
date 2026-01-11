@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/edit.css') }}">

<div class="form-wrapper">

    <h2>Add Comic</h2>

    <form method="POST" action="/comics" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="status" value="{{ $status }}">

        <div class="form-group">
            <label>Poster</label>
            <input type="file" name="poster">
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Author</label>
            <input type="text" name="author">
        </div>

        <div class="form-submit">
            <button type="submit">Save Comic</button>
        </div>

    </form>

</div>

@endsection
