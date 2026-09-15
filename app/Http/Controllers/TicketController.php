<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $bookings = Auth::check()
            ? Auth::user()->tickets()->latest()->take(5)->get()
            : collect();

        return view('tickets.index', compact('bookings'));
    }

    public function store(TicketRequest $request): RedirectResponse
    {
        $passengers = $request->integer('passengers');
        $price = config('thriftshop.ticket_price_per_passenger') * $passengers;
        $reference = 'TKT'.now()->timestamp.random_int(1000, 9999);

        Ticket::create([
            'user_id' => Auth::id(),
            'ticket_type' => $request->string('ticket_type'),
            'from_location' => $request->string('from'),
            'to_location' => $request->string('to'),
            'onward_date' => $request->date('date'),
            'return_date' => $request->filled('return') ? $request->date('return') : null,
            'passengers' => $passengers,
            'price' => $price,
            'booking_reference' => $reference,
        ]);

        Log::info('Ticket booked', ['user_id' => Auth::id(), 'reference' => $reference]);

        return back()->with('status', "Ticket booked successfully! Your booking reference is: {$reference}");
    }
}
