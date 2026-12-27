<?php
  $href = route('product.show', $product);
  $cat = $product->category->name ?? 'Artisanat';
?>
<article class="product-card">
  <a href="<?php echo e($href); ?>" class="pc-media" aria-label="<?php echo e($product->title); ?>">
    <img src="<?php echo e(product_image($product->image_url, $product->title)); ?>" alt="<?php echo e($product->title); ?>" loading="lazy" />
  </a>
  <div class="pc-body">
    <span class="pc-cat"><?php echo e(translate_option('categories', $cat)); ?></span>
    <a href="<?php echo e($href); ?>" class="pc-title"><?php echo e($product->title); ?></a>
    <span class="pc-meta"><?php echo svg_icon('pin', 14); ?> <?php echo e(translate_option('cities', $product->city)); ?></span>
    <div class="pc-foot">
      <span class="pc-price"><?php echo e(money($product->price_mad)); ?></span>
      <a href="<?php echo e($href); ?>" class="btn btn-outline btn-sm"><?php echo e(__('Voir le produit')); ?></a>
    </div>
  </div>
</article><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/product-card.blade.php ENDPATH**/ ?>