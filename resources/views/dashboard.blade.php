@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, {{ strtok(auth()->user()->name, ' ') }}</h1>
            <p class="muted">A quick look at the library.</p>
        </div>
        @if (auth()->user()->isStaff())
            <a href="{{ route('books.create') }}" class="btn">+ Add book</a>
        @endif
    </div>

    <div class="stats">
        <div class="stat">
            <div class="num">{{ $totalBooks }}</div>
            <div class="label">Books</div>
        </div>
        <div class="stat navy">
            <div class="num">{{ $totalCategories }}</div>
            <div class="label">Categories</div>
        </div>
        <div class="stat green">
            <div class="num">{{ $totalReviews }}</div>
            <div class="label">Reviews</div>
        </div>
        <div class="stat amber">
            <div class="num">{{ $averageRating ? number_format($averageRating, 1) : '-' }}</div>
            <div class="label">Average rating</div>
        </div>
        <div class="stat navy">
            <div class="num">{{ $totalMembers }}</div>
            <div class="label">Members</div>
        </div>
    </div>

    <div class="me-strip">
        <span>You saved <strong>{{ $myListCount }}</strong> {{ \Illuminate\Support\Str::plural('book', $myListCount) }} and wrote <strong>{{ $myReviewsCount }}</strong> {{ \Illuminate\Support\Str::plural('review', $myReviewsCount) }}.</span>
        <a href="{{ route('reading-list.index') }}" class="btn btn-sm">Open my reading list</a>
    </div>

    <div class="grid-2">
        <section class="card">
            <h2>Top rated books <a href="{{ route('books.index', ['sort' => 'top']) }}">See all</a></h2>
            @if ($topRated->isEmpty())
                <p class="muted">No reviews yet.</p>
            @else
                <ul class="list">
                    @foreach ($topRated as $book)
                        <li>
                            <div class="left">
                                <span class="rank">{{ $loop->iteration }}</span>
                                <div>
                                    <a href="{{ route('books.show', $book) }}" class="title">{{ $book->title }}</a>
                                    <small>{{ $book->author }}</small>
                                </div>
                            </div>
                            <div><x-stars :value="$book->reviews_avg_rating" :count="$book->reviews_count" /></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card">
            <h2>Rating breakdown</h2>
            @foreach ([5, 4, 3, 2, 1] as $star)
                @php($n = (int) $ratingCounts->get($star, 0))
                <div class="dist-row">
                    <span>{{ $star }} &#9733;</span>
                    <div class="track"><div class="fill" style="width: {{ round($n / $maxRatingCount * 100) }}%"></div></div>
                    <span>{{ $n }}</span>
                </div>
            @endforeach
        </section>
    </div>

    <div class="grid-2">
        <section class="card">
            <h2>Latest reviews</h2>
            @forelse ($latestReviews as $review)
                <div class="review">
                    <span class="avatar">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                    <div>
                        <div class="meta">
                            <strong>{{ $review->user->name }}</strong>
                            <x-stars :value="$review->rating" />
                        </div>
                        <p>
                            <a href="{{ route('books.show', $review->book) }}">{{ $review->book->title }}</a>
                            @if ($review->comment) &mdash; <span class="muted">{{ $review->comment }}</span> @endif
                        </p>
                    </div>
                </div>
            @empty
                <p class="muted">No reviews yet.</p>
            @endforelse
        </section>

        <section class="card">
            <h2>Books by category</h2>
            @forelse ($categories as $cat)
                <div class="bar-row">
                    <a href="{{ route('books.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                    <div class="track"><div class="fill long" style="width: {{ round($cat->books_count / $maxInCategory * 100) }}%"></div></div>
                    <span>{{ $cat->books_count }}</span>
                </div>
            @empty
                <p class="muted">No categories yet.</p>
            @endforelse
        </section>
    </div>

    <section class="card">
        <h2>Recently added <a href="{{ route('books.index', ['sort' => 'newest']) }}">See all</a></h2>
        <ul class="list">
            @foreach ($recentBooks as $book)
                <li>
                    <div>
                        <a href="{{ route('books.show', $book) }}" class="title">{{ $book->title }}</a>
                        <small>{{ $book->author }}</small>
                    </div>
                    @if ($book->category)
                        <span class="tag">{{ $book->category->name }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>
@endsection
