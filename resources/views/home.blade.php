@extends('layouts.app')

@section('title', 'Home - RUPP Library')

@section('content')
    <div class="card border shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Welcome to RUPP Library</h1>
                <p class="text-muted mb-0">Manage catalog books, member records, and borrowing activity.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('books.index') }}" class="btn btn-success">
                    <i class="bi bi-journal-bookmark me-1"></i>Browse Books
                </a>
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people me-1"></i>View Members
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Total Books</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $totalBooks }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Available Copies</div>
                    <div class="h3 fw-bold text-rupp mb-0 mt-1">{{ $availableCopies }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Members</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $totalMembers }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Active Borrowings</div>
                    <div class="h3 fw-bold mb-0 mt-1">{{ $activeBorrowings }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Recent Borrowings</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Book</th>
                        <th>Member</th>
                        <th>Borrowed</th>
                        <th>Due</th>
                        <th class="pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBorrowings as $borrowing)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $borrowing->book?->title ?? 'Unknown' }}</td>
                            <td>{{ $borrowing->member?->full_name ?? 'Unknown' }}</td>
                            <td>{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $borrowing->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="pe-3">
                                @if ($borrowing->return_date)
                                    <span class="badge bg-light text-dark border">Returned {{ $borrowing->return_date->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Borrowed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No borrowing records yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
