@extends('layouts.app')

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

        $statusBadgeClasses = fn (\App\Enums\TicketStatus $status): string => match ($status) {
            \App\Enums\TicketStatus::Open => 'border-amber-700/40 bg-amber-100 text-amber-950',
            \App\Enums\TicketStatus::InProgress => 'border-sky-700/40 bg-sky-100 text-sky-950',
            \App\Enums\TicketStatus::Closed => 'border-emerald-700/40 bg-emerald-100 text-emerald-950',
        };

        $priorityBadgeClasses = fn (\App\Enums\TicketPriority $priority): string => match ($priority) {
            \App\Enums\TicketPriority::High => 'border-red-700/40 bg-red-100 text-red-950',
            \App\Enums\TicketPriority::Medium => 'border-stone-400 bg-stone-200 text-stone-900',
            \App\Enums\TicketPriority::Low => 'border-stone-300 bg-stone-100 text-stone-800',
        };

        $ticketDetailUrl = function (\App\Models\Ticket $ticket) use ($isAdmin): string {
            if ($isAdmin) {
                return route('admin.tickets.show', $ticket);
            }

            return \Illuminate\Support\Facades\Route::has('staff.tickets.show')
                ? route('staff.tickets.show', $ticket)
                : route('staff.tickets.index');
        };
    @endphp

    <div class="space-y-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Dashboard</h1>
                <p class="mt-1 text-sm leading-6 text-stone-700">
                    @if ($isAdmin)
                        Ringkasan seluruh tiket laporan kendala IT dari semua karyawan.
                    @else
                        Ringkasan tiket laporan kendala IT milik Anda, {{ $user->name }}.
                    @endif
                </p>
            </div>

            @if ($isAdmin)
                <a href="{{ route('admin.tickets.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md bg-stone-900 px-4 text-sm font-semibold text-white transition-colors hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                    Kelola Semua Tiket
                </a>
            @else
                <a href="{{ route('staff.tickets.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md bg-stone-900 px-4 text-sm font-semibold text-white transition-colors hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                    Lihat Tiket Saya
                </a>
            @endif
        </header>

        <section aria-label="Ringkasan jumlah tiket">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-lg border border-stone-300 bg-white p-5">
                    <p class="text-sm font-medium text-stone-700">Total Tiket</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-stone-900" data-summary-count="total">{{ $summary['total'] }}</p>
                    <p class="mt-1 text-xs text-stone-600">
                        {{ $isAdmin ? 'Semua laporan tercatat' : 'Seluruh laporan Anda' }}
                    </p>
                </article>

                <article class="rounded-lg border border-stone-300 bg-white p-5">
                    <p class="text-sm font-medium text-stone-700">Open</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-amber-950" data-summary-count="open">{{ $summary['open'] }}</p>
                    <p class="mt-1 text-xs text-stone-600">Menunggu penanganan</p>
                </article>

                <article class="rounded-lg border border-stone-300 bg-white p-5">
                    <p class="text-sm font-medium text-stone-700">In Progress</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-sky-950" data-summary-count="in_progress">{{ $summary['in_progress'] }}</p>
                    <p class="mt-1 text-xs text-stone-600">Sedang ditangani tim IT</p>
                </article>

                <article class="rounded-lg border border-stone-300 bg-white p-5">
                    <p class="text-sm font-medium text-stone-700">Selesai (Closed)</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-emerald-950" data-summary-count="closed">{{ $summary['closed'] }}</p>
                    <p class="mt-1 text-xs text-stone-600">Kendala telah diselesaikan</p>
                </article>
            </div>
        </section>

        <section class="rounded-lg border border-stone-300 bg-white" aria-labelledby="recent-tickets-heading">
            <div class="flex flex-col gap-2 border-b border-stone-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="recent-tickets-heading" class="text-lg font-semibold text-stone-900">Tiket Terbaru</h2>
                    <p class="text-xs text-stone-600">Menampilkan maksimal 5 laporan terakhir.</p>
                </div>

                @if ($summary['total'] > 0)
                    <a href="{{ $isAdmin ? route('admin.tickets.index') : route('staff.tickets.index') }}" class="inline-flex min-h-11 items-center text-sm font-medium text-stone-900 underline underline-offset-4 hover:text-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                        Lihat selengkapnya
                    </a>
                @endif
            </div>

            @if ($summary['total'] === 0)
                <div class="px-5 py-10 text-center">
                    <p class="text-base font-medium text-stone-900">Belum ada tiket yang tercatat.</p>
                    <p class="mt-1 text-sm text-stone-700">
                        @if ($isAdmin)
                            Tiket yang dilaporkan karyawan akan muncul di sini secara otomatis.
                        @else
                            Anda belum membuat laporan kendala IT. Buka halaman Tiket Saya untuk melaporkan kendala baru.
                        @endif
                    </p>
                    <div class="mt-5">
                        <a href="{{ $isAdmin ? route('admin.tickets.index') : route('staff.tickets.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-4 text-sm font-medium text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                            {{ $isAdmin ? 'Buka Daftar Tiket' : 'Buka Halaman Tiket Saya' }}
                        </a>
                    </div>
                </div>
            @else
                <ul class="divide-y divide-stone-200">
                    @foreach ($recentTickets as $ticket)
                        <li class="px-5 py-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ $ticketDetailUrl($ticket) }}" class="inline-block max-w-full break-words text-sm font-semibold text-stone-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                        {{ $ticket->title }}
                                    </a>
                                    <p class="mt-1 text-xs text-stone-600">
                                        @if ($isAdmin)
                                            Pelapor: <span class="font-medium text-stone-800">{{ $ticket->user->name }}</span>,
                                        @endif
                                        dibuat {{ $ticket->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
                                    <span class="inline-flex items-center rounded border px-2.5 py-1 text-xs font-medium {{ $priorityBadgeClasses($ticket->priority) }}">
                                        Prioritas: {{ $ticket->priority->label() }}
                                    </span>
                                    <span class="inline-flex items-center rounded border px-2.5 py-1 text-xs font-medium {{ $statusBadgeClasses($ticket->status) }}">
                                        {{ $ticket->status->label() }}
                                    </span>
                                    <a href="{{ $ticketDetailUrl($ticket) }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 px-3 text-xs font-semibold text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
