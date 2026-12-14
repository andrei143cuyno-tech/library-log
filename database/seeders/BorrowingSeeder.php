<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Borrowing;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['9780000000001', 'Alex Cruz', '2026-001', -10, -3, null],
            ['9780000000002', 'Maria Santos', '2026-002', -8, -2, null],
            ['9780000000003', 'John Reyes', '2026-003', -5, -1, null],
            ['9780000000004', 'Kevin Garcia', '2026-004', -2, 5, null],
            ['9780000000005', 'Anna Lopez', '2026-005', -1, 7, null],
            ['9780000000006', 'Mark Tan', '2026-006', -15, -5, null],
            ['9780000000007', 'Sofia Lim', '2026-007', -7, 3, null],
            ['9780000000008', 'Daniel Flores', '2026-008', -12, -4, today()->subDays(2)],
            ['9780000000009', 'Ella Ramos', '2026-009', -9, 2, today()->subDays(1)],
            ['9780000000010', 'Paul Diaz', '2026-010', -6, 4, today()->subDays(3)],
        ];

        foreach ($records as $record) {
            $book = Book::where('isbn', $record[0])->first();

            if (!$book) {
                continue;
            }

            Borrowing::updateOrCreate(
                [
                    'book_id' => $book->id,
                    'borrower_id_number' => $record[2],
                ],
                [
                    'borrower_name' => $record[1],
                    'borrowed_at' => today()->addDays($record[3]),
                    'due_date' => today()->addDays($record[4]),
                    'returned_at' => $record[5],
                ]
            );
        }
    }
}
