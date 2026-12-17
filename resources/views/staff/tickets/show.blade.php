@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <a
                href="{{ route('staff.tickets.index') }}"
                class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-4 py-2 text-sm font-semibold text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
            >
                Kembali ke Daftar Tiket
            </a>
        </div>

        <article class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center gap-2">
                @include('staff.tickets._badges', ['ticket' => $ticket, 'part' => 'both'])
            </div>

            <h1 class="mt-4 break-words text-2xl font-semibold tracking-tight text-stone-900">
                {{ $ticket->title }}
            </h1>

            <dl class="mt-4 grid grid-cols-1 gap-3 border-y border-stone-200 py-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="font-medium text-stone-700">Tanggal Dibuat</dt>
                    <dd class="mt-0.5 text-stone-900">{{ $ticket->created_at->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-stone-700">Pembaruan Terakhir</dt>
                    <dd class="mt-0.5 text-stone-900">{{ $ticket->updated_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>

            <div class="mt-5">
                <h2 class="text-sm font-semibold text-stone-900">Deskripsi Kendala</h2>
                <p class="mt-2 whitespace-pre-line break-words text-base leading-7 text-stone-800">{{ $ticket->description }}</p>
            </div>

            @if ($ticket->isOpen())
                <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('staff.tickets.edit', $ticket) }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-md bg-stone-900 px-5 py-2 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                    >
                        Edit Tiket
                    </a>

                    <form
                        method="POST"
                        action="{{ route('staff.tickets.destroy', $ticket) }}"
                        onsubmit="return confirm('Hapus tiket ini? Tindakan ini tidak dapat dibatalkan.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-red-700 bg-white px-5 py-2 text-sm font-semibold text-red-800 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-800 sm:w-auto"
                        >
                            Hapus Tiket
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-6 rounded-md border border-stone-300 bg-stone-50 p-4 text-sm text-stone-800" role="note">
                    Tiket ini berstatus <strong>{{ $ticket->status->label() }}</strong> sehingga tidak dapat diedit atau dihapus lagi.
                </div>
            @endif
        </article>
    </div>
@endsection
