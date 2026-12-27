<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    private const CITIES = ['Fès', 'Marrakech', 'Azilal', 'Tiznit', 'Meknès', 'Safi', 'Tétouan', 'Salé', 'Taroudant', 'Essaouira', 'Nador', 'Casablanca', 'Tanger'];

    public function home(): View
    {
        $categories = Category::orderBy('id')->get();

        $featured = Product::with('category')
            ->where('status', 'publié')
            ->latest('created_at')
            ->limit(4)
            ->get();

        return view('home', compact('categories', 'featured'));
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $cats = array_filter((array) $request->input('cat', []));
        $price = (int) $request->input('price', 2000);
        $ville = trim((string) $request->input('ville', ''));
        $artisansMode = $request->boolean('artisans');

        $categories = Category::orderBy('id')->get();

        $products = Product::with('category')
            ->where('status', 'publié')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%");
            }))
            ->when($cats, fn ($query) => $query->whereHas('category', fn ($c) => $c->whereIn('name', $cats)))
            ->when($price < 2000, fn ($query) => $query->where('price_mad', '<=', $price))
            ->when($ville !== '', fn ($query) => $query->where('city', $ville))
            ->latest('created_at')
            ->get();

        $artisans = $artisansMode
            ? User::where('role', 'vendeur')
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('full_name', 'like', "%{$q}%")
                      ->orWhere('workshop_name', 'like', "%{$q}%")
                      ->orWhere('specialty', 'like', "%{$q}%");
                }))
                ->when($ville !== '', fn ($query) => $query->where('city', $ville))
                ->latest('created_at')
                ->get()
            : collect();

        return view('explorer', [
            'products' => $products,
            'artisans' => $artisans,
            'categories' => $categories,
            'cities' => self::CITIES,
            'filters' => compact('q', 'cats', 'price', 'ville', 'artisansMode'),
        ]);
    }

    public function liveSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $rows = Product::with('category')
            ->where('status', 'publié')
            ->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%")
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            })
            ->latest('created_at')
            ->limit(6)
            ->get();

        $results = $rows->map(fn (Product $p) => [
            'title' => $p->title,
            'city' => $p->city,
            'url' => route('product.show', $p),
            'image' => product_image($p->image_url, $p->title),
        ])->values();

        return response()->json(['results' => $results]);
    }

    public function filter(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $cats = array_filter((array) $request->input('cat', []));
        $price = (int) $request->input('price', 2000);
        $ville = trim((string) $request->input('ville', ''));

        $products = Product::with('category')
            ->where('status', 'publié')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%");
            }))
            ->when($cats, fn ($query) => $query->whereHas('category', fn ($c) => $c->whereIn('name', $cats)))
            ->when($price < 2000, fn ($query) => $query->where('price_mad', '<=', $price))
            ->when($ville !== '', fn ($query) => $query->where('city', $ville))
            ->latest('created_at')
            ->get();

        $html = view('partials.product-grid', ['products' => $products])->render();

        return response()->json(['count' => $products->count(), 'html' => $html]);
    }
}