@extends('layouts.app')

@section('title', 'Daftar — ' . config('app.name'))

@section('content')
    <h1 class="mb-2 text-2xl font-semibold">Buat akun</h1>
    <p class="mb-6 text-sm text-zinc-600">Isi nama, email, dan password untuk mulai.</p>

    <form method="post" action="{{ route('daftar') }}" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label for="nama" class="mb-1 block text-sm font-medium text-zinc-700">Nama</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autocomplete="name"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
            @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-zinc-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-zinc-700">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-zinc-700">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
        </div>

        <button type="submit" class="w-full rounded-md bg-zinc-900 py-2 text-sm font-medium text-white hover:bg-zinc-800">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 underline">Login</a>
    </p>
@endsection
