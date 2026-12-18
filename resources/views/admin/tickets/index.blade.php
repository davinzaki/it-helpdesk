@extends('layouts.app')

@section('content')
    @php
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
    @endphp

    <div class="space-y-6">
        <header class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Semua Tiket</h1>
                <p class="mt-1 text-sm leading-6 text-stone-700">
                    Pantau seluruh laporan kendala IT, perbarui status penanganan, atau hapus tiket yang tidak diperlukan.
                </p>
            </div>
            <p class="text-sm font-medium text-stone-700">
                Menampilkan {{ $tickets->total() }} tiket
            </p>
        </header>

        @if ($errors->any())
            <div class="rounded-md border border-red-700 bg-red-50 p-4 text-sm text-red-900" role="alert">
                <p class="font-medium">Gagal memperbarui data tiket.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-lg border border-stone-300 bg-white p-4 sm:p-5" aria-label="Filter daftar tiket">
            <form method="GET" action="{{ route('admin.tickets.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-end">
                <div class="min-w-0 lg:w-52">
                    <label for="filter-status" class="block text-sm font-medium text-stone-900">Status</label>
                    <select id="filter-status" name="status" class="mt-1.5 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-sm text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($selectedStatus === $status)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 lg:w-52">
                    <label for="filter-priority" class="block text-sm font-medium text-stone-900">Prioritas</label>
                    <select id="filter-priority" name="priority" class="mt-1.5 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-sm text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900">
                        <option value="">Semua prioritas</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected($selectedPriority === $priority)>
                                {{ $priority->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-stone-900 px-4 text-sm font-semibold text-white transition-colors hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                        Terapkan Filter
                    </button>

                    @if ($hasActiveFilters)
                        <a href="{{ route('admin.tickets.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-4 text-sm font-medium text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        @if ($tickets->isEmpty())
            <section class="rounded-lg border border-stone-300 bg-white px-5 py-12 text-center">
                @if ($hasActiveFilters && $hasAnyTickets)
                    <p class="text-base font-semibold text-stone-900">Tidak ada tiket yang cocok dengan filter.</p>
                    <p class="mt-1 text-sm text-stone-700">Ubah pilihan status atau prioritas untuk melihat tiket lainnya.</p>
                    <div class="mt-5">
                        <a href="{{ route('admin.tickets.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-4 text-sm font-medium text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                            Reset Filter
                        </a>
                    </div>
                @else
                    <p class="text-base font-semibold text-stone-900">Belum ada tiket yang masuk.</p>
                    <p class="mt-1 text-sm text-stone-700">Laporan kendala dari karyawan akan tampil di daftar ini setelah dibuat.</p>
                @endif
            </section>
        @else
            {{-- Tampilan Mobile: daftar kartu agar bebas horizontal overflow --}}
            <div class="space-y-4 md:hidden">
                @foreach ($tickets as $ticket)
                    <article class="rounded-lg border border-stone-300 bg-white p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium {{ $priorityBadgeClasses($ticket->priority) }}">
                                Prioritas: {{ $ticket->priority->label() }}
                            </span>
                            <span class="inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium {{ $statusBadgeClasses($ticket->status) }}">
                                {{ $ticket->status->label() }}
                            </span>
                        </div>

                        <h2 class="mt-3 break-words text-base font-semibold text-stone-900">
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                {{ $ticket->title }}
                            </a>
                        </h2>

                        <p class="mt-1 text-xs text-stone-700">
                            Pelapor: <span class="font-medium text-stone-900">{{ $ticket->user->name }}</span>
                            ({{ $ticket->user->email }})
                        </p>
                        <p class="mt-0.5 text-xs text-stone-600">
                            Dibuat {{ $ticket->created_at->format('d M Y, H:i') }}
                        </p>

                        <form method="POST" action="{{ route('admin.tickets.update-status', $ticket) }}" class="mt-4 flex flex-col gap-2 border-t border-stone-200 pt-4">
                            @csrf
                            @method('PATCH')
                            <label for="mobile-status-{{ $ticket->id }}" class="text-xs font-medium text-stone-800">Ubah Status</label>
                            <div class="flex gap-2">
                                <select id="mobile-status-{{ $ticket->id }}" name="status" class="min-h-11 min-w-0 flex-1 rounded-md border border-stone-400 bg-white px-3 text-sm text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($ticket->status === $status)>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md bg-stone-900 px-4 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                    Simpan
                                </button>
                            </div>
                        </form>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-md border border-stone-400 bg-white px-3 text-sm font-medium text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                Detail
                            </a>
                            <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini secara permanen?');" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-red-700 bg-white px-3 text-sm font-medium text-red-800 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-800">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Tampilan Desktop: tabel terstruktur --}}
            <div class="hidden overflow-hidden rounded-lg border border-stone-300 bg-white md:block">
                <table class="w-full table-auto border-collapse text-left text-sm">
                    <thead class="border-b border-stone-300 bg-stone-50 text-xs font-semibold text-stone-800">
                        <tr>
                            <th scope="col" class="px-4 py-3.5">Tiket &amp; Pelapor</th>
                            <th scope="col" class="px-4 py-3.5">Prioritas</th>
                            <th scope="col" class="px-4 py-3.5">Status</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($tickets as $ticket)
                            <tr class="align-top hover:bg-stone-50/70">
                                <td class="px-4 py-4">
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="block break-words font-semibold text-stone-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                        {{ $ticket->title }}
                                    </a>
                                    <p class="mt-1 text-xs text-stone-700">
                                        {{ $ticket->user->name }} ({{ $ticket->user->email }})
                                    </p>
                                    <p class="mt-0.5 text-xs text-stone-600">
                                        {{ $ticket->created_at->format('d M Y, H:i') }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="inline-flex items-center rounded border px-2.5 py-1 text-xs font-medium {{ $priorityBadgeClasses($ticket->priority) }}">
                                        {{ $ticket->priority->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-col gap-2">
                                        <span class="inline-flex w-fit items-center rounded border px-2.5 py-1 text-xs font-medium {{ $statusBadgeClasses($ticket->status) }}">
                                            {{ $ticket->status->label() }}
                                        </span>
                                        <form method="POST" action="{{ route('admin.tickets.update-status', $ticket) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="status-{{ $ticket->id }}" class="sr-only">Ubah status tiket {{ $ticket->title }}</label>
                                            <select id="status-{{ $ticket->id }}" name="status" class="min-h-11 rounded-md border border-stone-400 bg-white px-2.5 text-xs text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900">
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status->value }}" @selected($ticket->status === $status)>
                                                        {{ $status->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-stone-900 px-3 text-xs font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                                Ubah
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-3 text-xs font-semibold text-stone-900 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                                            Detail
                                        </a>
                                        <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md border border-red-700 bg-white px-3 text-xs font-semibold text-red-800 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-800">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="pt-2">
                    {{ $tickets->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
