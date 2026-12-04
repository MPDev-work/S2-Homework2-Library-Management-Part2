<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'totalBooks' => Book::query()->count(),
        'availableCopies' => (int) Book::query()->sum('available_copies'),
        'totalMembers' => Member::query()->count(),
        'activeBorrowings' => Borrowing::query()->whereNull('return_date')->count(),
        'recentBorrowings' => Borrowing::query()
            ->with(['book', 'member'])
            ->orderByDesc('borrow_date')
            ->limit(5)
            ->get(),
    ]);
})->name('home');

Route::view('/about', 'about')->name('about');

Route::resource('books', BookController::class);

Route::resource('members', MemberController::class)->only(['index', 'create', 'store']);
