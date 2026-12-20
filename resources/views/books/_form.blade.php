<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card form-card">
    @csrf
    @if ($book)
        @method('PUT')
    @endif

    @if ($book && $book->cover)
        <div class="current-cover">
            <img src="{{ $book->coverUrl() }}" alt="Current cover of {{ $book->title }}" width="120">
        </div>
    @endif

    <label>{{ $book && $book->cover ? 'New cover photo (leave empty to keep the current one)' : 'Cover photo (optional)' }}
        <input type="file" name="cover" accept="image/png,image/jpeg" @error('cover') aria-invalid="true" @enderror>
    </label>
    @error('cover')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <label>Title
        <input type="text" name="title" value="{{ old('title', $book?->title) }}" @error('title') aria-invalid="true" @enderror>
    </label>
    @error('title')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <label>Author
        <input type="text" name="author" value="{{ old('author', $book?->author) }}" @error('author') aria-invalid="true" @enderror>
    </label>
    @error('author')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <label>Year published
        <input type="number" name="year" min="1000" max="{{ date('Y') }}" value="{{ old('year', $book?->year) }}" @error('year') aria-invalid="true" @enderror>
    </label>
    @error('year')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <label>Category
        <select name="category_id" @error('category_id') aria-invalid="true" @enderror>
            <option value="">-- Choose a category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $book?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </label>
    @error('category_id')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <label>Description (optional)
        <textarea name="description" rows="4" @error('description') aria-invalid="true" @enderror>{{ old('description', $book?->description) }}</textarea>
    </label>
    @error('description')
        <small class="field-error">{{ $message }}</small>
    @enderror

    <div class="form-actions">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ $book ? route('books.show', $book) : route('books.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
