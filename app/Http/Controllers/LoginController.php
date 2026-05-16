<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('inihalamannya.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $request->session()->put('simulasi_login', true);
        $request->session()->put('simulasi_nama', $user->nama);

        return redirect()->route('tasks.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['simulasi_login', 'simulasi_nama']);

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah logout. Sampai jumpa lagi!');
    }
}
