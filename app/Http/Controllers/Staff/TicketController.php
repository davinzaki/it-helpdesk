<?php

namespace App\Http\Controllers\Staff;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreTicketRequest;
use App\Http\Requests\Staff\UpdateTicketRequest;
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

        $tickets = $request->user()
            ->tickets()
            ->latest()
            ->paginate(10);

        return view('staff.tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        return view('staff.tickets.create', [
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        Gate::authorize('create', Ticket::class);

        // Staff cannot assign initial status; new tickets always start Open.
        $ticket = $request->user()->tickets()->create([
            ...$request->validated(),
            'status' => TicketStatus::Open,
        ]);

        return redirect()
            ->route('staff.tickets.show', $ticket)
            ->with('status', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        return view('staff.tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        return view('staff.tickets.edit', [
            'ticket' => $ticket,
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('update', $ticket);

        $ticket->update($request->validated());

        return redirect()
            ->route('staff.tickets.show', $ticket)
            ->with('status', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('delete', $ticket);

        $ticket->delete();

        return redirect()
            ->route('staff.tickets.index')
            ->with('status', 'Tiket berhasil dihapus.');
    }
}
