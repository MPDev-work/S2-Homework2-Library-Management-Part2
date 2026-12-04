@extends('layouts.app')

@section('title', 'New member - RUPP Library')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h5 fw-semibold mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-person-plus"></i>
                        <span>New member</span>
                    </h1>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('members.store') }}" novalidate>
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-medium">
                                    First name <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="first_name"
                                    name="first_name"
                                    value="{{ old('first_name') }}"
                                    class="form-control @error('first_name') is-invalid @enderror"
                                    required
                                >
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-medium">
                                    Last name <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="last_name"
                                    name="last_name"
                                    value="{{ old('last_name') }}"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    required
                                >
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="member_code" class="form-label fw-medium">Member code</label>
                                <input
                                    type="text"
                                    id="member_code"
                                    name="member_code"
                                    value="{{ old('member_code') }}"
                                    class="form-control @error('member_code') is-invalid @enderror"
                                    placeholder="Auto-generated if blank (e.g. MEM-0021)"
                                >
                                @error('member_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="join_date" class="form-label fw-medium">Join date</label>
                                <input
                                    type="date"
                                    id="join_date"
                                    name="join_date"
                                    value="{{ old('join_date', now()->toDateString()) }}"
                                    class="form-control @error('join_date') is-invalid @enderror"
                                >
                                @error('join_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="student@student.rupp.edu.kh"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">Phone</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="012 345 678"
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-3">
                                <i class="bi bi-floppy me-1"></i>Save
                            </button>
                            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary px-3">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
