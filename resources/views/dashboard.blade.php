@extends('layouts.app')

@section('content')
    <section class="rounded-lg border border-stone-300 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Dashboard</h1>
        <p class="mt-2 text-sm leading-6 text-stone-700">
            Selamat datang, {{ auth()->user()->name }} ({{ auth()->user()->role->label() }}).
        </p>
        <p class="mt-4 rounded-md border border-stone-200 bg-stone-50 p-4 text-sm text-stone-700">
            Placeholder boilerplate: kartu ringkasan tiket (Total Tiket, Open, In Progress, Selesai) akan dikerjakan pada task Developer B sesuai panduan di <code>AGENTS.md</code>.
        </p>
    </section>
@endsection
