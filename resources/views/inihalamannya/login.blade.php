@extends('layouts.app')

@section('title', 'Login — ' . config('app.name'))

@section('content')
    <h1 class="mb-2 text-2xl font-semibold">Login</h1>
    <p class="mb-6 text-sm text-zinc-600">Masuk untuk membuka dashboard tugas.</p>

    <form method="post" action="{{ route('login.store') }}" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-zinc-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-zinc-700">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-md bg-zinc-900 py-2 text-sm font-medium text-white hover:bg-zinc-800">
            Masuk
        </button>
    </form>

    <p class="mt-4 rounded-md border border-zinc-200 bg-zinc-100 px-4 py-3 text-xs text-zinc-700">
        <strong class="font-medium">Demo:</strong> akses langsung ke dashboard bisa dengan menggunakan
        <code class="rounded bg-white px-1 py-0.5">?user=logged_in</code> pada URL (misalnya
        <a class="font-medium text-zinc-900 underline" href="{{ url('/tasks?user=logged_in') }}">/tasks?user=logged_in</a>).
    </p>

    <p class="mt-6 text-center text-sm text-zinc-600">
        Belum punya akun?
        <a href="{{ route('daftar') }}" class="font-medium text-zinc-900 underline">Daftar</a>
    </p>
@endsection
