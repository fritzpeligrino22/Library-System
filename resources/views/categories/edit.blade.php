@extends('layouts.app')
@section('title', 'Edit category')
@section('content')
    <div class="page-head"><h1>Edit category</h1></div>
    <form method="POST" action="{{ route('categories.update', $category) }}" class="card form-card">
        @csrf
        @method('PUT')
        <label>Name
            <input type="text" name="name" value="{{ old('name', $category->name) }}" @error('name') aria-invalid="true" @enderror>
        </label>
        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror
        <div class="form-actions">
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
@endsection
