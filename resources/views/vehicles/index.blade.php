@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <div>
        <h1 style="font-size: 2.5rem; color: var(--text);">Explore Vehicles</h1>
        <p style="color: var(--text-light); font-size: 1.125rem;">Find the perfect car to suit your needs.</p>
    </div>
    @auth
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem; font-size: 1rem;">Post Vehicle</a>
    @endauth
</div>

@if($vehicles->isEmpty())
    <div class="card" style="text-align: center; padding: 4rem;">
        <p style="color: var(--text-light); font-size: 1.25rem;">No active sell posts found.</p>
        @auth
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary" style="margin-top: 1.5rem;">Be the first to post!</a>
        @endauth
    </div>
@else
    <div class="grid">
        @foreach($vehicles as $vehicle)
            <div class="vehicle-card" style="display: flex; flex-direction: column;">
                @if($vehicle->images->count() > 0)
                    <img src="{{ asset('storage/' . $vehicle->images->first()->image_path) }}" class="vehicle-img" alt="{{ $vehicle->brand }}">
                @else
                    <div style="width: 100%; height: 200px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; color: var(--text-light);">No Image</div>
                @endif
                <div class="vehicle-info" style="flex: 1; display: flex; flex-direction: column;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.25rem;">{{ $vehicle->year }} {{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                        @auth
                        <form action="{{ route('favorites.toggle', $vehicle) }}" method="POST">
                            @csrf
                            <button type="submit" style="background: none; border: none; cursor: pointer; color: {{ Auth::user()->favorites()->where('vehicle_id', $vehicle->id)->exists() ? 'var(--primary)' : 'var(--text-light)' }}; font-size: 1.5rem;">
                                {{ Auth::user()->favorites()->where('vehicle_id', $vehicle->id)->exists() ? '♥' : '♡' }}
                            </button>
                        </form>
                        @endauth
                    </div>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.875rem;">{{ Str::limit($vehicle->description, 100) }}</p>
                    <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center;">
                        <p class="price">${{ number_format($vehicle->price, 2) }}</p>
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-secondary" style="font-size: 0.875rem;">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
