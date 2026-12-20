@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="card auth-card">
        @csrf
        <h1>Sign in</h1>
        <p class="muted" style="text-align:center">Welcome back to LibraryHub.</p>

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" autofocus @error('email') aria-invalid="true" @enderror>
        </label>
        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Password
            <input type="password" name="password">
        </label>

        <button type="submit" class="btn btn-block">Sign in</button>
        <p class="auth-alt">No account yet? <a href="{{ route('register') }}">Create one</a></p>
    </form>
@endsection
