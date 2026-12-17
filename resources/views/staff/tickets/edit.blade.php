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
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-stone-900">Edit Tiket</h1>
            <p class="mt-1 text-sm leading-6 text-stone-700">
                Perbarui judul, prioritas, atau deskripsi selama tiket masih berstatus Open.
            </p>
        </div>

        <section class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm sm:p-6">
            <form
                method="POST"
                action="{{ route('staff.tickets.update', $ticket) }}"
                onsubmit="const btn = this.querySelector('[type=submit]'); if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }"
            >
                @csrf
                @method('PUT')
                @include('staff.tickets._form', [
                    'ticket' => $ticket,
                    'submitLabel' => 'Simpan Perubahan',
                    'cancelUrl' => route('staff.tickets.index'),
                ])
            </form>
        </section>
    </div>
@endsection
