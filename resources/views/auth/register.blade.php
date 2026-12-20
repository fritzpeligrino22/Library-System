@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <form method="POST" action="{{ route('register.store') }}" class="card auth-card">
        @csrf
        <h1>Create an account</h1>
        <p class="muted" style="text-align:center">Join to rate books and build your reading list.</p>

        <label>Name
            <input type="text" name="name" value="{{ old('name') }}" autofocus @error('name') aria-invalid="true" @enderror>
        </label>
        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
        </label>
        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Password
            <input type="password" name="password" @error('password') aria-invalid="true" @enderror>
        </label>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Confirm password
            <input type="password" name="password_confirmation">
        </label>

        <button type="submit" class="btn btn-block">Create account</button>
        <p class="auth-alt">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
    </form>
@endsection
