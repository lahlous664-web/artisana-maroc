@extends('layouts.app')
@section('content')
@php($pageTitle = __('Modifier le produit — Espace vendeur'))

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'produits'])
  <div class="seller-main">
    <h1>{{ __('Modifier le produit') }}</h1>
    <p class="welcome-sub">{{ __('Mettez à jour votre création.') }}</p>

    @if ($errors->any())
      <div class="card card-pad mb-3" style="border-color:#E7C9CD;background:#FDF3F4">
        <ul style="margin:0;padding-left:18px;color:var(--danger)">
          @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
      </div>
    @endif

    <div class="dash-grid" style="grid-template-columns:1.6fr .9fr">
      <form class="card card-pad" method="post" action="{{ route('seller.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field"><label for="title">{{ __('Nom du produit') }}</label>
          <input class="input" id="title" name="title" required value="{{ old('title', $product->title) }}" /></div>

        <div class="form-grid-2">
          <div class="field"><label for="category_id">{{ __('Catégorie') }}</label>
            <select class="select" id="category_id" name="category_id" required>
              <option value="">{{ __('— Choisir —') }}</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>{{ translate_option('categories', $category->name) }}</option>
              @endforeach
            </select></div>
          <div class="field"><label for="price_mad">{{ __('Prix (MAD)') }}</label>
            <input class="input" id="price_mad" name="price_mad" type="number" min="0" step="1" required value="{{ old('price_mad', $product->price_mad) }}" /></div>
        </div>

        <div class="field"><label for="city">{{ __('Ville de fabrication') }}</label>
          <select class="select" id="city" name="city">
            @foreach ($cities as $city)
              <option {{ old('city', $product->city) === $city ? 'selected' : '' }} value="{{ $city }}">{{ translate_option('cities', $city) }}</option>
            @endforeach
          </select></div>

        <div class="field"><label for="description">{{ __('Description') }}</label>
          <textarea class="textarea" id="description" name="description" required>{{ old('description', $product->description) }}</textarea></div>

        <div class="field">
          <label>{{ __('Photos du produit') }} <span class="hint">{{ __('(JPG ou PNG · 4 Mo max. · jusqu\'à 8 nouvelles photos)') }}</span></label>

          @if ($product->images->isNotEmpty())
            <div class="muted mb-1" style="font-size:.85rem">{{ __('Photos actuelles — décochez la suppression pour retirer une photo.') }}</div>
            <div class="upload-preview mb-2" style="margin-bottom:16px">
              @foreach ($product->images as $image)
                <label class="thumb" style="position:relative;width:92px;height:92px;border-radius:10px;overflow:hidden;border:1px solid var(--border);display:block">
                  <img src="{{ product_image($image->path, $product->title) }}" alt="" style="width:100%;height:100%;object-fit:cover" />
                  <span style="position:absolute;top:4px;left:4px;background:rgba(0,0,0,.55);color:#fff;border-radius:6px;padding:2px 6px;font-size:.72rem;display:flex;align-items:center;gap:4px">
                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" checked title="{{ __('Supprimer cette photo') }}" style="width:14px;height:14px" />
                    {{ __('Supprimer') }}
                  </span>
                  @if ($loop->first)
                    <span style="position:absolute;bottom:4px;left:4px;background:var(--bordeaux);color:#fff;border-radius:6px;padding:1px 6px;font-size:.66rem;font-weight:700">{{ __('Principale') }}</span>
                  @endif
                </label>
              @endforeach
            </div>
          @endif

          <label class="dropzone" id="dropzone" for="image">
            <div class="ic">{!! svg_icon('upload', 30) !!}</div>
            <div><strong>{{ __('Ajouter') }}</strong> {{ __('des photos (JPG ou PNG · 4 Mo max.)') }}</div>
            <input type="file" id="image" name="images[]" accept="image/jpeg,image/png" multiple hidden />
          </label>
          <div class="file-name" id="file-name"></div>
          <div class="upload-preview" id="upload-preview"></div>
        </div>

        <div class="row">
          <button class="btn btn-primary btn-lg" type="submit">{!! svg_icon('check', 18) !!} {{ __('Enregistrer les modifications') }}</button>
          <a href="{{ route('seller.products') }}" class="btn btn-outline btn-lg">{{ __('Annuler') }}</a>
        </div>
      </form>

      <aside class="card card-pad">
        <h3 style="font-size:1.15rem">{{ __('Guide des photos') }}</h3>
        <ul class="guidelines mt-2">
          <li><span class="n">1</span><span>{{ __('Lumière naturelle, sans flash.') }}</span></li>
          <li><span class="n">2</span><span>{{ __('Fond neutre et épuré.') }}</span></li>
          <li><span class="n">3</span><span>{{ __('Montrer les détails et la texture.') }}</span></li>
        </ul>
      </aside>
    </div>
  </div>
</div>
@endsection