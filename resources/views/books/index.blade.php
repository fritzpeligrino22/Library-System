@extends('layouts.app')
@section('title', 'Browse books')
@section('content')
    <section class="hero">
        <div>
            <h1>Find your next read</h1>
            <p>Search the catalog, filter by category, and see what other readers rate highly.</p>
        </div>
        @auth
            @if (auth()->user()->isStaff())
                <a href="{{ route('books.create') }}" class="btn btn-light">+ Add book</a>
            @endif
        @endauth
    </section>

    <div class="browse">
        <aside>
            <form method="GET" action="{{ route('books.index') }}" class="filters">
                <h3>Search</h3>
                <input type="search" name="search" value="{{ $search }}" placeholder="Title or author">

                <h3>Category</h3>
                <label><input type="radio" name="category" value="" @checked(! $category)> All categories</label>
                @foreach ($categories as $cat)
                    <label>
                        <input type="radio" name="category" value="{{ $cat->id }}" @checked((string) $category === (string) $cat->id)>
                        {{ $cat->name }}
                    </label>
                @endforeach

                <h3>Rating</h3>
                <select name="rating" aria-label="Minimum rating">
                    <option value="">Any rating</option>
                    <option value="5" @selected($rating === 5)>5 stars</option>
                    <option value="4" @selected($rating === 4)>4 stars and up</option>
                    <option value="3" @selected($rating === 3)>3 stars and up</option>
                </select>

                <h3>Sort by</h3>
                <select name="sort" aria-label="Sort by">
                    <option value="title" @selected($sort === 'title')>Title A-Z</option>
                    <option value="top" @selected($sort === 'top')>Top rated</option>
                    <option value="newest" @selected($sort === 'newest')>Newest added</option>
                    <option value="year" @selected($sort === 'year')>Year published</option>
                </select>

                <button type="submit" class="btn btn-block">Apply filters</button>
                @if ($search !== '' || $category || $rating || $sort !== 'title')
                    <a href="{{ route('books.index') }}" class="btn btn-light btn-block">Reset</a>
                @endif
            </form>
        </aside>

        <section>
            <p class="result-count">{{ $books->total() }} {{ \Illuminate\Support\Str::plural('book', $books->total()) }} found</p>

            @if ($books->isEmpty())
                <div class="card empty">
                    <p>No books match your filters.</p>
                    <a href="{{ route('books.index') }}" class="btn btn-light">Clear filters</a>
                </div>
            @else
                <div class="book-grid">
                    @foreach ($books as $book)
                        @include('books._card', ['book' => $book])
                    @endforeach
                </div>
            @endif

            {{ $books->links('vendor.pagination.hub') }}
        </section>
    </div>
@endsection
