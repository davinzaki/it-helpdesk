@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Tiket Saya</h1>
                <p class="mt-1 text-sm leading-6 text-stone-700">
                    Daftar laporan kendala IT yang Anda kirimkan. Tiket berstatus Open masih dapat diubah atau dihapus.
                </p>
            </div>
            <div class="shrink-0">
                <a
                    href="{{ route('staff.tickets.create') }}"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-stone-900 px-5 py-2 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900 sm:w-auto"
                >
                    Buat Tiket
                </a>
            </div>
        </header>

        @if ($tickets->isEmpty())
            <section class="rounded-lg border border-stone-300 bg-white p-6 text-center shadow-sm sm:p-8">
                <h2 class="text-base font-semibold text-stone-900">Belum ada tiket yang dikirim</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-700">
                    Laporkan gangguan perangkat keras, jaringan, atau akun melalui formulir tiket agar tim IT dapat menindaklanjutinya.
                </p>
                <div class="mt-5">
                    <a
                        href="{{ route('staff.tickets.create') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-md bg-stone-900 px-5 py-2 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                    >
                        Buat Tiket Pertama
                    </a>
                </div>
            </section>
        @else
            <section aria-label="Daftar tiket saya">
                <div class="space-y-3 md:hidden">
                    @foreach ($tickets as $ticket)
                        <article class="rounded-lg border border-stone-300 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center gap-2">
                                @include('staff.tickets._badges', ['ticket' => $ticket, 'part' => 'both'])
                            </div>

                            <h2 class="mt-3 break-words text-base font-semibold text-stone-900">
                                <a
                                    href="{{ route('staff.tickets.show', $ticket) }}"
                                    class="underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                >
                                    {{ $ticket->title }}
                                </a>
                            </h2>

                            <p class="mt-1 text-xs text-stone-700">
                                Dibuat {{ $ticket->created_at->format('d M Y, H:i') }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <a
                                    href="{{ route('staff.tickets.show', $ticket) }}"
                                    class="inline-flex min-h-11 flex-1 items-center justify-center rounded-md border border-stone-400 bg-white px-4 text-sm font-medium text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                >
                                    Lihat Detail
                                </a>
                                @if ($ticket->isOpen())
                                    <a
                                        href="{{ route('staff.tickets.edit', $ticket) }}"
                                        class="inline-flex min-h-11 flex-1 items-center justify-center rounded-md border border-stone-400 bg-stone-50 px-4 text-sm font-medium text-stone-900 hover:bg-stone-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                    >
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="hidden overflow-hidden rounded-lg border border-stone-300 bg-white shadow-sm md:block">
                    <table class="w-full table-fixed border-collapse text-left text-sm">
                        <thead class="border-b border-stone-300 bg-stone-50 text-stone-800">
                            <tr>
                                <th scope="col" class="w-5/12 px-5 py-3.5 font-semibold">Judul Tiket</th>
                                <th scope="col" class="w-2/12 px-4 py-3.5 font-semibold">Prioritas</th>
                                <th scope="col" class="w-2/12 px-4 py-3.5 font-semibold">Status</th>
                                <th scope="col" class="w-2/12 px-4 py-3.5 font-semibold">Dibuat</th>
                                <th scope="col" class="w-3/12 px-5 py-3.5 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($tickets as $ticket)
                                <tr class="hover:bg-stone-50">
                                    <td class="px-5 py-4 align-middle">
                                        <a
                                            href="{{ route('staff.tickets.show', $ticket) }}"
                                            class="block break-words font-medium text-stone-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                        >
                                            {{ $ticket->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 align-middle">
                                        @include('staff.tickets._badges', ['ticket' => $ticket, 'part' => 'priority'])
                                    </td>
                                    <td class="px-4 py-4 align-middle">
                                        @include('staff.tickets._badges', ['ticket' => $ticket, 'part' => 'status'])
                                    </td>
                                    <td class="px-4 py-4 align-middle text-stone-700">
                                        {{ $ticket->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-4 align-middle text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('staff.tickets.show', $ticket) }}"
                                                class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-3.5 text-sm font-medium text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                            >
                                                Detail
                                            </a>
                                            @if ($ticket->isOpen())
                                                <a
                                                    href="{{ route('staff.tickets.edit', $ticket) }}"
                                                    class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-stone-50 px-3.5 text-sm font-medium text-stone-900 hover:bg-stone-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
                                                >
                                                    Edit
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            @if ($tickets->hasPages())
                <nav aria-label="Navigasi halaman tiket" class="pt-2">
                    {{ $tickets->links() }}
                </nav>
            @endif
        @endif
    </div>
@endsection
