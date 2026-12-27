@extends('layouts.app')
@section('content')
@php($pageTitle = __('Ajouter un produit — Espace vendeur'))

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'ajouter'])
  <div class="seller-main">
    <h1>{{ __('Ajouter un produit') }}</h1>
    <p class="welcome-sub">{{ __('Renseignez les informations de votre création.') }}</p>

    @if ($errors->any())
      <div class="card card-pad mb-3" style="border-color:#E7C9CD;background:#FDF3F4">
        <ul style="margin:0;padding-left:18px;color:var(--danger)">
          @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
      </div>
    @endif

    <div class="dash-grid" style="grid-template-columns:1.6fr .9fr">
      <form class="card card-pad" method="post" action="{{ route('seller.store') }}" enctype="multipart/form-data" id="product-form">
        @csrf

        <div class="field"><label for="title">{{ __('Nom du produit') }}</label>
          <input class="input" id="title" name="title" required placeholder="{{ __('Ex. Sac en cuir naturel') }}" value="{{ old('title') }}" /></div>

        <div class="form-grid-2">
          <div class="field"><label for="category_id">{{ __('Catégorie') }}</label>
            <select class="select" id="category_id" name="category_id" required>
              <option value="">{{ __('— Choisir —') }}</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>{{ translate_option('categories', $category->name) }}</option>
              @endforeach
            </select></div>
          <div class="field"><label for="price_mad">{{ __('Prix (MAD)') }}</label>
            <input class="input" id="price_mad" name="price_mad" type="number" min="0" step="1" required placeholder="650" value="{{ old('price_mad') }}" /></div>
        </div>

        <div class="field"><label for="city">{{ __('Ville de fabrication') }}</label>
          <select class="select" id="city" name="city">
            @foreach ($cities as $city)
              <option {{ old('city', 'Fès') === $city ? 'selected' : '' }} value="{{ $city }}">{{ translate_option('cities', $city) }}</option>
            @endforeach
          </select></div>

        <div class="field"><label for="description">{{ __('Description') }}</label>
          <textarea class="textarea" id="description" name="description" required placeholder="{{ __('Décrivez la matière, le savoir-faire, les dimensions…') }}">{{ old('description') }}</textarea></div>

        <div class="field">
          <label>{{ __('Photos du produit') }} <span class="hint">{{ __('(JPG ou PNG · 4 Mo max. · jusqu\'à 8 photos)') }}</span></label>
          <label class="dropzone" id="dropzone" for="image">
            <div class="ic">{!! svg_icon('upload', 30) !!}</div>
            <div><strong>{{ __('Cliquez') }}</strong> {{ __('pour importer ou glissez vos images ici') }}</div>
            <div class="hint" style="margin-top:6px">{{ __('La première photo sera l\'image principale.') }}</div>
            <input type="file" id="image" name="images[]" accept="image/jpeg,image/png" multiple hidden />
          </label>
          <div class="file-name" id="file-name"></div>
          <div class="upload-preview" id="upload-preview"></div>
        </div>

        <button class="btn btn-primary btn-lg btn-block" type="submit">{!! svg_icon('check', 18) !!} {{ __('Publier le produit') }}</button>
      </form>

      <aside class="card card-pad">
        <h3 style="font-size:1.15rem">{{ __('Guide des photos') }}</h3>
        <ul class="guidelines mt-2">
          <li><span class="n">1</span><span>{{ __('Lumière naturelle, sans flash.') }}</span></li>
          <li><span class="n">2</span><span>{{ __('Fond neutre et épuré.') }}</span></li>
          <li><span class="n">3</span><span>{{ __('Montrer les détails et la texture.') }}</span></li>
          <li><span class="n">4</span><span>{{ __('Une image nette et bien cadrée.') }}</span></li>
        </ul>
        <div class="tip-card mt-3" style="background:#F1F6FB;border-color:#DCE7F1">
          <div style="font-weight:700;color:var(--slate);margin-bottom:6px">{!! svg_icon('sparkle', 16) !!} {{ __('Astuce') }}</div>
          <div style="font-size:.88rem;color:var(--ink-soft)">{{ __('Les produits avec une belle photo reçoivent 2× plus de contacts.') }}</div>
        </div>
      </aside>
    </div>
  </div>
</div>
@endsection