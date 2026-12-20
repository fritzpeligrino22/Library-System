@extends('layouts.app')
@section('title', 'My reading list')
@section('content')
    <div class="page-head">
        <div>
            <h1>My reading list</h1>
            <p class="muted">Books you saved to read later.</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn">Browse books</a>
    </div>

    @if ($books->isEmpty())
        <div class="card empty">
            <p>Your reading list is empty. Tap "Save" on any book to add it here.</p>
            <a href="{{ route('books.index') }}" class="btn btn-soft">Find a book</a>
        </div>
    @else
        <div class="book-grid">
            @foreach ($books as $book)
                @include('books._card', ['book' => $book, 'saved' => true])
            @endforeach
        </div>
    @endif

    {{ $books->links('vendor.pagination.hub') }}
@endsection
