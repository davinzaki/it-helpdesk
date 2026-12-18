<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTicketStatusRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Ticket::class);

        $selectedStatus = TicketStatus::tryFrom((string) $request->query('status', ''));
        $selectedPriority = TicketPriority::tryFrom((string) $request->query('priority', ''));

        $tickets = Ticket::query()
            ->with('user')
            ->when($selectedStatus !== null, fn ($query) => $query->where('status', $selectedStatus))
            ->when($selectedPriority !== null, fn ($query) => $query->where('priority', $selectedPriority))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
            'selectedStatus' => $selectedStatus,
            'selectedPriority' => $selectedPriority,
            'hasActiveFilters' => $selectedStatus !== null || $selectedPriority !== null,
            'hasAnyTickets' => Ticket::query()->exists(),
        ]);
    }

    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $ticket->load('user');

        return view('admin.tickets.show', [
            'ticket' => $ticket,
            'statuses' => TicketStatus::cases(),
        ]);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('updateStatus', $ticket);

        $status = TicketStatus::from($request->validated('status'));

        $ticket->update([
            'status' => $status,
        ]);

        return redirect()
            ->back()
            ->with('status', "Status tiket berhasil diperbarui menjadi {$status->label()}.");
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('delete', $ticket);

        $title = $ticket->title;
        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with('status', "Tiket \"{$title}\" berhasil dihapus.");
    }
}
