@extends('layouts.app')

@section('title', 'Members - RUPP Library')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Members</h1>
            <span class="badge bg-secondary fs-6">{{ $members->total() }}</span>
        </div>

        <a href="{{ route('members.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus me-1"></i>New member
        </a>
    </div>

    <div class="card border shadow-sm">
        <div class="card-body border-bottom bg-white py-3">
            <form method="GET" action="{{ route('members.index') }}" class="row g-2 align-items-center">
                <div class="col-md">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Search by name or member code"
                            aria-label="Search by name or member code"
                        >
                    </div>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-success px-4">Search</button>
                </div>

                <div class="col-auto">
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary px-3">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="pe-3">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="ps-3 text-muted text-nowrap">{{ $member->display_code }}</td>
                            <td class="fw-semibold text-dark">{{ $member->full_name }}</td>
                            <td>{{ $member->email ?? '-' }}</td>
                            <td class="text-nowrap">{{ $member->phone ?? '-' }}</td>
                            <td class="pe-3 text-nowrap">
                                {{ $member->join_date ? $member->join_date->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
                <div class="small text-muted">
                    Showing <strong class="text-dark">{{ $members->firstItem() }}</strong> to <strong class="text-dark">{{ $members->lastItem() }}</strong> of <strong class="text-dark">{{ $members->total() }}</strong> results
                </div>

                {{ $members->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
