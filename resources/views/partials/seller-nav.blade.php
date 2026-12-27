@php
  $active = $active ?? 'dashboard';
  $items = [
    'dashboard'  => ['label' => __('Tableau de bord'),      'icon' => 'grid', 'route' => 'seller.dashboard'],
    'produits'   => ['label' => __('Mes produits'),         'icon' => 'box',  'route' => 'seller.products'],
    'ajouter'    => ['label' => __('Ajouter un produit'),   'icon' => 'plus', 'route' => 'seller.create'],
    'profil'     => ['label' => __('Mon profil'),           'icon' => 'user', 'route' => 'seller.profile'],
    'assistance' => ['label' => __('Centre d\'assistance'), 'icon' => 'help', 'route' => 'seller.help'],
  ];
@endphp
<aside class="seller-side">
  <div class="side-title">{{ __('Espace vendeur') }}</div>
  <nav class="seller-nav" aria-label="{{ __('Navigation vendeur') }}">
    @foreach ($items as $key => $it)
      <a href="{{ route($it['route']) }}" class="{{ $active === $key ? 'active' : '' }}">{!! svg_icon($it['icon'], 19) !!} {{ $it['label'] }}</a>
    @endforeach
  </nav>
  <div class="seller-side-foot">
    @include('partials.lang-switcher')
  </div>
</aside>