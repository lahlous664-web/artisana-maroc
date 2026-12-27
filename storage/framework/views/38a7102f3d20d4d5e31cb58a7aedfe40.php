<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Mes produits — Espace vendeur')); ?>

<div class="seller-layout">
  <?php echo $__env->make('partials.seller-nav', ['active' => 'produits'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="seller-main">
    <div class="row between wrap mb-2">
      <div>
        <h1 class="mb-0"><?php echo e(__('Mes produits')); ?></h1>
        <p class="welcome-sub mb-0" style="margin-top:6px"><?php echo e(__('Gérez vos créations publiées.')); ?></p>
      </div>
      <a href="<?php echo e(route('seller.create')); ?>" class="btn btn-primary"><?php echo svg_icon('plus', 18); ?> <?php echo e(__('Ajouter un produit')); ?></a>
    </div>

    <div class="toolbar">
      <form class="nav-search" method="get" action="<?php echo e(route('seller.products')); ?>">
        <?php if($cat !== ''): ?>
          <input type="hidden" name="cat" value="<?php echo e($cat); ?>" />
        <?php endif; ?>
        <span class="icon"><?php echo svg_icon('search', 18); ?></span>
        <input type="search" name="q" placeholder="<?php echo e(__('Rechercher un produit…')); ?>" value="<?php echo e($q); ?>" />
        <button class="btn btn-primary btn-sm" type="submit"><?php echo e(__('Rechercher')); ?></button>
      </form>
      <form method="get" action="<?php echo e(route('seller.products')); ?>">
        <?php if($q !== ''): ?>
          <input type="hidden" name="q" value="<?php echo e($q); ?>" />
        <?php endif; ?>
        <select class="select" name="cat" onchange="this.form.submit()" style="max-width:200px">
          <option value=""><?php echo e(__('Toutes les catégories')); ?></option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($category); ?>" <?php echo e($cat === $category ? 'selected' : ''); ?>><?php echo e(translate_option('categories', $category)); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </form>
    </div>

    <div class="table-card">
      <div class="table-scroll">
        <table class="data">
          <thead><tr><th><?php echo e(__('Produit')); ?></th><th><?php echo e(__('Catégorie')); ?></th><th><?php echo e(__('Prix')); ?></th><th><?php echo e(__('Statut')); ?></th><th><?php echo e(__('Actions')); ?></th></tr></thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><div class="prod-cell">
                  <img src="<?php echo e(product_image($product->image_url, $product->title)); ?>" alt="" />
                  <span><?php echo e($product->title); ?></span>
                </div></td>
                <td><?php echo e(translate_option('categories', $product->category->name ?? '—')); ?></td>
                <td><?php echo e(money($product->price_mad)); ?></td>
                <td><span class="badge <?php echo e($product->status === 'publié' ? 'badge-success' : 'badge-muted'); ?>"><?php echo e(translate_option('statuses', $product->status)); ?></span></td>
                <td><div class="row-actions">
                  <a href="<?php echo e(route('seller.edit', $product)); ?>" class="btn btn-outline btn-sm"><?php echo svg_icon('edit', 15); ?> <?php echo e(__('Modifier')); ?></a>
                  <form method="post" action="<?php echo e(route('seller.destroy', $product)); ?>"
                        onsubmit="return confirm('<?php echo e(__('Supprimer définitivement ce produit ?')); ?>')" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger btn-sm" type="submit"><?php echo svg_icon('trash', 15); ?> <?php echo e(__('Supprimer')); ?></button>
                  </form>
                </div></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="5"><div class="empty" style="padding:40px 10px"><h3><?php echo e(__('Aucun produit')); ?></h3><p><?php echo e(__('Ajoutez votre première création.')); ?></p></div></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if($products->hasPages()): ?>
        <div class="pagination"><?php echo e($products->links()); ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/seller/products.blade.php ENDPATH**/ ?>