<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('status', 'active')->with('images')->latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['images', 'user']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'year' => 'required|integer',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'engine_capacity' => 'nullable',
            'fuel_type' => 'nullable',
            'milage' => 'nullable|integer',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $vehicle = Auth::user()->vehicles()->create([
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'price' => $request->price,
            'description' => $request->description,
            'engine_capacity' => $request->engine_capacity,
            'fuel_type' => $request->fuel_type,
            'milage' => $request->milage,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('vehicles', 'public');
                $vehicle->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle posted successfully.');
    }
}
