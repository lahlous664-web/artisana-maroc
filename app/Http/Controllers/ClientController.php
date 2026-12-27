<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClientController extends Controller
{
    private const FAVS = [
        'Poterie', 'Tapis et tissage', 'Maroquinerie', 'Zellige', 'Bijouterie', 'Décoration',
        'Menuiserie et sculpture sur bois', 'Dinanderie et cuivrerie', 'Broderie marocaine', 'Couture traditionnelle',
        'Menuiserie et travail du bois', 'Menuiserie aluminium', 'Ferronnerie et soudure',
    ];

    public function index(): View
    {
        $user = Auth::user();
        $categories = Category::orderBy('id')->pluck('name');

        return view('client.account', [
            'user' => $user,
            'categories' => $categories,
            'favorites' => $user->favoriteCategoryArray(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string'],
            'newsletter' => ['nullable'],
            'favorites' => ['nullable', 'array'],
            'favorites.*' => ['string'],
        ]);

        $favorites = array_values(array_intersect($data['favorites'] ?? [], self::FAVS));

        $user->update([
            'full_name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'],
            'city' => $data['city'] ?? null,
            'bio' => $data['bio'] ?? null,
            'newsletter_opt_in' => $request->boolean('newsletter'),
            'favorite_categories' => implode(',', $favorites),
        ]);

        return redirect()->route('client.account')->with('success', __('Profil mis à jour.'));
    }
}