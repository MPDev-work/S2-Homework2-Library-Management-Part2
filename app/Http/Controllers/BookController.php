<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Display a listing of the books.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->where(function ($subQuery) use ($pattern): void {
                    $subQuery->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(author) LIKE ?', [$pattern]);
                });
            })
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->orderBy('book_id')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Book::categories(),
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        return view('books.create', [
            'categories' => Book::categories(),
        ]);
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $book = Book::query()->create($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$book->title}\" created");
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book): View
    {
        $book->load(['borrowings' => function ($query): void {
            $query->with('member')->orderByDesc('borrow_date');
        }]);

        return view('books.show', [
            'book' => $book,
        ]);
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book): View
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Book::categories(),
        ]);
    }

    /**
     * Update the specified book in storage.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    /**
     * Remove the specified book and its borrowings from storage.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $title = $book->title;

        DB::transaction(function () use ($book): void {
            $book->borrowings()->delete();
            $book->delete();
        });

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }
}
