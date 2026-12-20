<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /** Sample reviews so the dashboard and ratings have something to show. */
    public function run(): void
    {
        $members = User::where('role', 'member')->orderBy('id')->get()->values();
        $books   = Book::orderBy('id')->get()->values();

        $comments = [
            'Loved it!',
            'A great read.',
            'Interesting and well written.',
            'Worth borrowing.',
            'Could not put it down.',
            null,
        ];

        foreach ($books as $i => $book) {
            foreach ($members as $j => $member) {
                if (($i + $j) % 3 === 0) {
                    continue; // not everybody reviews every book
                }

                Review::create([
                    'book_id' => $book->id,
                    'user_id' => $member->id,
                    'rating'  => 3 + (($i * 2 + $j) % 3), // 3, 4 or 5
                    'comment' => $comments[($i + $j) % count($comments)],
                ]);
            }
        }

        // give the first member a small reading list
        if ($members->isNotEmpty()) {
            $members[0]->readingList()->attach($books->take(3)->pluck('id')->all());
        }
    }
}
