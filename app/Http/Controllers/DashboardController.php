<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $ticketQuery = $user->isAdmin()
            ? Ticket::query()
            : $user->tickets()->getQuery();

        $openCount = (clone $ticketQuery)->where('status', TicketStatus::Open)->count();
        $inProgressCount = (clone $ticketQuery)->where('status', TicketStatus::InProgress)->count();
        $closedCount = (clone $ticketQuery)->where('status', TicketStatus::Closed)->count();

        $summary = [
            'total' => $openCount + $inProgressCount + $closedCount,
            'open' => $openCount,
            'in_progress' => $inProgressCount,
            'closed' => $closedCount,
        ];

        $recentTickets = (clone $ticketQuery)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'summary' => $summary,
            'recentTickets' => $recentTickets,
        ]);
    }
}
