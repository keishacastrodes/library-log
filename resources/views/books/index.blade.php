
@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <section>
            <p class="page-eyebrow">LIBRARY COLLECTION</p>
            <h1>Books</h1>
            <p class="page-description">
                Browse and manage the books in your library.
                <span>{{ $books->count() }} titles available in the collection.</span>
            </p>
        </section>

        <a href="{{ route('books.create') }}" class="btn btn-primary add-book-btn">
            <i class="bi bi-plus-lg"></i>
            Add Book
        </a>
    </header>

    <section class="panel books-table-panel" aria-label="Book list">

        <header class="table-heading">
            <section>
                <h2>Book Collection</h2>
                <p>Manage your library inventory and book information.</p>
            </section>
            <i class="bi bi-book-half table-heading-icon"></i>
        </header>

        <section class="table-responsive">
            <table class="table table-hover books-table">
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
                            <td class="book-title">{{ $book->title }}</td>

                            <td>{{ $book->author }}</td>

                            <td>
                                <span class="category-badge">
                                    {{ $book->category }}
                                </span>
                            </td>

                            <td>
                                <span @class([
                                    'copies-badge',
                                    'available' => $book->copies_available > 0,
                                    'unavailable' => $book->copies_available === 0,
                                ])>
                                    {{ $book->copies_available }}
                                </span>
                            </td>

                            <td class="text-nowrap">
                                <section class="book-actions">
                                    <a href="{{ route('books.show', $book) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>

                                    <a href="{{ route('books.edit', $book) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('books.destroy', $book) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this book?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </section>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-books">
                                <i class="bi bi-journal-x"></i>
                                <p>No books in your collection yet.</p>
                                <span>Add your first book to get started.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </section>

@endsection
