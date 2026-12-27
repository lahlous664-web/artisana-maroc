@if ($products->isNotEmpty())
  <div class="product-grid">
    @foreach ($products as $product)
      @include('partials.product-card', ['product' => $product])
    @endforeach
  </div>
@else
  <div class="empty">
    <div class="ic">{!! svg_icon('box', 40) !!}</div>
    <h3>{{ __('Aucune création') }}</h3>
    <p>{{ __('Essayez d\'élargir vos filtres.') }}</p>
  </div>
@endif