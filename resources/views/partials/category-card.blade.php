<a href="{{ route('explorer', ['cat' => $category->name]) }}" class="cat-card">
  <img src="{{ product_image($category->image_url, $category->name) }}" alt="{{ translate_option('categories', $category->name) }}" loading="lazy" />
  <span class="cat-overlay"><strong>{{ translate_option('categories', $category->name) }}</strong></span>
</a>