<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Add a review, or update the one this user already wrote for the book. */
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::updateOrCreate(
            ['book_id' => $book->id, 'user_id' => $request->user()->id],
            $data
        );

        return redirect()->to(route('books.show', $book) . '#reviews')
            ->with('success', 'Thanks! Your review was saved.');
    }

    /** The author of a review, or staff, can delete it. */
    public function destroy(Request $request, Review $review)
    {
        $user = $request->user();

        abort_unless($user->isStaff() || $review->user_id === $user->id, 403);

        $bookId = $review->book_id;
        $review->delete();

        return redirect()->to(route('books.show', $bookId) . '#reviews')
            ->with('success', 'Review deleted.');
    }
}
