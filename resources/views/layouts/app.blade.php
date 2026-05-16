<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="text-lg font-semibold tracking-tight text-zinc-900">To-Do App AMCC</a>
            @if (session('simulasi_login'))
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-zinc-600">{{ session('simulasi_nama', 'Pengguna') }}</span>
                    <form action="{{ route('logout') }}" method="post" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-zinc-900 px-3 py-1.5 font-medium text-white hover:bg-zinc-800">
                            Logout
                        </button>
                    </form>
                </div>
            @endif
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
