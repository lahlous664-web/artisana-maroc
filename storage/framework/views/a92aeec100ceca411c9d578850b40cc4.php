<a href="<?php echo e(route('explorer', ['cat' => $category->name])); ?>" class="cat-card">
  <img src="<?php echo e(product_image($category->image_url, $category->name)); ?>" alt="<?php echo e(translate_option('categories', $category->name)); ?>" loading="lazy" />
  <span class="cat-overlay"><strong><?php echo e(translate_option('categories', $category->name)); ?></strong></span>
</a><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/category-card.blade.php ENDPATH**/ ?>