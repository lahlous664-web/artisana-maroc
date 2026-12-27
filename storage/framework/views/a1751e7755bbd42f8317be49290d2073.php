<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Artisana Maroc — L\'Art du Fait Main')); ?>
<?php ($activeNav = 'accueil'); ?>

<div class="container">
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow"><?php echo e(__('L\'Art du Fait Main')); ?></span>
      <h1><?php echo e(__('Découvrir l\'artisanat marocain authentique')); ?></h1>
      <p><?php echo e(__('Des créations uniques, façonnées à la main par des artisans passionnés, directement du Maroc jusqu\'à vous.')); ?></p>
      <form class="hero-search" action="<?php echo e(route('explorer')); ?>" method="get">
        <input class="input" type="search" name="q" aria-label="<?php echo e(__('Rechercher un produit ou une ville')); ?>" placeholder="<?php echo e(__('Rechercher un produit ou une ville…')); ?>" />
        <button class="btn btn-primary btn-lg" type="submit"><?php echo svg_icon('search'); ?> <?php echo e(__('Explorer')); ?></button>
      </form>
    </div>
    <div class="hero-media">
      <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1200&q=80" alt="<?php echo e(__('Poterie marocaine artisanale')); ?>" />
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <div>
        <h2><?php echo e(__('Explorez par catégorie')); ?></h2>
        <p><?php echo e(__('Trouvez l\'univers qui vous inspire.')); ?></p>
      </div>
      <a href="<?php echo e(route('explorer')); ?>" class="section-link"><?php echo e(__('Voir toutes les catégories')); ?> <?php echo svg_icon('arrow', 18); ?></a>
    </div>
    <div class="cat-grid">
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('partials.category-card', ['category' => $category], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <div>
        <h2><?php echo e(__('Sélection du moment')); ?></h2>
        <p><?php echo e(__('Les coups de cœur de nos clients ce mois-ci.')); ?></p>
      </div>
      <a href="<?php echo e(route('explorer')); ?>" class="section-link"><?php echo e(__('Tout voir')); ?> <?php echo svg_icon('arrow', 18); ?></a>
    </div>
    <?php echo $__env->make('partials.product-grid', ['products' => $featured], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </section>

  <section class="section">
    <div class="cta-card" style="max-width:none">
      <h3><?php echo e(__('Vous êtes artisan ? Faites vivre votre atelier.')); ?></h3>
      <p><?php echo e(__('Créez votre boutique en quelques minutes et vendez directement.')); ?></p>
      <a href="<?php echo e(route('register', ['role' => 'vendeur'])); ?>" class="btn btn-bordeaux"><?php echo svg_icon('store', 18); ?> <?php echo e(__('Présenter mon atelier')); ?></a>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/home.blade.php ENDPATH**/ ?>