@extends('layouts.guest')

@section('content')
    <div class="mt-8">
        <h1 class="text-2xl font-semibold tracking-tight">Daftar Akun Staff</h1>
        <p class="mt-2 text-sm leading-6 text-stone-700">Akun baru otomatis terdaftar sebagai Staff untuk melaporkan kendala teknis.</p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-md border border-red-700 bg-red-50 p-4 text-sm text-red-900" role="alert">
            <p class="font-medium">Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/register') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-stone-900">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-2 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 outline-none focus:border-stone-900 focus:ring-2 focus:ring-stone-900" />
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-stone-900">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 outline-none focus:border-stone-900 focus:ring-2 focus:ring-stone-900" />
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-stone-900">Kata sandi</label>
            <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                <input id="password" name="password" type="password" required autocomplete="new-password" class="min-h-11 min-w-0 flex-1 rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 outline-none focus:border-stone-900 focus:ring-2 focus:ring-stone-900" />
                <button type="button" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-controls="password" aria-pressed="false" data-password-toggle class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-stone-400 px-3 text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                    <svg data-password-icon="show" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="2.5" />
                    </svg>
                    <svg data-password-icon="hide" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m3 3 18 18" />
                        <path d="M10.6 6.3A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-3.1 3.7M6.3 6.8C3.8 8.4 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3.1-.5" />
                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-stone-900">Konfirmasi kata sandi</label>
            <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="min-h-11 min-w-0 flex-1 rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 outline-none focus:border-stone-900 focus:ring-2 focus:ring-stone-900" />
                <button type="button" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-controls="password_confirmation" aria-pressed="false" data-password-toggle class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-stone-400 px-3 text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                    <svg data-password-icon="show" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="2.5" />
                    </svg>
                    <svg data-password-icon="hide" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m3 3 18 18" />
                        <path d="M10.6 6.3A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a17.7 17.7 0 0 1-3.1 3.7M6.3 6.8C3.8 8.4 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3.1-.5" />
                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
        </div>
        <button type="submit" class="min-h-11 w-full rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            Buat Akun
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-700">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-stone-900 underline underline-offset-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-stone-900">Masuk</a>
    </p>
@endsection
