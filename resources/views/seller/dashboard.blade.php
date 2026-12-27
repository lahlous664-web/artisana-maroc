@extends('layouts.app')
@section('content')
@php($pageTitle = __('Tableau de bord — Espace vendeur'))
@php($active = 'dashboard')

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'dashboard'])
  <div class="seller-main">
    <h1>{{ __('Bonjour') }}, {{ mb_strtoupper(mb_substr($user->full_name, 0, 1)) . mb_substr($user->full_name, 1) }}</h1>
    <p class="welcome-sub">{{ __('Voici l\'activité de votre atelier en un coup d\'œil.') }}</p>

    <div class="kpi-grid">
      @foreach ([
        ['ic' => 'box',   'bg' => 'rgba(92,35,46,.10)',  'col' => 'var(--bordeaux)', 'val' => $stats['products'], 'label' => __('Produits publiés')],
        ['ic' => 'eye',   'bg' => 'rgba(30,67,99,.10)',  'col' => 'var(--slate)',    'val' => $stats['views'],    'label' => __('Consultations')],
        ['ic' => 'users', 'bg' => 'rgba(180,128,42,.12)', 'col' => 'var(--warning)',  'val' => $stats['profile'],  'label' => __('Profil consulté')],
        ['ic' => 'phone', 'bg' => 'rgba(47,125,91,.12)',  'col' => 'var(--success)',  'val' => $stats['contacts'], 'label' => __('Contacts reçus')],
      ] as $k)
        <div class="kpi">
          <div class="kpi-ic" style="background:{{ $k['bg'] }};color:{{ $k['col'] }}">{!! svg_icon($k['ic'], 22) !!}</div>
          <div class="kpi-val">{{ $k['val'] }}</div>
          <div class="kpi-label">{{ $k['label'] }}</div>
        </div>
      @endforeach
    </div>

    <div class="dash-grid">
      <div>
        <div class="card card-pad mb-3">
          <div class="row between mb-2">
            <h3 style="margin:0;font-size:1.2rem">{{ __('Vos dernières créations') }}</h3>
            <a href="{{ route('seller.products') }}" class="section-link">{{ __('Tout voir') }} {!! svg_icon('arrow', 16) !!}</a>
          </div>
          @if ($products->isNotEmpty())
            <ul class="mini-list">
              @foreach ($products as $product)
                <li><a href="{{ route('product.show', $product) }}">
                  <img src="{{ product_image($product->image_url, $product->title) }}" alt="" />
                  <div><div class="t">{{ $product->title }}</div>
                  <div class="m">{{ translate_option('categories', $product->category->name ?? '') }} · {{ money($product->price_mad) }}</div></div>
                </a></li>
              @endforeach
            </ul>
          @else
            <div class="empty" style="padding:30px 10px"><h3>{{ __('Aucune création') }}</h3><p>{{ __('Ajoutez votre premier produit.') }}</p></div>
          @endif
        </div>

        <div class="card card-pad">
          <h3 style="font-size:1.2rem">{{ __('Complétion du profil') }}</h3>
          <div class="progress-wrap">
            <div class="progress"><span style="width:{{ $completion }}%"></span></div>
            <div class="progress-meta"><span>{{ $completion }}% {{ __('complété') }}</span><span>{{ $completion >= 100 ? __('Excellent !') : __('Encore un effort') }}</span></div>
          </div>
          <p class="muted mt-2" style="font-size:.9rem;margin-bottom:0">{{ __('Un profil complet inspire confiance et augmente vos contacts.') }}</p>
          <a href="{{ route('seller.profile') }}" class="btn btn-outline btn-sm mt-2">{{ __('Compléter mon profil') }}</a>
        </div>
      </div>

      <aside class="tip-card">
        <h3>{!! svg_icon('sparkle', 20) !!} {{ __('Conseils photo') }}</h3>
        <ul>
          <li>{{ __('Photographiez vos pièces à la lumière naturelle, près d\'une fenêtre.') }}</li>
          <li>{{ __('Utilisez un fond neutre et épuré.') }}</li>
          <li>{{ __('Montrez les détails : coutures, gravures, textures.') }}</li>
          <li>{{ __('Ajoutez 2 à 3 angles par produit.') }}</li>
        </ul>
      </aside>
    </div>
  </div>
</div>
@endsection