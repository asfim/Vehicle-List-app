@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2>Welcome Back</h2>
    <p style="margin-bottom: 2rem; color: var(--text-light);">Sign in to your account.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@example.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
    </form>

    <p style="margin-top: 2rem; text-align: center;">Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary);">Register</a></p>
</div>
@endsection
