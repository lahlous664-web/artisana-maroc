<?php

namespace App\Http\Controllers;

use App\Models\ContactEvent;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(int $id): View
    {
        $product = Product::with(['category', 'artisan', 'images'])
            ->where('status', 'publié')
            ->findOrFail($id);

        $product->increment('views_count');

        $related = Product::with('category')
            ->where('status', 'publié')
            ->where('category_id', $product->category_id)
            ->where('id', '<>', $product->id)
            ->latest('created_at')
            ->limit(4)
            ->get();

        $gallery = $product->images->pluck('path')->all();
        if (empty($gallery) && $product->image_url) {
            $gallery = [$product->image_url];
        }

        return view('product', compact('product', 'related', 'gallery'));
    }

    public function storeContact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'contact_type' => ['required', 'in:whatsapp,telephone,email'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        ContactEvent::create([
            'product_id' => $product->id,
            'artisan_id' => $product->artisan_id,
            'client_id' => Auth::id(),
            'contact_type' => $data['contact_type'],
        ]);

        return response()->json(['ok' => true]);
    }
}