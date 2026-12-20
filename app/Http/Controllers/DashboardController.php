<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalBooks      = Book::count();
        $totalCategories = Category::count();
        $totalReviews    = Review::count();
        $totalMembers    = User::where('role', 'member')->count();
        $averageRating   = Review::avg('rating');

        $topRated = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->has('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->take(5)
            ->get();

        $latestReviews = Review::with(['book', 'user'])->latest()->take(5)->get();

        $recentBooks = Book::with('category')->latest()->take(4)->get();

        $categories    = Category::withCount('books')->orderByDesc('books_count')->orderBy('name')->get();
        $maxInCategory = max(1, (int) $categories->max('books_count'));

        // [5 => number of 5-star reviews, 4 => ..., ...]
        $ratingCounts = Review::selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');
        $maxRatingCount = max(1, (int) $ratingCounts->max());

        $myListCount    = $user->readingList()->count();
        $myReviewsCount = $user->reviews()->count();

        return view('dashboard', compact(
            'totalBooks', 'totalCategories', 'totalReviews', 'totalMembers', 'averageRating',
            'topRated', 'latestReviews', 'recentBooks',
            'categories', 'maxInCategory', 'ratingCounts', 'maxRatingCount',
            'myListCount', 'myReviewsCount'
        ));
    }
}
