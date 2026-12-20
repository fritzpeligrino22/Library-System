@extends('layouts.app')
@section('title', 'Edit book')
@section('content')
    <div class="page-head"><h1>Edit book</h1></div>
    @include('books._form', ['action' => route('books.update', $book), 'book' => $book, 'submit' => 'Update book'])
@endsection
