@extends('layouts.app')
@section('content')
@php($pageTitle = __('Artisana Maroc — L\'Art du Fait Main'))
@php($activeNav = 'accueil')

<div class="container">
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow">{{ __('L\'Art du Fait Main') }}</span>
      <h1>{{ __('Découvrir l\'artisanat marocain authentique') }}</h1>
      <p>{{ __('Des créations uniques, façonnées à la main par des artisans passionnés, directement du Maroc jusqu\'à vous.') }}</p>
      <form class="hero-search" action="{{ route('explorer') }}" method="get">
        <input class="input" type="search" name="q" aria-label="{{ __('Rechercher un produit ou une ville') }}" placeholder="{{ __('Rechercher un produit ou une ville…') }}" />
        <button class="btn btn-primary btn-lg" type="submit">{!! svg_icon('search') !!} {{ __('Explorer') }}</button>
      </form>
    </div>
    <div class="hero-media">
      <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1200&q=80" alt="{{ __('Poterie marocaine artisanale') }}" />
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <div>
        <h2>{{ __('Explorez par catégorie') }}</h2>
        <p>{{ __('Trouvez l\'univers qui vous inspire.') }}</p>
      </div>
      <a href="{{ route('explorer') }}" class="section-link">{{ __('Voir toutes les catégories') }} {!! svg_icon('arrow', 18) !!}</a>
    </div>
    <div class="cat-grid">
      @foreach ($categories as $category)
        @include('partials.category-card', ['category' => $category])
      @endforeach
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <div>
        <h2>{{ __('Sélection du moment') }}</h2>
        <p>{{ __('Les coups de cœur de nos clients ce mois-ci.') }}</p>
      </div>
      <a href="{{ route('explorer') }}" class="section-link">{{ __('Tout voir') }} {!! svg_icon('arrow', 18) !!}</a>
    </div>
    @include('partials.product-grid', ['products' => $featured])
  </section>

  <section class="section">
    <div class="cta-card" style="max-width:none">
      <h3>{{ __('Vous êtes artisan ? Faites vivre votre atelier.') }}</h3>
      <p>{{ __('Créez votre boutique en quelques minutes et vendez directement.') }}</p>
      <a href="{{ route('register', ['role' => 'vendeur']) }}" class="btn btn-bordeaux">{!! svg_icon('store', 18) !!} {{ __('Présenter mon atelier') }}</a>
    </div>
  </section>
</div>
@endsection