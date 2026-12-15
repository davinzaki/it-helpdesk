<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IT Helpdesk') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-stone-100 text-stone-900 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-stone-300 bg-white lg:flex lg:min-h-screen lg:w-64 lg:shrink-0 lg:flex-col lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-4 py-5 sm:px-6 lg:block lg:px-5 lg:py-7">
                <a href="{{ route('dashboard') }}" class="text-base font-semibold text-stone-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-stone-900">
                    {{ config('app.name', 'IT Helpdesk') }}
                </a>
                <span class="inline-flex items-center rounded border border-stone-300 bg-stone-100 px-2 py-0.5 text-xs font-medium text-stone-800 lg:mt-2">
                    {{ auth()->user()->role->label() }}
                </span>
            </div>

            <nav class="px-4 pb-4 sm:px-6 lg:flex-1 lg:px-3" aria-label="Navigasi utama">
                <div class="grid grid-cols-1 gap-1 lg:space-y-1">
                    <a href="{{ route('dashboard') }}" @class([
                        'inline-flex min-h-11 items-center justify-start gap-3 rounded-md border-l-2 px-3 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900',
                        'border-stone-900 bg-stone-100 text-stone-900' => request()->routeIs('dashboard'),
                        'border-transparent text-stone-700 hover:bg-stone-100 hover:text-stone-900' => ! request()->routeIs('dashboard'),
                    ]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        Dashboard
                    </a>

                    @if (auth()->user()->isStaff())
                        <a href="{{ route('staff.tickets.index') }}" @class([
                            'inline-flex min-h-11 items-center justify-start gap-3 rounded-md border-l-2 px-3 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900',
                            'border-stone-900 bg-stone-100 text-stone-900' => request()->routeIs('staff.tickets.*'),
                            'border-transparent text-stone-700 hover:bg-stone-100 hover:text-stone-900' => ! request()->routeIs('staff.tickets.*'),
                        ]) @if (request()->routeIs('staff.tickets.*')) aria-current="page" @endif>
                            Tiket Saya
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.tickets.index') }}" @class([
                            'inline-flex min-h-11 items-center justify-start gap-3 rounded-md border-l-2 px-3 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900',
                            'border-stone-900 bg-stone-100 text-stone-900' => request()->routeIs('admin.tickets.*'),
                            'border-transparent text-stone-700 hover:bg-stone-100 hover:text-stone-900' => ! request()->routeIs('admin.tickets.*'),
                        ]) @if (request()->routeIs('admin.tickets.*')) aria-current="page" @endif>
                            Semua Tiket
                        </a>
                    @endif
                </div>
            </nav>

            <div class="border-t border-stone-200 px-4 py-4 sm:px-6 lg:px-5">
                <p class="truncate text-sm font-medium text-stone-900">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-stone-600">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="min-h-11 w-full rounded-md border border-stone-400 px-4 text-sm font-medium text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
                @if (session('status'))
                    <div class="mb-6 rounded-md border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
