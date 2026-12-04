@extends('layouts.app')

@section('title', 'Edit book - RUPP Library')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h5 fw-semibold mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-pencil"></i>
                        <span>Edit book</span>
                    </h1>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('books.update', $book) }}" novalidate>
                        @method('PUT')
                        @include('books._form', ['book' => $book])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
