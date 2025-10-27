<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $ticket = SupportTicket::create([
            'ticket_id' => SupportTicket::generateTicketId(),
            'user_id' => auth()->id() ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('home')->with('success', 'Your support ticket has been submitted. Ticket ID: ' . $ticket->ticket_id);
    }

    public function myTickets()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $tickets = SupportTicket::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('support.my-tickets', compact('tickets'));
    }
}
