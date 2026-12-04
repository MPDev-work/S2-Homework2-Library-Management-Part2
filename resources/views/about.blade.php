@extends('layouts.app')

@section('title', 'About - RUPP Library')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 fw-bold mb-3">About RUPP Library</h1>
                    <p class="text-muted">
                        The RUPP Library Management System is built with Laravel, PostgreSQL, and Bootstrap 5 for the
                        Web &amp; Cloud Technology course at the Faculty of Engineering, Royal University of Phnom Penh.
                    </p>
                    <p class="text-muted mb-0">
                        Use the navigation bar to search and manage books, inspect borrowing history, or browse registered library members.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
