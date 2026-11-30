@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <hgroup>
            <h1 class="mb-1">Books</h1>
            <p class="text-secondary mb-0">{{ $books->count() }} titles in the library</p>
        </hgroup>
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add Book</a>
    </header>

    <section class="panel table-responsive" aria-label="Book list">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Category</th>
                    <th scope="col">Copies Available</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="fw-semibold">{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td><span class="badge text-bg-light border">{{ $book->category }}</span></td>
                        <td>
                            <span @class([
                                'badge',
                                'text-bg-success' => $book->copies_available > 0,
                                'text-bg-danger' => $book->copies_available === 0,
                            ])>{{ $book->copies_available }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No books yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection