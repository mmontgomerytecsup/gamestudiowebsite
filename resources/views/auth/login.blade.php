@extends('layouts.app')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Welcome Back</h1>
    <p class="auth-subtitle">Continue your journey in Pachamama</p>

    @if ($errors->any())
    <div class="error-messages">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" id="remember" name="remember" style="width: auto;">
            <label for="remember" style="margin: 0; color: #a0a0a0;">Remember me</label>
        </div>

        <button type="submit" class="btn-primary">Login</button>

        <div class="auth-links">
            Don't have an account? <a href="/register">Register here</a>
        </div>
    </form>
</div>
@endsection
