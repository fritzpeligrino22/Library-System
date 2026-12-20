@php($isSaved = (bool) ($saved ?? $book->is_saved ?? false))
@php($isStaff = auth()->check() && auth()->user()->isStaff())
<article class="book-card">
    <a href="{{ route('books.show', $book) }}" tabindex="-1" aria-hidden="true">
        <x-book-cover :book="$book" />
    </a>
    <div class="book-info">
        <div>
            @if ($book->category)
                <span class="tag">{{ $book->category->name }}</span>
            @endif
        </div>
        <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
        <p class="by">{{ $book->author }}@if ($book->year) &middot; {{ $book->year }}@endif</p>
        <div>
            <x-stars :value="$book->reviews_avg_rating" :count="$book->reviews_count" />
        </div>
        <div class="card-foot">
            @auth
                <form method="POST" action="{{ route('reading-list.toggle', $book) }}" class="inline-form">
                    @csrf
                    <button type="submit" @class(['heart', 'saved' => $isSaved])>{{ $isSaved ? '♥ Saved' : '♡ Save' }}</button>
                </form>
                @if ($isStaff)
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-light">Edit</a>
                @endif
            @else
                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-soft">View</a>
            @endauth
        </div>
    </div>
</article>
