@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Welcome, {{ Auth::user()->name }}</h2>
    <p style="margin-bottom: 2rem; color: var(--text-light);">Manage your account and vehicle listings.</p>

    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        <div class="card" style="padding: 1.5rem; text-align: center;">
            <p><strong>{{ Auth::user()->vehicles()->count() }}</strong></p>
            <p style="color: var(--text-light);">Vehicle Posts</p>
        </div>
        <div class="card" style="padding: 1.5rem; text-align: center;">
            <p><strong>{{ Auth::user()->favorites()->count() }}</strong></p>
            <p style="color: var(--text-light);">Favorites</p>
        </div>
        <div class="card" style="padding: 1.5rem; text-align: center;">
            <p><strong>{{ Auth::user()->receivedMessages()->count() }}</strong></p>
            <p style="color: var(--text-light);">Messages</p>
        </div>
    </div>

    <div style="margin-top: 3rem;">
        <h3>Quick Actions</h3>
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">Post New Vehicle</a>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">Check Messages</a>
        </div>
    </div>
</div>
@endsection
