<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_books_index_lists_books_with_pagination_and_copies_badges(): void
    {
        Book::factory()->create([
            'isbn' => '978-0-13-468599-1',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category' => 'Computer Science',
            'publication_year' => 2008,
            'available_copies' => 3,
        ]);

        Book::factory()->create([
            'isbn' => '978-0-262-03384-8',
            'title' => 'Introduction to Algorithms',
            'author' => 'Thomas H. Cormen',
            'category' => 'Computer Science',
            'publication_year' => 2009,
            'available_copies' => 0,
        ]);

        Book::factory()->count(10)->create();

        $response = $this->get(route('books.index'));

        $response->assertOk()
            ->assertSee('Clean Code')
            ->assertSee('3 copies')
            ->assertSee('No copies')
            ->assertSee('Showing')
            ->assertSee('12')
            ->assertSee('deleteBookModal');

        $pageTwo = $this->get(route('books.index', ['page' => 2]));
        $pageTwo->assertOk();
    }

    public function test_books_index_filters_by_search_and_category(): void
    {
        Book::factory()->create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category' => 'Computer Science',
        ]);

        Book::factory()->create([
            'title' => 'Engineering Mechanics',
            'author' => 'Russell C. Hibbeler',
            'category' => 'Engineering',
        ]);

        $response = $this->get(route('books.index', [
            'search' => 'clean',
            'category' => 'Computer Science',
        ]));

        $response->assertOk()
            ->assertSee('Clean Code')
            ->assertDontSee('Engineering Mechanics');
    }

    public function test_store_book_creates_record_and_redirects_with_flash_message(): void
    {
        $response = $this->post(route('books.store'), [
            'isbn' => '978-0-13-235088-4',
            'category' => 'Computer Science',
            'title' => 'The Pragmatic Programmer',
            'author' => 'David Thomas',
            'publication_year' => 2019,
            'available_copies' => 4,
            'shelf' => 'A-04',
        ]);

        $response->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "The Pragmatic Programmer" created');

        $this->assertDatabaseHas('books', [
            'isbn' => '978-0-13-235088-4',
            'title' => 'The Pragmatic Programmer',
            'shelf' => 'A-04',
        ]);
    }

    public function test_store_book_validates_fields_and_returns_errors(): void
    {
        Book::factory()->create(['isbn' => '978-0-13-468599-1']);

        $response = $this->from(route('books.create'))->post(route('books.store'), [
            'isbn' => '978-0-13-468599-1',
            'category' => 'Computer Science',
            'title' => '',
            'author' => 'Robert C. Martin',
            'publication_year' => 2030,
            'available_copies' => 3,
            'shelf' => 'A-01',
        ]);

        $response->assertRedirect(route('books.create'))
            ->assertSessionHasErrors([
                'isbn' => 'The isbn has already been taken.',
                'title' => 'The title field is required.',
                'publication_year' => 'Must be 1900 to '.date('Y').'.',
            ]);
    }

    public function test_update_book_updates_record_and_ignores_own_isbn(): void
    {
        $book = Book::factory()->create([
            'isbn' => '978-0-13-468599-1',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category' => 'Computer Science',
            'publication_year' => 2008,
            'available_copies' => 3,
        ]);

        $response = $this->put(route('books.update', $book), [
            'isbn' => '978-0-13-468599-1',
            'category' => 'Computer Science',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'publication_year' => 2008,
            'available_copies' => 5,
            'shelf' => 'A-01',
        ]);

        $response->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "Clean Code" updated');

        $this->assertDatabaseHas('books', [
            'book_id' => $book->book_id,
            'available_copies' => 5,
            'shelf' => 'A-01',
        ]);
    }

    public function test_destroy_book_deletes_book_and_its_borrowings(): void
    {
        $book = Book::factory()->create(['title' => 'Introduction to Algorithms']);
        $member = Member::factory()->create();
        $borrowing = Borrowing::factory()->create([
            'book_id' => $book->book_id,
            'member_id' => $member->member_id,
        ]);

        $response = $this->delete(route('books.destroy', $book));

        $response->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "Introduction to Algorithms" deleted');

        $this->assertDatabaseMissing('books', ['book_id' => $book->book_id]);
        $this->assertDatabaseMissing('borrowings', ['borrowing_id' => $borrowing->borrowing_id]);
    }

    public function test_show_book_displays_details_and_borrowings(): void
    {
        $book = Book::factory()->create(['title' => 'Clean Code']);
        $member = Member::factory()->create([
            'member_code' => 'MEM-0001',
            'first_name' => 'Sok',
            'last_name' => 'Dara',
        ]);
        Borrowing::factory()->create([
            'book_id' => $book->book_id,
            'member_id' => $member->member_id,
        ]);

        $response = $this->get(route('books.show', $book));

        $response->assertOk()
            ->assertSee('Clean Code')
            ->assertSee('MEM-0001')
            ->assertSee('Sok Dara');
    }
}
