@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')
    <section class="panel form-panel">
        <h1 class="mb-3">Borrow a Book</h1>

        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf

            <p class="mb-3">
                <label for="book_id" class="form-label">Book</label>
                <select name="book_id" id="book_id"
                        class="form-select @error('book_id') is-invalid @enderror">
                    <option value="">-- Select a book --</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                            {{ $book->title }} ({{ $book->copies_available }} available)
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </p>

            @foreach (['borrower_name' => 'Borrower Name', 'borrower_id_number' => 'Student / Employee ID', 'due_date' => 'Due Date'] as $field => $label)
                <p class="mb-3">
                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                    <input type="{{ $field === 'due_date' ? 'date' : 'text' }}"
                           name="{{ $field }}" id="{{ $field }}" value="{{ old($field) }}"
                           class="form-control @error($field) is-invalid @enderror">
                    @error($field)
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </p>
            @endforeach

            <button type="submit" class="btn btn-primary">Borrow</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </section>
@endsection