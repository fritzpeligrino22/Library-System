<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class ReadingListController extends Controller
{
    /** The books the logged-in user saved. */
    public function index(Request $request)
    {
        $books = $request->user()->readingList()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('reading_list.created_at')
            ->paginate(12);

        return view('reading-list.index', compact('books'));
    }

    /** Save the book, or remove it if it is already saved. */
    public function toggle(Request $request, Book $book)
    {
        $changes = $request->user()->readingList()->toggle($book->id);

        $message = ! empty($changes['attached'])
            ? '"' . $book->title . '" was added to your reading list.'
            : '"' . $book->title . '" was removed from your reading list.';

        return back()->with('success', $message);
    }
}
