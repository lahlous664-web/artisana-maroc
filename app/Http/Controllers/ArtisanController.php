<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ArtisanController extends Controller
{
    public function show(int $id): View
    {
        $artisan = User::where('role', 'vendeur')->findOrFail($id);

        $artisan->increment('profile_views');

        $products = $artisan->products()
            ->with('category')
            ->where('status', 'publié')
            ->latest('created_at')
            ->get();

        return view('artisan', compact('artisan', 'products'));
    }
}