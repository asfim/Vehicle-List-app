@extends('layouts.app')

@section('content')
<div class="card" style="padding: 2.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.5rem; color: var(--text);">{{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})</h1>
            <p style="color: var(--text-light); font-size: 1.125rem;">Marketplace: Vehicle Seller: {{ $vehicle->user->name }}</p>
        </div>
        @auth
        <form action="{{ route('favorites.toggle', $vehicle) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary" style="background-color: {{ Auth::user()->favorites()->where('vehicle_id', $vehicle->id)->exists() ? 'var(--primary)' : 'var(--secondary)' }}; font-size: 0.875rem;">
                {{ Auth::user()->favorites()->where('vehicle_id', $vehicle->id)->exists() ? 'Favorited' : 'Add to Favorite' }}
            </button>
        </form>
        @endauth
    </div>

    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 3rem;">
        <div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                @foreach($vehicle->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" style="width: 100%; border-radius: 0.5rem; object-fit: cover; height: 180px;" alt="Vehicle Image">
                @endforeach
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 2rem;">
                <h3 style="margin-bottom: 1rem;">Vehicle Details</h3>
                <p style="color: var(--text-light);">{{ $vehicle->description }}</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
                    <div style="padding: 1rem; background: var(--bg); border-radius: 0.5rem;">
                        <p style="color: var(--text-light); font-size: 0.875rem;">Engine Capacity</p>
                        <p><strong>{{ $vehicle->engine_capacity ?: 'N/A' }}</strong></p>
                    </div>
                    <div style="padding: 1rem; background: var(--bg); border-radius: 0.5rem;">
                        <p style="color: var(--text-light); font-size: 0.875rem;">Fuel Type</p>
                        <p><strong>{{ $vehicle->fuel_type ?: 'N/A' }}</strong></p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card" style="box-shadow: var(--shadow-lg);">
                <p style="color: var(--text-light); font-size: 0.875rem;">Total Price</p>
                <p class="price" style="font-size: 2rem; margin-bottom: 2rem;">${{ number_format($vehicle->price, 2) }}</p>

                @auth
                    @if(Auth::id() != $vehicle->user_id)
                    <h4 style="margin-bottom: 1rem;">Contact Seller</h4>
                    <form action="{{ route('messages.store', $vehicle) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <textarea name="content" rows="4" placeholder="Your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                    @endif
                @else
                    <p style="text-align: center; color: var(--text-light);">
                        <a href="{{ route('login') }}" style="color: var(--primary);">Login</a> to send a message to the seller.
                    </p>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
