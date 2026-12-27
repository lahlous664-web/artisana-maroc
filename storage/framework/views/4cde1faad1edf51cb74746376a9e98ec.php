<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Tableau de bord — Espace vendeur')); ?>
<?php ($active = 'dashboard'); ?>

<div class="seller-layout">
  <?php echo $__env->make('partials.seller-nav', ['active' => 'dashboard'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="seller-main">
    <h1><?php echo e(__('Bonjour')); ?>, <?php echo e(mb_strtoupper(mb_substr($user->full_name, 0, 1)) . mb_substr($user->full_name, 1)); ?></h1>
    <p class="welcome-sub"><?php echo e(__('Voici l\'activité de votre atelier en un coup d\'œil.')); ?></p>

    <div class="kpi-grid">
      <?php $__currentLoopData = [
        ['ic' => 'box',   'bg' => 'rgba(92,35,46,.10)',  'col' => 'var(--bordeaux)', 'val' => $stats['products'], 'label' => __('Produits publiés')],
        ['ic' => 'eye',   'bg' => 'rgba(30,67,99,.10)',  'col' => 'var(--slate)',    'val' => $stats['views'],    'label' => __('Consultations')],
        ['ic' => 'users', 'bg' => 'rgba(180,128,42,.12)', 'col' => 'var(--warning)',  'val' => $stats['profile'],  'label' => __('Profil consulté')],
        ['ic' => 'phone', 'bg' => 'rgba(47,125,91,.12)',  'col' => 'var(--success)',  'val' => $stats['contacts'], 'label' => __('Contacts reçus')],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="kpi">
          <div class="kpi-ic" style="background:<?php echo e($k['bg']); ?>;color:<?php echo e($k['col']); ?>"><?php echo svg_icon($k['ic'], 22); ?></div>
          <div class="kpi-val"><?php echo e($k['val']); ?></div>
          <div class="kpi-label"><?php echo e($k['label']); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="dash-grid">
      <div>
        <div class="card card-pad mb-3">
          <div class="row between mb-2">
            <h3 style="margin:0;font-size:1.2rem"><?php echo e(__('Vos dernières créations')); ?></h3>
            <a href="<?php echo e(route('seller.products')); ?>" class="section-link"><?php echo e(__('Tout voir')); ?> <?php echo svg_icon('arrow', 16); ?></a>
          </div>
          <?php if($products->isNotEmpty()): ?>
            <ul class="mini-list">
              <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('product.show', $product)); ?>">
                  <img src="<?php echo e(product_image($product->image_url, $product->title)); ?>" alt="" />
                  <div><div class="t"><?php echo e($product->title); ?></div>
                  <div class="m"><?php echo e(translate_option('categories', $product->category->name ?? '')); ?> · <?php echo e(money($product->price_mad)); ?></div></div>
                </a></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          <?php else: ?>
            <div class="empty" style="padding:30px 10px"><h3><?php echo e(__('Aucune création')); ?></h3><p><?php echo e(__('Ajoutez votre premier produit.')); ?></p></div>
          <?php endif; ?>
        </div>

        <div class="card card-pad">
          <h3 style="font-size:1.2rem"><?php echo e(__('Complétion du profil')); ?></h3>
          <div class="progress-wrap">
            <div class="progress"><span style="width:<?php echo e($completion); ?>%"></span></div>
            <div class="progress-meta"><span><?php echo e($completion); ?>% <?php echo e(__('complété')); ?></span><span><?php echo e($completion >= 100 ? __('Excellent !') : __('Encore un effort')); ?></span></div>
          </div>
          <p class="muted mt-2" style="font-size:.9rem;margin-bottom:0"><?php echo e(__('Un profil complet inspire confiance et augmente vos contacts.')); ?></p>
          <a href="<?php echo e(route('seller.profile')); ?>" class="btn btn-outline btn-sm mt-2"><?php echo e(__('Compléter mon profil')); ?></a>
        </div>
      </div>

      <aside class="tip-card">
        <h3><?php echo svg_icon('sparkle', 20); ?> <?php echo e(__('Conseils photo')); ?></h3>
        <ul>
          <li><?php echo e(__('Photographiez vos pièces à la lumière naturelle, près d\'une fenêtre.')); ?></li>
          <li><?php echo e(__('Utilisez un fond neutre et épuré.')); ?></li>
          <li><?php echo e(__('Montrez les détails : coutures, gravures, textures.')); ?></li>
          <li><?php echo e(__('Ajoutez 2 à 3 angles par produit.')); ?></li>
        </ul>
      </aside>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/seller/dashboard.blade.php ENDPATH**/ ?>