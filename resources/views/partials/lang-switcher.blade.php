@php($isAr = app()->getLocale() === 'ar')
<a href="{{ route('locale.switch', $isAr ? 'fr' : 'ar') }}" class="lang-switch" rel="nofollow"
   aria-label="{{ $isAr ? 'Passer en français' : 'التبديل إلى العربية' }}"
   title="{{ $isAr ? 'Français' : 'العربية' }}">
  {!! svg_icon('globe', 16) !!}
  <span>{{ $isAr ? 'Français' : 'العربية' }}</span>
</a>