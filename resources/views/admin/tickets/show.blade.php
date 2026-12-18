@extends('layouts.app')

@section('content')
    @php
        $statusBadgeClasses = match ($ticket->status) {
            \App\Enums\TicketStatus::Open => 'border-amber-700/40 bg-amber-100 text-amber-950',
            \App\Enums\TicketStatus::InProgress => 'border-sky-700/40 bg-sky-100 text-sky-950',
            \App\Enums\TicketStatus::Closed => 'border-emerald-700/40 bg-emerald-100 text-emerald-950',
        };

        $priorityBadgeClasses = match ($ticket->priority) {
            \App\Enums\TicketPriority::High => 'border-red-700/40 bg-red-100 text-red-950',
            \App\Enums\TicketPriority::Medium => 'border-stone-400 bg-stone-200 text-stone-900',
            \App\Enums\TicketPriority::Low => 'border-stone-300 bg-stone-100 text-stone-800',
        };
    @endphp

    <div class="space-y-6">
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="inline-flex min-h-11 items-center text-sm font-medium text-stone-800 underline underline-offset-4 hover:text-stone-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                Kembali ke Semua Tiket
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-md border border-red-700 bg-red-50 p-4 text-sm text-red-900" role="alert">
                <p class="font-medium">Periksa kembali data yang dikirim.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <article class="rounded-lg border border-stone-300 bg-white p-5 sm:p-6 lg:col-span-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded border px-2.5 py-1 text-xs font-medium {{ $priorityBadgeClasses }}">
                        Prioritas: {{ $ticket->priority->label() }}
                    </span>
                    <span class="inline-flex items-center rounded border px-2.5 py-1 text-xs font-medium {{ $statusBadgeClasses }}">
                        Status: {{ $ticket->status->label() }}
                    </span>
                </div>

                <h1 class="mt-4 break-words text-2xl font-semibold tracking-tight text-stone-900">
                    {{ $ticket->title }}
                </h1>

                <dl class="mt-5 grid grid-cols-1 gap-4 border-y border-stone-200 py-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-stone-600">Pelapor</dt>
                        <dd class="mt-1 font-medium text-stone-900">{{ $ticket->user->name }}</dd>
                        <dd class="text-xs text-stone-700">{{ $ticket->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-600">Waktu Laporan</dt>
                        <dd class="mt-1 text-stone-900">Dibuat: {{ $ticket->created_at->format('d M Y, H:i') }}</dd>
                        <dd class="text-xs text-stone-700">Diperbarui: {{ $ticket->updated_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <h2 class="text-sm font-semibold text-stone-900">Deskripsi Kendala</h2>
                    <div class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-stone-800">{{ $ticket->description }}</div>
                </div>
            </article>

            <aside class="space-y-6">
                <section class="rounded-lg border border-stone-300 bg-white p-5">
                    <h2 class="text-base font-semibold text-stone-900">Perbarui Status Tiket</h2>
                    <p class="mt-1 text-xs leading-5 text-stone-700">
                        Pilih status terbaru sesuai progres penanganan tim IT.
                    </p>

                    <form method="POST" action="{{ route('admin.tickets.update-status', $ticket) }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="ticket-status" class="block text-sm font-medium text-stone-900">Status</label>
                            <select id="ticket-status" name="status" required class="mt-1.5 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-sm text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $ticket->status->value) === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-stone-900 px-4 text-sm font-semibold text-white transition-colors hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                            Simpan Status
                        </button>
                    </form>
                </section>

                <section class="rounded-lg border border-red-300 bg-white p-5">
                    <h2 class="text-base font-semibold text-red-900">Hapus Tiket</h2>
                    <p class="mt-1 text-xs leading-5 text-stone-700">
                        Tindakan ini menghapus tiket dari sistem secara permanen dan tidak dapat dibatalkan.
                    </p>

                    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini secara permanen?');" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-red-700 bg-red-50 px-4 text-sm font-semibold text-red-900 transition-colors hover:bg-red-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-800">
                            Hapus Tiket Permanen
                        </button>
                    </form>
                </section>
            </aside>
        </div>
    </div>
@endsection
