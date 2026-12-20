@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    <div class="page-head">
        <div>
            <h1>Categories</h1>
            <p class="muted">Group the books so they are easy to find and filter.</p>
        </div>
    </div>

    <section class="card">
        <h2>Add a category</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="inline-add">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Mystery" required @error('name') aria-invalid="true" @enderror>
            <button type="submit" class="btn">Add</button>
        </form>
        @error('name')
            <small class="field-error" style="margin-top:.5rem">{{ $message }}</small>
        @enderror
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Books</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td><a href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->books_count }}</a></td>
                            <td class="actions-cell">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-light">Edit</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline-form"
                                        onsubmit="return confirm('Delete this category? Its books will not be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
