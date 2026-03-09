@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto; padding: 2.5rem;">
    <h2 style="font-size: 2rem; color: var(--text); margin-bottom: 2rem;">Post Vehicle for Sale</h2>
    <p style="color: var(--text-light); margin-bottom: 3rem;">Please fill in all the information accurately.</p>

    <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label for="brand">Brand</label>
                <input type="text" name="brand" id="brand" value="{{ old('brand') }}" placeholder="Toyota" required>
            </div>

            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" name="model" id="model" value="{{ old('model') }}" placeholder="Corolla" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label for="year">Year</label>
                <input type="number" name="year" id="year" value="{{ old('year') }}" placeholder="2022" required>
            </div>

            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" placeholder="25000.00" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label for="engine_capacity">Engine Capacity</label>
                <input type="text" name="engine_capacity" id="engine_capacity" value="{{ old('engine_capacity') }}" placeholder="2.0L">
            </div>

            <div class="form-group">
                <label for="fuel_type">Fuel Type</label>
                <select name="fuel_type" id="fuel_type">
                    <option value="">Select...</option>
                    <option value="Petrol" {{ old('fuel_type') == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                    <option value="Diesel" {{ old('fuel_type') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="Electric" {{ old('fuel_type') == 'Electric' ? 'selected' : '' }}>Electric</option>
                    <option value="Hybrid" {{ old('fuel_type') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="milage">Milage (km)</label>
            <input type="number" name="milage" id="milage" value="{{ old('milage') }}" placeholder="15000">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" placeholder="Detailed description of the vehicle condition, features, etc.">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="images">Upload Images (Hold Ctrl to select multiple)</label>
            <input type="file" name="images[]" id="images" multiple value="{{ old('images') }}" accept="image/*" required>
            <p style="color: var(--text-light); font-size: 0.825rem; margin-top: 0.5rem;">Maximum image size: 2MB per file.</p>
        </div>

        <div style="margin-top: 3rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1rem;">Post Vehicle</button>
            <a href="{{ route('home') }}" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1rem;">Cancel</a>
        </div>
    </form>
</div>
@endsection
