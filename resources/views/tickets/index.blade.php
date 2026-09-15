@extends('layouts.app')

@section('title', 'Book Tickets')

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <h1 style="margin-top:0;">Book Transportation</h1>
            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf
                <div class="form-group">
                    <label>Type</label>
                    <select name="ticket_type" class="form-control" required>
                        <option value="bus">Bus</option>
                        <option value="train">Train</option>
                        <option value="grab">Grab</option>
                    </select>
                </div>
                <div style="display:flex; gap:16px;">
                    <div class="form-group" style="flex:1;">
                        <label>From</label>
                        <input type="text" name="from" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>To</label>
                        <input type="text" name="to" class="form-control" required>
                    </div>
                </div>
                <div style="display:flex; gap:16px;">
                    <div class="form-group" style="flex:1;">
                        <label>Onward Date</label>
                        <input type="date" name="date" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Return Date (optional)</label>
                        <input type="date" name="return" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Passengers</label>
                    <input type="number" name="passengers" min="1" max="10" value="1" class="form-control" required>
                </div>
                @auth
                    <button type="submit" class="btn btn-gold btn-block">Book Now (RM {{ number_format(config('thriftshop.ticket_price_per_passenger'), 2) }}/passenger)</button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">Login to book</a>
                @endauth
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Recent Bookings</h2>
            @forelse ($bookings as $booking)
                <div style="padding:12px 0; border-bottom:1px solid #eee;">
                    <strong>{{ ucfirst($booking->ticket_type) }}</strong>: {{ $booking->from_location }} &rarr; {{ $booking->to_location }}
                    <div style="font-size:13px; color: var(--muted);">
                        {{ $booking->onward_date->format('d M Y') }} &middot; {{ $booking->passengers }} pax &middot; RM {{ number_format($booking->price, 2) }}
                        <span class="status-pill status-{{ $booking->status }}">{{ $booking->status }}</span>
                    </div>
                    <div style="font-size:12px; color: var(--muted);">Ref: {{ $booking->booking_reference }}</div>
                </div>
            @empty
                <p style="color: var(--muted);">No bookings yet.</p>
            @endforelse
        </div>
    </div>
@endsection
