@extends('layouts.app')
@section('content')
@php($pageTitle = $product->title . ' — Artisana Maroc')
@php($activeNav = 'explorer')

<div class="container">
  <nav class="breadcrumb" aria-label="{{ __('Fil d\'Ariane') }}">
    <a href="{{ route('home') }}">{{ __('Accueil') }}</a><span class="sep">/</span>
    <a href="{{ route('explorer', ['cat' => $product->category->name ?? '']) }}">{{ translate_option('categories', $product->category->name ?? '') ?: __('Artisanat') }}</a><span class="sep">/</span>
    <span>{{ $product->title }}</span>
  </nav>

  <div class="pdp">
    <div class="pdp-media">
      <img class="main-img" id="pdp-main-img" src="{{ product_image($gallery[0] ?? null, $product->title) }}" alt="{{ $product->title }}" />
      @if (count($gallery) > 1)
        <div class="pdp-thumbs" id="pdp-thumbs">
          @foreach ($gallery as $i => $path)
            <button type="button" class="pdp-thumb {{ $i === 0 ? 'active' : '' }}" data-src="{{ product_image($path, $product->title) }}" aria-label="{{ __('Photo') }} {{ $i + 1 }}">
              <img src="{{ product_image($path, $product->title) }}" alt="" loading="lazy" />
            </button>
          @endforeach
        </div>
      @endif
    </div>

    <div class="pdp-info">
      <div class="pdp-badges">
        <span class="badge badge-bordeaux">{{ translate_option('categories', $product->category->name ?? '') ?: __('Artisanat') }}</span>
        <span class="badge badge-slate">{!! svg_icon('pin', 14) !!} {{ mb_strtoupper(translate_option('cities', $product->city ?? '')) }}</span>
      </div>
      <h1>{{ $product->title }}</h1>
      <div class="pdp-price">{{ money($product->price_mad) }}</div>
      <p class="pdp-desc">{{ nl2br(e($product->description)) }}</p>

      <div class="pdp-actions">
        <div class="contact-grid">
          <button class="contact-btn whatsapp" data-contact="whatsapp"
                  data-product="{{ $product->id }}"
                  data-phone="{{ $product->artisan->phone ?? '' }}">
            {!! svg_icon('whatsapp', 22) !!} WhatsApp
          </button>
          <button class="contact-btn phone" data-contact="telephone"
                  data-product="{{ $product->id }}"
                  data-phone="{{ $product->artisan->phone ?? '' }}">
            {!! svg_icon('phone', 22) !!} {{ __('Téléphone') }}
          </button>
          <button class="contact-btn email" data-contact="email"
                  data-product="{{ $product->id }}"
                  data-email="{{ $product->artisan->email ?? '' }}">
            {!! svg_icon('mail', 22) !!} {{ __('E-mail') }}
          </button>
        </div>

        @if ($product->artisan)
          <div class="card card-pad mt-2">
            <span class="pc-cat" style="display:block;margin-bottom:10px">{{ __('Proposé par') }}</span>
            <div class="seller-card">
              <img class="avatar" src="{{ product_image($product->artisan->avatar_url, $product->artisan->full_name) }}" alt="" />
              <div style="flex:1">
                <a href="{{ route('artisan.show', $product->artisan) }}" style="font-family:var(--serif);font-weight:700;font-size:1.15rem;color:var(--ink)">{{ $product->artisan->workshop_name ?: $product->artisan->full_name }}</a>
                <div class="muted" style="font-size:.9rem">{{ $product->artisan->specialty ?: __('Artisan') }}</div>
                @if ($product->artisan->is_verified)
                  <span class="verified">{!! svg_icon('verified', 16) !!} {{ __('Profil vérifié') }}</span>
                @endif
              </div>
            </div>
            <a href="{{ route('artisan.show', $product->artisan) }}" class="btn btn-outline btn-block mt-2">{{ __('Voir le profil de l\'atelier') }}</a>
          </div>
        @endif
      </div>
    </div>
  </div>

  @if ($related->isNotEmpty())
    <section class="section">
      <div class="section-head">
        <div><h2>{{ __('Vous aimerez aussi') }}</h2><p>{{ __('D\'autres créations dans la même catégorie.') }}</p></div>
        <a href="{{ route('explorer', ['cat' => $product->category->name ?? '']) }}" class="section-link">{{ __('Voir la catégorie') }} {!! svg_icon('arrow', 18) !!}</a>
      </div>
      @include('partials.product-grid', ['products' => $related])
    </section>
  @endif
</div>
@endsection