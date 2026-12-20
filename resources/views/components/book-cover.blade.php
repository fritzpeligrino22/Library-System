@props(['book'])
@php($url = $book->coverUrl())
@if ($url)
    <img src="{{ $url }}" alt="Cover of {{ $book->title }}" class="cover" loading="lazy">
@else
    <div class="cover cover-ph c{{ $book->id % 5 }}" role="img" aria-label="Cover of {{ $book->title }}">
        <span class="ph-title">{{ $book->title }}</span>
        <span class="ph-author">{{ $book->author }}</span>
    </div>
@endif
