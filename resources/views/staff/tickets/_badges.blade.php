@php
    use App\Enums\TicketPriority;
    use App\Enums\TicketStatus;

    $part = $part ?? 'both';

    $statusClasses = match ($ticket->status) {
        TicketStatus::Open => 'border-amber-700 bg-amber-50 text-amber-900',
        TicketStatus::InProgress => 'border-sky-700 bg-sky-50 text-sky-900',
        TicketStatus::Closed => 'border-emerald-700 bg-emerald-50 text-emerald-900',
    };

    $priorityClasses = match ($ticket->priority) {
        TicketPriority::High => 'border-red-700 bg-red-50 text-red-900',
        TicketPriority::Medium => 'border-stone-500 bg-stone-100 text-stone-900',
        TicketPriority::Low => 'border-stone-400 bg-white text-stone-800',
    };
@endphp

@if ($part === 'status' || $part === 'both')
    <span class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium {{ $statusClasses }}">
        {{ $ticket->status->label() }}
    </span>
@endif

@if ($part === 'priority' || $part === 'both')
    <span class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium {{ $priorityClasses }}">
        Prioritas: {{ $ticket->priority->label() }}
    </span>
@endif
