<?php $__env->startSection('content'); ?>
<?php ($pageTitle = ($artisan->workshop_name ?: $artisan->full_name) . ' — Artisana Maroc'); ?>
<?php ($bannerColor = $artisan->theme_color ?: '#6B2D38'); ?>

<div class="profile-banner" <?php if(!$artisan->banner_url): ?> style="background:<?php echo e($bannerColor); ?>" <?php endif; ?>>
  <?php if($artisan->banner_url): ?>
    <img src="<?php echo e(product_image($artisan->banner_url, $artisan->workshop_name ?: $artisan->full_name)); ?>" alt="" />
  <?php endif; ?>
</div>
<div class="container">
  <div class="profile-head">
    <img class="profile-avatar" src="<?php echo e(product_image($artisan->avatar_url, $artisan->full_name)); ?>" alt="" />
    <div class="profile-title" style="padding-bottom:8px">
      <h1><?php echo e($artisan->workshop_name ? $artisan->workshop_name . ' — ' . $artisan->full_name : $artisan->full_name); ?></h1>
      <div class="spec"><?php echo e($artisan->specialty ?: __('Artisanat marocain')); ?> · <?php echo e(translate_option('cities', $artisan->city)); ?>, <?php echo e(__('Maroc')); ?></div>
      <?php if($artisan->is_verified): ?>
        <span class="verified mt-1"><?php echo svg_icon('verified', 17); ?> <?php echo e(__('Profil vérifié')); ?></span>
      <?php endif; ?>
    </div>
  </div>

  <div class="profile-body">
    <div>
      <div class="card card-pad mb-3">
        <h2 style="font-size:1.4rem"><?php echo e(__('À propos de l\'atelier')); ?></h2>
        <p class="muted" style="margin:0"><?php echo nl2br(e($artisan->bio ?: __("Cet artisan n'a pas encore rédigé de description."))); ?></p>
      </div>

      <h2 style="font-size:1.5rem;margin-bottom:18px"><?php echo e(__('Mes créations')); ?> <span class="muted" style="font-size:1rem">(<?php echo e($products->count()); ?>)</span></h2>
      <?php echo $__env->make('partials.product-grid', ['products' => $products], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <aside class="card card-pad">
      <h3 style="font-size:1.2rem"><?php echo e(__('Coordonnées')); ?></h3>
      <ul class="info-list mt-2">
        <li><span class="ic"><?php echo svg_icon('user', 20); ?></span>
          <div><div class="k"><?php echo e(__('Artisan')); ?></div><div class="v"><?php echo e($artisan->full_name); ?></div></div></li>
        <li><span class="ic"><?php echo svg_icon('pin', 20); ?></span>
          <div><div class="k"><?php echo e(__('Ville')); ?></div><div class="v"><?php echo e(translate_option('cities', $artisan->city)); ?>, <?php echo e(__('Maroc')); ?></div></div></li>
        <li><span class="ic"><?php echo svg_icon('phone', 20); ?></span>
          <div><div class="k"><?php echo e(__('Téléphone')); ?></div><div class="v"><?php echo e($artisan->phone ?: '—'); ?></div></div></li>
        <li><span class="ic"><?php echo svg_icon('mail', 20); ?></span>
          <div><div class="k"><?php echo e(__('E-mail')); ?></div><div class="v"><?php echo e($artisan->email); ?></div></div></li>
      </ul>
      <a href="<?php echo e(route('explorer', ['q' => $artisan->city])); ?>" class="btn btn-primary btn-block mt-3"><?php echo svg_icon('search', 18); ?> <?php echo e(__('Voir les créations de la ville')); ?></a>
    </aside>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/artisan.blade.php ENDPATH**/ ?>