<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $receivedMessages = Auth::user()->receivedMessages()->with(['sender', 'vehicle'])->latest()->get();
        $sentMessages = Auth::user()->sentMessages()->with(['receiver', 'vehicle'])->latest()->get();

        return view('messages.index', compact('receivedMessages', 'sentMessages'));
    }

    public function store(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $vehicle->user_id,
            'vehicle_id' => $vehicle->id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Message sent successfully.');
    }
}
