@extends('layouts.app')
@section('title', 'Add a book')
@section('content')
    <div class="page-head"><h1>Add a book</h1></div>
    @include('books._form', ['action' => route('books.store'), 'book' => null, 'submit' => 'Save book'])
@endsection
