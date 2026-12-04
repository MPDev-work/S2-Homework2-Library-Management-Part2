@extends('layouts.app')

@section('title', $book->title . ' - RUPP Library')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('books.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i>Back to Books
            </a>
            <h1 class="h3 fw-bold mb-0 mt-1">{{ $book->title }}</h1>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete {{ addslashes($book->title) }}? Its borrowings are deleted too.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
        </div>
    </div>

    <div class="card border shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="small text-muted">ISBN</div>
                    <div class="fw-semibold">{{ $book->isbn }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Author</div>
                    <div class="fw-semibold">{{ $book->author }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Category</div>
                    <div>
                        <span class="badge bg-light text-dark border">{{ $book->category ?? 'General' }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Publication Year</div>
                    <div class="fw-semibold">{{ $book->publication_year ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Available Copies</div>
                    <div>
                        @if (($book->available_copies ?? 0) > 0)
                            <span class="badge bg-success">{{ $book->available_copies }} {{ \Illuminate\Support\Str::plural('copy', $book->available_copies) }}</span>
                        @else
                            <span class="badge bg-danger">No copies</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Shelf</div>
                    <div class="fw-semibold">{{ $book->shelf ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">Borrowing History</h2>
            <span class="badge bg-secondary">{{ $book->borrowings->count() }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Member Code</th>
                        <th>Member</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($book->borrowings as $borrowing)
                        <tr>
                            <td class="ps-3 text-muted">{{ $borrowing->member?->display_code ?? '-' }}</td>
                            <td class="fw-semibold">{{ $borrowing->member?->full_name ?? 'Unknown' }}</td>
                            <td>{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $borrowing->due_date?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if ($borrowing->return_date)
                                    <span class="badge bg-light text-dark border">{{ $borrowing->return_date->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Borrowed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No borrowings recorded for this book.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
