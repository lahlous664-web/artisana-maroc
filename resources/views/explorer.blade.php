@extends('layouts.app')
@section('content')
@php
  $q = $filters['q'];
  $cats = $filters['cats'];
  $price = $filters['price'];
  $ville = $filters['ville'];
  $artisansMode = $filters['artisansMode'];
  $pageTitle = __('Explorer les créations — Artisana Maroc');
  $activeNav = $artisansMode ? 'artisans' : 'explorer';
@endphp

<div class="container">
  <div class="breadcrumb">
    <a href="{{ route('home') }}">{{ __('Accueil') }}</a><span class="sep">/</span>
    <span>{{ $artisansMode ? __('Artisans') : __('Explorer') }}</span>
  </div>

  <div class="explorer-layout">
    <aside class="filters" id="filters">
      <div class="row between mb-2">
        <h3 class="mb-0">{{ __('Filtres') }}</h3>
        <a href="{{ route('explorer', $artisansMode ? ['artisans' => 1] : []) }}" class="btn btn-ghost btn-sm">{{ __('Réinitialiser') }}</a>
      </div>

      <form method="get" action="{{ route('explorer') }}" id="filter-form">
        @if ($artisansMode)
          <input type="hidden" name="artisans" value="1" />
        @endif

        <div class="filter-group">
          <label class="title" for="f-keyword">{{ __('Mot-clé') }}</label>
          <div class="input-icon">
            <span class="icon">{!! svg_icon('search', 18) !!}</span>
            <input class="input" id="f-keyword" name="q" type="search" placeholder="{{ __('Ex. tajine, Fès…') }}" value="{{ $q }}" />
          </div>
        </div>

        @unless ($artisansMode)
          <div class="filter-group">
            <span class="title">{{ __('Catégorie') }}</span>
            <div class="checklist" id="f-cats">
              @foreach ($categories as $category)
                <label>
                  <input type="checkbox" name="cat[]" value="{{ $category->name }}" {{ in_array($category->name, $cats, true) ? 'checked' : '' }} />
                  {{ translate_option('categories', $category->name) }}
                </label>
              @endforeach
            </div>
          </div>

          <div class="filter-group">
            <span class="title">{{ __('Prix') }}</span>
            <div class="range-wrap">
              <input type="range" id="f-price" name="price" min="0" max="2000" step="10" value="{{ $price }}" />
              <span class="range-val" id="f-price-val">{{ $price >= 2000 ? __('2000+ MAD') : number_format($price, 0, ',', ' ') . ' MAD' }}</span>
            </div>
          </div>
        @endunless

        <div class="filter-group">
          <label class="title" for="f-city">{{ __('Ville') }}</label>
          <select class="select" id="f-city" name="ville">
            <option value="">{{ __('Toutes les villes') }}</option>
            @foreach ($cities as $city)
              <option value="{{ $city }}" {{ $ville === $city ? 'selected' : '' }}>{{ translate_option('cities', $city) }}</option>
            @endforeach
          </select>
        </div>

        <button class="btn btn-primary btn-block" type="submit">{!! svg_icon('search', 18) !!} {{ __('Rechercher') }}</button>
      </form>
    </aside>

    <section>
      <div class="results-head">
        <p class="count" id="results-count">
          <strong>{{ $artisansMode ? $artisans->count() : $products->count() }}</strong>
          {{ $artisansMode ? __('ateliers trouvés') : __('créations trouvées') }}
        </p>
        <button class="btn btn-outline btn-sm mobile-filter-btn" id="mobile-filter-btn" type="button">{!! svg_icon('filter', 18) !!} {{ __('Filtres') }}</button>
      </div>

      <div id="results-grid">
        @if ($artisansMode)
          @if ($artisans->isNotEmpty())
            <div class="artisans-grid">
              @foreach ($artisans as $artisan)
                <a href="{{ route('artisan.show', $artisan) }}" class="artisan-tile">
                  <img class="at-banner" src="{{ product_image($artisan->banner_url ?: $artisan->avatar_url, $artisan->workshop_name ?: $artisan->full_name) }}" alt="" loading="lazy" />
                  <div class="at-body">
                    <img class="avatar" src="{{ product_image($artisan->avatar_url, $artisan->full_name) }}" alt="" loading="lazy" />
                    <div>
                      <div class="t">{{ $artisan->workshop_name ?: $artisan->full_name }}</div>
                      <div class="muted" style="font-size:.85rem">{{ $artisan->specialty ?: __('Artisan') }} · {{ translate_option('cities', $artisan->city) }}</div>
                    </div>
                  </div>
                </a>
              @endforeach
            </div>
          @else
            <div class="empty"><div class="ic">{!! svg_icon('store', 40) !!}</div><h3>{{ __('Aucun atelier') }}</h3><p>{{ __('Essayez d\'élargir vos filtres.') }}</p></div>
          @endif
        @else
          @include('partials.product-grid', ['products' => $products])
        @endif
      </div>
    </section>
  </div>
</div>
@endsection