@extends('layouts.app')

@section('content')
<div style="margin-bottom: 2.5rem;">
    <h1 style="font-size: 2.5rem; color: var(--text);">Messages</h1>
    <p style="color: var(--text-light); font-size: 1.125rem;">Communicate with sellers and buyers.</p>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
    <div>
        <h3 style="margin-bottom: 1.5rem;">Received Messages</h3>
        @if($receivedMessages->isEmpty())
            <div class="card" style="padding: 2rem; color: var(--text-light); text-align: center;">No messages received.</div>
        @else
            @foreach($receivedMessages as $message)
                <div class="card" style="margin-bottom: 1rem; padding: 1.5rem;">
                    <p style="margin-bottom: 0.5rem;"><strong>From:</strong> {{ $message->sender->name }} ({{ $message->sender->phone ?: 'N/A' }})</p>
                    <p style="margin-bottom: 0.5rem; color: var(--text-light);"><strong>Re:</strong> {{ $message->vehicle->year }} {{ $message->vehicle->brand }} {{ $message->vehicle->model }}</p>
                    <div style="background-color: var(--bg); padding: 1rem; border-radius: 0.5rem; border-left: 4px solid var(--primary);">
                        {{ $message->content }}
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-light); margin-top: 1rem; text-align: right;">{{ $message->created_at->diffForHumans() }}</p>
                </div>
            @endforeach
        @endif
    </div>

    <div>
        <h3 style="margin-bottom: 1.5rem;">Sent Messages</h3>
        @if($sentMessages->isEmpty())
            <div class="card" style="padding: 2rem; color: var(--text-light); text-align: center;">No messages sent.</div>
        @else
            @foreach($sentMessages as $message)
                <div class="card" style="margin-bottom: 1rem; padding: 1.5rem;">
                    <p style="margin-bottom: 0.5rem;"><strong>To:</strong> {{ $message->receiver->name }} ({{ $message->receiver->phone ?: $message->receiver->email }})</p>
                    <p style="margin-bottom: 0.5rem; color: var(--text-light);"><strong>Re:</strong> {{ $message->vehicle->year }} {{ $message->vehicle->brand }} {{ $message->vehicle->model }}</p>
                    <div style="background-color: var(--bg); padding: 1rem; border-radius: 0.5rem; border-left: 4px solid var(--secondary);">
                        {{ $message->content }}
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-light); margin-top: 1rem; text-align: right;">{{ $message->created_at->diffForHumans() }}</p>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
