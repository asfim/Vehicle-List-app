<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Vehicle $vehicle)
    {
        $user = Auth::user();
        $favorite = $user->favorites()->where('vehicle_id', $vehicle->id)->first();

        if ($favorite) {
            $user->favorites()->detach($vehicle->id);
            return back()->with('success', 'Removed from favorites.');
        }
        else {
            $user->favorites()->attach($vehicle->id);
            return back()->with('success', 'Added to favorites.');
        }
    }

    public function index()
    {
        $favorites = Auth::user()->favorites()->with('images')->latest()->get();
        return view('favorites.index', compact('favorites'));
    }
}
