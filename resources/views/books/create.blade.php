@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h1>Add Book</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        @include('books._form')

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection