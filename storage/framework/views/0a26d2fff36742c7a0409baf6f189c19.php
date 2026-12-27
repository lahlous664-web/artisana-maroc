<?php if($products->isNotEmpty()): ?>
  <div class="product-grid">
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
<?php else: ?>
  <div class="empty">
    <div class="ic"><?php echo svg_icon('box', 40); ?></div>
    <h3><?php echo e(__('Aucune création')); ?></h3>
    <p><?php echo e(__('Essayez d\'élargir vos filtres.')); ?></p>
  </div>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/product-grid.blade.php ENDPATH**/ ?>