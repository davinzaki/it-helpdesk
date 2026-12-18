@php
    $selectedPriority = old('priority', isset($ticket) ? $ticket->priority->value : '');
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-md border border-red-700 bg-red-50 p-4 text-sm text-red-900" role="alert">
        <p class="font-medium">Periksa kembali data tiket yang dimasukkan.</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-medium text-stone-900">Judul Kendala</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $ticket->title ?? '') }}"
            placeholder="Contoh: Printer ruang administrasi tidak terhubung ke jaringan"
            required
            maxlength="255"
            aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
            @error('title') aria-describedby="title-error" @enderror
            class="mt-2 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 placeholder:text-stone-600 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900"
        />
        @error('title')
            <p id="title-error" class="mt-1.5 text-sm text-red-800">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="priority" class="block text-sm font-medium text-stone-900">Prioritas</label>
        <select
            id="priority"
            name="priority"
            required
            aria-invalid="{{ $errors->has('priority') ? 'true' : 'false' }}"
            @error('priority') aria-describedby="priority-error" @enderror
            class="mt-2 min-h-11 w-full rounded-md border border-stone-400 bg-white px-3 text-base text-stone-900 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900 sm:max-w-xs"
        >
            <option value="" disabled @selected($selectedPriority === '')>Pilih tingkat prioritas</option>
            @foreach ($priorities as $priority)
                <option value="{{ $priority->value }}" @selected($selectedPriority === $priority->value)>
                    {{ $priority->label() }}
                </option>
            @endforeach
        </select>
        @error('priority')
            <p id="priority-error" class="mt-1.5 text-sm text-red-800">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-stone-900">Deskripsi Kendala</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
            maxlength="5000"
            placeholder="Jelaskan kronologi kendala, perangkat yang terdampak, dan pesan error jika ada."
            aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
            @error('description') aria-describedby="description-error" @enderror
            class="mt-2 w-full rounded-md border border-stone-400 bg-white p-3 text-base leading-6 text-stone-900 placeholder:text-stone-600 focus:border-stone-900 focus:outline-none focus:ring-2 focus:ring-stone-900"
        >{{ old('description', $ticket->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" class="mt-1.5 text-sm text-red-800">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:items-center">
    <button
        type="submit"
        class="inline-flex min-h-11 items-center justify-center rounded-md bg-stone-900 px-5 py-2 text-sm font-semibold text-white hover:bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900 disabled:cursor-not-allowed disabled:opacity-70"
    >
        {{ $submitLabel }}
    </button>
    <a
        href="{{ $cancelUrl }}"
        class="inline-flex min-h-11 items-center justify-center rounded-md border border-stone-400 bg-white px-5 py-2 text-sm font-medium text-stone-800 hover:bg-stone-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900"
    >
        Batal
    </a>
</div>
