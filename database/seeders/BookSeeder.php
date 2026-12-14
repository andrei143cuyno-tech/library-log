<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Introduction to Programming', 'John Smith', '9780000000001', 'Information Technology', 5],
            ['Java Programming', 'James Brown', '9780000000002', 'Programming', 4],
            ['Web Development Basics', 'Mark Wilson', '9780000000003', 'Web Development', 3],
            ['Database Management', 'Sarah Lee', '9780000000004', 'Database', 5],
            ['Computer Networks', 'David Clark', '9780000000005', 'Networking', 4],
            ['Python for Beginners', 'Anna White', '9780000000006', 'Programming', 6],
            ['Cybersecurity Basics', 'Robert Green', '9780000000007', 'Security', 3],
            ['Operating Systems', 'Michael Scott', '9780000000008', 'Computer Science', 2],
            ['Data Structures', 'Emily Davis', '9780000000009', 'Programming', 4],
            ['Software Engineering', 'Daniel Hall', '9780000000010', 'Software', 3],
            ['Mobile App Development', 'Lisa King', '9780000000011', 'Development', 5],
            ['Artificial Intelligence', 'Peter Adams', '9780000000012', 'AI', 2],
            ['Cloud Computing', 'Jessica Moore', '9780000000013', 'Technology', 4],
            ['Information Systems', 'Kevin Young', '9780000000014', 'Information Technology', 3],
            ['Computer Fundamentals', 'Laura Hill', '9780000000015', 'Computer Science', 5],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['isbn' => $book[2]],
                [
                    'title' => $book[0],
                    'author' => $book[1],
                    'category' => $book[3],
                    'copies_available' => $book[4],
                ]
            );
        }
    }
}
