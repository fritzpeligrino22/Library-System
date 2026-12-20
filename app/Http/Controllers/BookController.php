<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search   = trim((string) $request->input('search', ''));
        $category = $request->input('category');
        $sort     = $request->input('sort', 'title');
        $rating   = in_array((int) $request->input('rating'), [3, 4, 5], true)
            ? (int) $request->input('rating')
            : null;

        $userId = auth()->id();

        $books = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            // is this book in the logged-in user's reading list?
            ->when($userId, function ($query) use ($userId) {
                $query->withExists([
                    'readers as is_saved' => fn ($r) => $r->where('users.id', $userId),
                ]);
            })
            // search by title or author (grouped so the other filters still work)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            // filter by category
            ->when($category, fn ($query) => $query->where('category_id', $category))
            // filter by minimum average rating
            ->when($rating, function ($query) use ($rating) {
                $query->whereRaw(
                    '(select avg(rating) from reviews where reviews.book_id = books.id) >= ?',
                    [$rating]
                );
            });

        match ($sort) {
            'top'    => $books->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count')->orderBy('title'),
            'newest' => $books->latest()->orderBy('title'),
            'year'   => $books->orderByDesc('year')->orderBy('title'),
            default  => $books->orderBy('title'),
        };

        $books      = $books->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'search', 'category', 'rating', 'sort'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load('category');
        $book->loadAvg('reviews', 'rating');
        $book->loadCount('reviews');

        $reviews  = $book->reviews()->with('user')->latest()->get();
        $myReview = auth()->check() ? $reviews->firstWhere('user_id', auth()->id()) : null;
        $isSaved  = auth()->check()
            && auth()->user()->readingList()->where('books.id', $book->id)->exists();

        // how many 5-star, 4-star ... reviews
        $breakdown = $book->reviews()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return view('books.show', compact('book', 'reviews', 'myReview', 'isSaved', 'breakdown'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']); // no new photo: keep the old one
        }

        $book->update($data);

        return redirect()->route('books.show', $book)->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
