<?php

namespace App\Http\Controllers;

use App\Http\Requests\DaftarRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DaftarController extends Controller
{
    public function create(): View
    {
        return view('inihalamannya.daftar');
    }

    public function store(DaftarRequest $request): RedirectResponse
    {
        User::query()->create([
            'name' => $request->validated('nama'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Daftar berhasil. Silakan login.');
    }
}
