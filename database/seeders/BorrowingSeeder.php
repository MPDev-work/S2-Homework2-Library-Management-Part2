<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Borrowing::query()->exists()) {
            return;
        }

        $cleanCode = Book::query()->where('isbn', '978-0-13-468599-1')->first();
        $algorithms = Book::query()->where('isbn', '978-0-262-03384-8')->first();
        $oxford = Book::query()->where('isbn', '978-0-19-431251-3')->first();

        $dara = Member::query()->where('member_code', 'MEM-0001')->first();
        $sophea = Member::query()->where('member_code', 'MEM-0002')->first();
        $lida = Member::query()->where('member_code', 'MEM-0003')->first();

        if (! $cleanCode || ! $algorithms || ! $oxford || ! $dara || ! $sophea || ! $lida) {
            return;
        }

        Borrowing::query()->insert([
            [
                'book_id' => $algorithms->book_id,
                'member_id' => $dara->member_id,
                'borrow_date' => '2026-11-20',
                'due_date' => '2026-12-04',
                'return_date' => null,
            ],
            [
                'book_id' => $oxford->book_id,
                'member_id' => $sophea->member_id,
                'borrow_date' => '2026-11-22',
                'due_date' => '2026-12-06',
                'return_date' => null,
            ],
            [
                'book_id' => $cleanCode->book_id,
                'member_id' => $lida->member_id,
                'borrow_date' => '2026-11-01',
                'due_date' => '2026-11-15',
                'return_date' => '2026-11-12',
            ],
        ]);
    }
}
