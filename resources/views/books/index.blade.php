@extends('layouts.app')

@section('title', 'Books - RUPP Library')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Books</h1>
            <span class="badge bg-secondary fs-6">{{ $books->total() }}</span>
        </div>

        <a href="{{ route('books.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>New book
        </a>
    </div>

    <div class="card border shadow-sm">
        <div class="card-body border-bottom bg-white py-3">
            <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6 col-lg">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Search by title or author"
                            aria-label="Search by title or author"
                        >
                    </div>
                </div>

                <div class="col-md-3 col-lg-3">
                    <select name="category" class="form-select" aria-label="Filter by category">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-success px-4">Filter</button>
                </div>

                <div class="col-auto">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="ps-3 text-muted text-nowrap">{{ $book->isbn }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $book->title }}</div>
                                <div class="small text-muted">{{ $book->author }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium">
                                    {{ $book->category ?? 'General' }}
                                </span>
                            </td>
                            <td>{{ $book->publication_year ?? '-' }}</td>
                            <td>
                                @if (($book->available_copies ?? 0) > 0)
                                    <span class="badge bg-success">
                                        {{ $book->available_copies }} {{ \Illuminate\Support\Str::plural('copy', $book->available_copies) }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">No copies</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('books.show', $book) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="View {{ $book->title }}"
                                        aria-label="View {{ $book->title }}"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a
                                        href="{{ route('books.edit', $book) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Edit {{ $book->title }}"
                                        aria-label="Edit {{ $book->title }}"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete {{ $book->title }}"
                                        aria-label="Delete {{ $book->title }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBookModal"
                                        data-book-title="{{ $book->title }}"
                                        data-delete-url="{{ route('books.destroy', $book) }}"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No books found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <div class="small text-muted">
                @if ($books->total() > 0)
                    Showing <strong class="text-dark">{{ $books->firstItem() }}</strong> to <strong class="text-dark">{{ $books->lastItem() }}</strong> of <strong class="text-dark">{{ $books->total() }}</strong> results
                @else
                    Showing <strong class="text-dark">0</strong> results
                @endif
            </div>

            {{ $books->links('partials.pagination') }}
        </div>
    </div>

    <div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header border-bottom-0 pb-2">
                    <h5 class="modal-title fw-semibold d-flex align-items-center gap-2" id="deleteBookModalLabel">
                        <i class="bi bi-exclamation-triangle text-danger"></i>
                        <span>Delete book</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-1 pb-3">
                    Delete <strong id="deleteBookTitle"></strong>? Its borrowings are deleted too. This cannot be undone.
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteBookForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = document.getElementById('deleteBookModal');
            if (!deleteModal) {
                return;
            }

            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) {
                    return;
                }

                const titleEl = document.getElementById('deleteBookTitle');
                const formEl = document.getElementById('deleteBookForm');

                if (titleEl) {
                    titleEl.textContent = button.getAttribute('data-book-title') || '';
                }
                if (formEl) {
                    formEl.setAttribute('action', button.getAttribute('data-delete-url') || '');
                }
            });
        });
    </script>
@endpush
