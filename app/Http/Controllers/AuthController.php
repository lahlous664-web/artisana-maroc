<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        if (Auth::check()) {
            return redirect()->intended($this->homeFor(Auth::user()));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => __('E-mail ou mot de passe incorrect.')])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor(Auth::user()));
    }

    public function showRegister(): View
    {
        return view('auth.register', ['role' => request('role', 'client')]);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'city' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'in:client,vendeur'],
        ]);

        $user = User::create([
            'role' => $data['role'],
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'city' => $data['city'] ?? null,
            'workshop_name' => $data['role'] === 'vendeur' ? __('Mon Atelier') : null,
            'specialty' => $data['role'] === 'vendeur' ? __('Artisanat marocain') : null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->to($this->homeFor($user));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', __('Vous êtes déconnecté.'));
    }

    private function homeFor(User $user): string
    {
        return $user->isVendeur() ? route('seller.dashboard') : route('client.account');
    }
}