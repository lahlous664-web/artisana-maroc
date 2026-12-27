<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
        <p>{{ __('L\'art du fait main. La marketplace qui relie directement les artisans marocains aux clients.') }}</p>
      </div>
      <div>
        <h4>{{ __('Explorer') }}</h4>
        <a href="{{ route('explorer') }}">{{ __('Toutes les créations') }}</a>
        <a href="{{ route('explorer', ['cat' => 'Poterie']) }}">{{ translate_option('categories', 'Poterie') }}</a>
        <a href="{{ route('explorer', ['cat' => 'Tapis et tissage']) }}">{{ translate_option('categories', 'Tapis et tissage') }}</a>
        <a href="{{ route('explorer', ['cat' => 'Maroquinerie']) }}">{{ translate_option('categories', 'Maroquinerie') }}</a>
        <a href="{{ route('explorer', ['cat' => 'Bijouterie']) }}">{{ translate_option('categories', 'Bijouterie') }}</a>
      </div>
      <div>
        <h4>{{ __('Artisans') }}</h4>
        <a href="{{ route('explorer', ['artisans' => 1]) }}">{{ __('Nos ateliers') }}</a>
        <a href="{{ route('seller.dashboard') }}">{{ __('Espace vendeur') }}</a>
        <a href="{{ route('seller.create') }}">{{ __('Vendre mes créations') }}</a>
        <a href="{{ route('seller.help') }}">{{ __('Centre d\'assistance') }}</a>
      </div>
      <div>
        <h4>Artisana</h4>
        <a href="{{ route('client.account') }}">{{ __('Mon compte') }}</a>
        <a href="{{ route('login') }}">{{ __('Se connecter') }}</a>
        <a href="{{ route('home') }}">{{ __('À propos') }}</a>
        <a href="mailto:bonjour@artisana.ma">{{ __('Contact') }}</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© {{ date('Y') }} Artisana Maroc — {{ __('L\'Art du Fait Main. Tous droits réservés.') }}</span>
      <span>{{ __('Fait avec soin au Maroc') }} · {{ app()->getLocale() === 'ar' ? 'العربية (MAD)' : 'Français (MAD)' }}</span>
    </div>
  </div>
</footer>