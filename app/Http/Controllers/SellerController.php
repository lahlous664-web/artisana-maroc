<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SellerController extends Controller
{
    private const CITIES = ['Fès', 'Marrakech', 'Azilal', 'Tiznit', 'Meknès', 'Safi', 'Nador', 'Tétouan', 'Salé', 'Taroudant', 'Essaouira', 'Casablanca', 'Tanger'];

    public function dashboard(): View
    {
        $user = Auth::user();

        $products = $user->products()->with('category')->latest('created_at')->limit(5)->get();

        $stats = [
            'products' => $user->products()->where('status', 'publié')->count(),
            'views' => (int) $user->products()->sum('views_count'),
            'profile' => (int) $user->profile_views,
            'contacts' => $user->contactEvents()->count(),
        ];

        $fields = [$user->full_name, $user->phone, $user->city, $user->bio, $user->avatar_url, $user->banner_url, $user->workshop_name, $user->specialty];
        $filled = count(array_filter($fields, fn ($f) => $f !== null && trim((string) $f) !== ''));
        $completion = (int) round($filled / count($fields) * 100);
        if ($stats['products'] === 0) {
            $completion = min($completion, 75);
        }

        return view('seller.dashboard', compact('user', 'products', 'stats', 'completion'));
    }

    public function products(Request $request): View
    {
        $user = Auth::user();
        $q = trim((string) $request->input('q', ''));
        $cat = trim((string) $request->input('cat', ''));

        $query = $user->products()->with('category');
        if ($q !== '') {
            $query->where('title', 'like', "%{$q}%");
        }
        if ($cat !== '') {
            $query->whereHas('category', fn ($c) => $c->where('name', $cat));
        }

        $products = $query->latest('created_at')->paginate(5)->withQueryString();
        $categories = Category::orderBy('id')->pluck('name');

        return view('seller.products', compact('products', 'categories', 'q', 'cat'));
    }

    public function create(): View
    {
        return view('seller.create', [
            'categories' => Category::orderBy('id')->get(),
            'cities' => self::CITIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price_mad' => ['required', 'numeric', 'min:0'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpeg,png', 'max:4096'],
        ]);

        $paths = $this->storeUploadedImages($request);

        $product = Auth::user()->products()->create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'price_mad' => $data['price_mad'],
            'city' => $data['city'],
            'image_url' => $paths[0] ?? null,
            'status' => 'publié',
        ]);

        foreach ($paths as $i => $path) {
            $product->images()->create(['path' => $path, 'sort_order' => $i]);
        }

        return redirect()->route('seller.products')->with('success', __('Produit publié avec succès.'));
    }

    public function edit(int $id): View
    {
        $product = Auth::user()->products()->with('images')->findOrFail($id);

        // Backfill: give legacy single-image products a product_images row so it
        // can be previewed and deleted uniformly with newer multi-image products.
        if ($product->images->isEmpty() && $product->image_url) {
            $product->images()->create(['path' => $product->image_url, 'sort_order' => 0]);
            $product->load('images');
        }

        return view('seller.edit', [
            'product' => $product,
            'categories' => Category::orderBy('id')->get(),
            'cities' => self::CITIES,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Auth::user()->products()->with('images')->findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price_mad' => ['required', 'numeric', 'min:0'],
            'city' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpeg,png', 'max:4096'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
        ]);

        $product->fill([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'price_mad' => $data['price_mad'],
            'city' => $data['city'],
        ]);

        // Delete selected existing photos (only those belonging to this product).
        $deleteIds = $data['delete_images'] ?? [];
        if (!empty($deleteIds)) {
            $images = $product->images()->whereIn('id', $deleteIds)->get();
            foreach ($images as $image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        // Append newly uploaded photos.
        $newPaths = $this->storeUploadedImages($request);
        $maxOrder = (int) $product->images()->max('sort_order');
        foreach ($newPaths as $offset => $path) {
            $product->images()->create(['path' => $path, 'sort_order' => $maxOrder + $offset + 1]);
        }

        // Synchronise the main image with the first remaining photo.
        $paths = $product->images()->orderBy('sort_order')->orderBy('id')->pluck('path')->all();
        if (!empty($paths)) {
            $product->image_url = $paths[0];
        } elseif (!empty($deleteIds) || !empty($newPaths)) {
            // Every photo was removed — clear the main image so cards fall back
            // to the placeholder instead of pointing at a deleted file.
            $product->image_url = null;
        }

        $product->save();

        return redirect()->route('seller.products')->with('success', __('Produit mis à jour.'));
    }

    public function destroy(int $id): RedirectResponse
    {
        Auth::user()->products()->findOrFail($id)->delete();

        return redirect()->route('seller.products')->with('success', __('Produit supprimé.'));
    }

    public function profile(): View
    {
        return view('seller.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'workshop_name' => ['nullable', 'string', 'max:150'],
            'specialty' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'bio' => ['nullable', 'string'],
            'theme_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'banner' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_url && str_starts_with($user->avatar_url, 'avatars/')) {
                Storage::disk('public')->delete($user->avatar_url);
            }
            $data['avatar_url'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($user->banner_url && str_starts_with($user->banner_url, 'banners/')) {
                Storage::disk('public')->delete($user->banner_url);
            }
            $data['banner_url'] = $request->file('banner')->store('banners', 'public');
        }

        unset($data['avatar'], $data['banner']);

        $user->update($data);

        return redirect()->route('seller.profile')->with('success', __('Profil enregistré.'));
    }

    public function help(): View
    {
        $faqs = [
            [__('Comment publier un produit ?'), __('Rendez-vous dans « Ajouter un produit », renseignez le nom, la catégorie, le prix, la ville et la description, ajoutez une photo, puis cliquez sur « Publier le produit ».')],
            [__('Comment fonctionnent les contacts ?'), __("Lorsqu'un client clique sur WhatsApp, Téléphone ou E-mail depuis votre produit, un contact est enregistré et comptabilisé dans « Contacts reçus ».")],
            [__('Puis-je modifier un produit publié ?'), __('Oui. Dans « Mes produits », cliquez sur « Modifier » à la ligne du produit concerné.')],
            [__('Comment améliorer ma visibilité ?'), __('Complétez votre profil, ajoutez une photo de qualité et rédigez des descriptions détaillées.')],
            [__('Comment supprimer un produit ?'), __('Dans « Mes produits », cliquez sur « Supprimer » et confirmez.')],
        ];

        return view('seller.help', compact('faqs'));
    }

    /**
     * Store every uploaded file from the "images[]" input and return the
     * stored relative paths (e.g. ["products/xxx.jpg", ...]).
     *
     * @return array<int, string>
     */
    private function storeUploadedImages(Request $request): array
    {
        if (!$request->hasFile('images')) {
            return [];
        }

        $paths = [];
        foreach ($request->file('images') as $file) {
            if ($file && $file->isValid()) {
                $paths[] = $file->store('products', 'public');
            }
        }

        return $paths;
    }
}