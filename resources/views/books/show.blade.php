@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <article class="panel mb-4">
        <h1>{{ $book->title }}</h1>

        <dl class="row">
            <dt class="col-sm-3">Author</dt>
            <dd class="col-sm-9">{{ $book->author }}</dd>

            <dt class="col-sm-3">ISBN</dt>
            <dd class="col-sm-9">{{ $book->isbn }}</dd>

            <dt class="col-sm-3">Category</dt>
            <dd class="col-sm-9">{{ $book->category }}</dd>

            <dt class="col-sm-3">Copies Available</dt>
            <dd class="col-sm-9">{{ $book->copies_available }}</dd>
        </dl>

        <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Back</a>
    </article>

    <section class="panel table-responsive">
        <h2 class="h4">Borrowing History</h2>

        <table class="table borrowing-history-table">
            <thead>
                <tr>
                    <th scope="col">Borrower</th>
                    <th scope="col">ID Number</th>
                    <th scope="col">Borrowed</th>
                    <th scope="col">Due</th>
                    <th scope="col">Returned</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($book->borrowings as $borrowing)
                    <tr @class(['overdue-history-row' => $borrowing->status === 'Overdue'])>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->returned_at?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $borrowing->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No borrowing history yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection