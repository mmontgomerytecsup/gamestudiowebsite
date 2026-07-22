@extends('layouts.app')

@section('content')
<div class="auth-card" style="max-width: 600px;">
    <h1 class="auth-title">Dashboard</h1>
    <p class="auth-subtitle">Welcome, {{ auth()->user()->name }}!</p>

    <div style="text-align: left; color: #e0e0e0; line-height: 1.8;">
        <p style="margin-bottom: 1rem;">You are now logged in to the Legends of the Pachamama community portal.</p>
        <p style="margin-bottom: 1rem;">Here you can:</p>
        <ul style="margin-left: 1.5rem; margin-bottom: 1.5rem;">
            <li>Access exclusive game updates</li>
            <li>Connect with other players</li>
            <li>Participate in beta tests</li>
            <li>Get early access to new content</li>
        </ul>
        <p>Stay tuned for more announcements about our upcoming release!</p>
    </div>
</div>
@endsection
