@php
  $u = auth()->user();
  $activeNav = $activeNav ?? '';
@endphp
<header class="site-header">
  <div class="container navbar">
    <a href="{{ route('home') }}" class="brand" aria-label="Artisana Maroc, accueil">
      <span class="brand-mark">A</span>
      <span>Artisana <small>Maroc</small></span>
    </a>
    <nav class="nav-links" aria-label="{{ __('Navigation principale') }}">
      <a href="{{ route('home') }}" class="{{ $activeNav === 'accueil' ? 'active' : '' }}">{{ __('Accueil') }}</a>
      <a href="{{ route('explorer') }}" class="{{ $activeNav === 'explorer' ? 'active' : '' }}">{{ __('Explorer') }}</a>
      <a href="{{ route('explorer', ['artisans' => 1]) }}" class="{{ $activeNav === 'artisans' ? 'active' : '' }}">{{ __('Artisans') }}</a>
    </nav>
    <form class="nav-search" action="{{ route('explorer') }}" method="get" role="search">
      {!! svg_icon('search', 19) !!}
      <input type="search" name="q" aria-label="{{ __('Rechercher un produit ou une ville') }}" placeholder="{{ __('Rechercher un produit ou une ville') }}" />
      <button class="btn btn-primary btn-sm" type="submit">{{ __('Rechercher') }}</button>
    </form>
    <div class="nav-actions">
      @include('partials.lang-switcher')
      @if ($u)
        <a href="{{ $u->isVendeur() ? route('seller.dashboard') : route('client.account') }}" class="profile-pill {{ $u->isVendeur() ? 'seller' : '' }}">
          <span class="avatar">{{ initials($u->full_name) }}</span>{{ $u->isVendeur() ? __('Mon atelier') : __('Mon compte') }}
        </a>
        <form action="{{ route('logout') }}" method="post" class="logout-form">
          @csrf
          <button type="submit" class="btn btn-outline btn-sm logout-btn" title="{{ __('Se déconnecter') }}">
            {!! svg_icon('logout', 16) !!}<span class="logout-label">{{ __('Déconnexion') }}</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">{{ __('Se connecter') }}</a>
      @endif
      <button class="nav-toggle" id="nav-toggle" aria-label="{{ __('Ouvrir le menu') }}">
        {!! svg_icon('menu', 22) !!}
      </button>
    </div>
  </div>
  <nav class="container" id="mobile-nav" hidden aria-label="{{ __('Menu mobile') }}">
    <div class="nav-links" style="display:flex;flex-direction:column;padding:8px 0 16px;gap:2px">
      <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
      <a href="{{ route('explorer') }}">{{ __('Explorer') }}</a>
      <a href="{{ route('explorer', ['artisans' => 1]) }}">{{ __('Artisans') }}</a>
      @if ($u)
        <a href="{{ $u->isVendeur() ? route('seller.dashboard') : route('client.account') }}">{{ __('Mon espace') }}</a>
        <form action="{{ route('logout') }}" method="post" style="display:inline">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">{{ __('Déconnexion') }}</button>
        </form>
      @else
        <a href="{{ route('login') }}">{{ __('Se connecter') }}</a>
        <a href="{{ route('register') }}">{{ __('Créer un compte') }}</a>
      @endif
      @include('partials.lang-switcher')
    </div>
  </nav>
</header>