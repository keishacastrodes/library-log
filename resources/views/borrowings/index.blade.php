@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')
    <h1 class="mb-3">Borrowing Log</h1>

    <section class="panel table-responsive" aria-label="Borrowing records">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Book</th>
                    <th scope="col">Borrower</th>
                    <th scope="col">ID Number</th>
                    <th scope="col">Borrowed</th>
                    <th scope="col">Due</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $borrowing)
                    <tr @class(['table-danger' => $borrowing->status === 'Overdue'])>
                        <td class="fw-semibold">{{ $borrowing->book->title }}</td>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>
                            <span @class([
                                'badge',
                                'text-bg-primary' => $borrowing->status === 'Borrowed',
                                'text-bg-danger' => $borrowing->status === 'Overdue',
                                'text-bg-success' => $borrowing->status === 'Returned',
                            ])>{{ $borrowing->status }}</span>
                        </td>
                        <td>
                            @if (! $borrowing->returned_at)
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-primary">Return</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No borrowing records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection