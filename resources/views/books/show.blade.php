@extends('layouts.app')
@section('title', $book->title)
@section('content')
    @php($isStaff = auth()->check() && auth()->user()->isStaff())

    <a href="{{ route('books.index') }}" class="back-link">&larr; Back to books</a>

    <div class="detail">
        <div>
            <x-book-cover :book="$book" />
        </div>

        <div>
            @if ($book->category)
                <a href="{{ route('books.index', ['category' => $book->category_id]) }}" class="tag">{{ $book->category->name }}</a>
            @endif
            <h1>{{ $book->title }}</h1>
            <p class="byline">by {{ $book->author }}@if ($book->year), {{ $book->year }}@endif</p>

            @if ($book->description)
                <p>{{ $book->description }}</p>
            @endif

            <div class="rating-box">
                <div class="rating-big">
                    <div class="num">{{ $book->reviews_avg_rating ? number_format($book->reviews_avg_rating, 1) : '-' }}</div>
                    <x-stars :value="$book->reviews_avg_rating" />
                    <div class="rating-count">{{ $book->reviews_count }} {{ \Illuminate\Support\Str::plural('review', $book->reviews_count) }}</div>
                </div>
                <div>
                    @foreach ([5, 4, 3, 2, 1] as $star)
                        @php($n = (int) $breakdown->get($star, 0))
                        <div class="dist-row">
                            <span>{{ $star }} &#9733;</span>
                            <div class="track"><div class="fill" style="width: {{ $book->reviews_count > 0 ? round($n / $book->reviews_count * 100) : 0 }}%"></div></div>
                            <span>{{ $n }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="actions">
                @guest
                    <a href="{{ route('login') }}" class="btn">Sign in to rate or save</a>
                @endguest

                @auth
                    <form method="POST" action="{{ route('reading-list.toggle', $book) }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn {{ $isSaved ? 'btn-soft' : '' }}">{{ $isSaved ? '♥ In your reading list' : '♡ Add to reading list' }}</button>
                    </form>

                    @if ($isStaff)
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-light">Edit</a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline-form"
                            onsubmit="return confirm('Delete this book? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <section class="card" id="reviews">
        <h2>Reviews</h2>

        @auth
            <form method="POST" action="{{ route('reviews.store', $book) }}" class="review-form">
                @csrf
                <label>{{ $myReview ? 'Update your review' : 'Write a review' }}
                    <select name="rating" required @error('rating') aria-invalid="true" @enderror>
                        <option value="">Choose a rating</option>
                        @foreach ([5 => 'Excellent', 4 => 'Very good', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'] as $value => $label)
                            <option value="{{ $value }}" @selected((int) old('rating', $myReview?->rating) === $value)>{{ $value }} - {{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                @error('rating')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <textarea name="comment" rows="3" placeholder="Share what you think about this book (optional)" @error('comment') aria-invalid="true" @enderror>{{ old('comment', $myReview?->comment) }}</textarea>
                @error('comment')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <button type="submit" class="btn">{{ $myReview ? 'Update review' : 'Post review' }}</button>
            </form>
            <hr>
        @else
            <p class="muted"><a href="{{ route('login') }}">Sign in</a> to rate this book and write a review.</p>
        @endauth

        @forelse ($reviews as $review)
            <div class="review">
                <span class="avatar">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                <div>
                    <div class="meta">
                        <strong>{{ $review->user->name }}</strong>
                        <x-stars :value="$review->rating" />
                        <span class="muted">{{ $review->created_at->diffForHumans() }}</span>
                        @auth
                            @if ($isStaff || $review->user_id === auth()->id())
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}" class="inline-form"
                                    onsubmit="return confirm('Delete this review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-btn" style="color:var(--red)">Delete</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                    @if ($review->comment)
                        <p>{{ $review->comment }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="muted">No reviews yet. Be the first to review this book.</p>
        @endforelse
    </section>
@endsection
