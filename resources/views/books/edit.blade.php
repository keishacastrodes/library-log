@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <section class="panel form-panel">
        <h1 class="mb-3">Edit Book</h1>

        <form action="{{ route('books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')
            @include('books._form')

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </section>
@endsection