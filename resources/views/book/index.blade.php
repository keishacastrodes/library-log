@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <h1>Books</h1>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a>
    </header>

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">Category</th>
                <th scope="col">Copies Available</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->copies_available }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No books yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection