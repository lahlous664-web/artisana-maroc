@php
  $href = route('product.show', $product);
  $cat = $product->category->name ?? 'Artisanat';
@endphp
<article class="product-card">
  <a href="{{ $href }}" class="pc-media" aria-label="{{ $product->title }}">
    <img src="{{ product_image($product->image_url, $product->title) }}" alt="{{ $product->title }}" loading="lazy" />
  </a>
  <div class="pc-body">
    <span class="pc-cat">{{ translate_option('categories', $cat) }}</span>
    <a href="{{ $href }}" class="pc-title">{{ $product->title }}</a>
    <span class="pc-meta">{!! svg_icon('pin', 14) !!} {{ translate_option('cities', $product->city) }}</span>
    <div class="pc-foot">
      <span class="pc-price">{{ money($product->price_mad) }}</span>
      <a href="{{ $href }}" class="btn btn-outline btn-sm">{{ __('Voir le produit') }}</a>
    </div>
  </div>
</article>