@extends('layouts.app')

@section('title', 'Dashboard Tugas — ' . config('app.name'))

@section('content')
    <h1 class="mb-2 text-2xl font-semibold">Dashboard tugas</h1>
    <p class="mb-6 text-sm text-zinc-600">Daftar tugas. Detail per tugas tersedia sebagai JSON di route <code class="rounded bg-zinc-100 px-1">show</code>.</p>

    <section class="mb-10 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-medium">Tambah tugas</h2>
        <form method="post" action="{{ route('tasks.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="mb-1 block text-sm font-medium text-zinc-700">Judul <span class="text-red-600">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title') }}"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-zinc-700">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-zinc-700">Status</label>
                <select id="status" name="status"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    @php $st = old('status', 'pending'); @endphp
                    <option value="pending" @selected($st === 'pending')>pending</option>
                    <option value="progress" @selected($st === 'progress')>progress</option>
                    <option value="done" @selected($st === 'done')>done</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                Simpan tugas
            </button>
        </form>
    </section>

    <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-medium">Daftar tugas</h2>
        @if (empty($tasks))
            <p class="text-sm text-zinc-600">Belum ada tugas.</p>
        @else
            <ul class="divide-y divide-zinc-100">
                @foreach ($tasks as $task)
                    <li class="flex flex-wrap items-start justify-between gap-3 py-4 first:pt-0">
                        <div>
                            <p class="font-medium text-zinc-900">{{ $task['title'] }}</p>
                            <p class="mt-1 text-sm text-zinc-600">{{ $task['description'] ?? '' }}</p>
                            <p class="mt-2 text-xs uppercase tracking-wide text-zinc-500">Status: {{ $task['status'] }}</p>
                        </div>
                        <a href="{{ route('tasks.show', $task['id']) }}" target="_blank" rel="noopener noreferrer"
                            class="shrink-0 rounded-md border border-zinc-300 px-3 py-1.5 text-xs font-medium text-zinc-800 hover:bg-zinc-50">
                            JSON (API)
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
