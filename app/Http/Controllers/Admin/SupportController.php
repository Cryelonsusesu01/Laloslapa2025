<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Faq;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function tickets()
    {
        $tickets = Ticket::with('user')->latest()->paginate(20);
        return view('admin.support.tickets', compact('tickets'));
    }

    public function showTicket(Ticket $ticket)
    {
        $ticket->load('replies.user', 'user');
        return view('admin.support.show', compact('ticket'));
    }

    public function updateTicketStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,closed,pending'
        ]);

        $ticket->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Ticket status updated successfully.');
    }

    public function replyTicket(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }

    public function chats()
    {
        $chats = Chat::with('messages')->latest()->paginate(20);
        return view('admin.support.chats', compact('chats'));
    }

    public function faqManagement()
    {
        $faqs = Faq::latest()->paginate(20);
        return view('admin.support.faq_management', compact('faqs'));
    }
}
