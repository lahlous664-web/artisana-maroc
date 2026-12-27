<?php
  $u = auth()->user();
  $activeNav = $activeNav ?? '';
?>
<header class="site-header">
  <div class="container navbar">
    <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="Artisana Maroc, accueil">
      <span class="brand-mark">A</span>
      <span>Artisana <small>Maroc</small></span>
    </a>
    <nav class="nav-links" aria-label="<?php echo e(__('Navigation principale')); ?>">
      <a href="<?php echo e(route('home')); ?>" class="<?php echo e($activeNav === 'accueil' ? 'active' : ''); ?>"><?php echo e(__('Accueil')); ?></a>
      <a href="<?php echo e(route('explorer')); ?>" class="<?php echo e($activeNav === 'explorer' ? 'active' : ''); ?>"><?php echo e(__('Explorer')); ?></a>
      <a href="<?php echo e(route('explorer', ['artisans' => 1])); ?>" class="<?php echo e($activeNav === 'artisans' ? 'active' : ''); ?>"><?php echo e(__('Artisans')); ?></a>
    </nav>
    <form class="nav-search" action="<?php echo e(route('explorer')); ?>" method="get" role="search">
      <?php echo svg_icon('search', 19); ?>

      <input type="search" name="q" aria-label="<?php echo e(__('Rechercher un produit ou une ville')); ?>" placeholder="<?php echo e(__('Rechercher un produit ou une ville')); ?>" />
      <button class="btn btn-primary btn-sm" type="submit"><?php echo e(__('Rechercher')); ?></button>
    </form>
    <div class="nav-actions">
      <?php echo $__env->make('partials.lang-switcher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php if($u): ?>
        <a href="<?php echo e($u->isVendeur() ? route('seller.dashboard') : route('client.account')); ?>" class="profile-pill <?php echo e($u->isVendeur() ? 'seller' : ''); ?>">
          <span class="avatar"><?php echo e(initials($u->full_name)); ?></span><?php echo e($u->isVendeur() ? __('Mon atelier') : __('Mon compte')); ?>

        </a>
        <form action="<?php echo e(route('logout')); ?>" method="post" class="logout-form">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn btn-outline btn-sm logout-btn" title="<?php echo e(__('Se déconnecter')); ?>">
            <?php echo svg_icon('logout', 16); ?><span class="logout-label"><?php echo e(__('Déconnexion')); ?></span>
          </button>
        </form>
      <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-sm"><?php echo e(__('Se connecter')); ?></a>
      <?php endif; ?>
      <button class="nav-toggle" id="nav-toggle" aria-label="<?php echo e(__('Ouvrir le menu')); ?>">
        <?php echo svg_icon('menu', 22); ?>

      </button>
    </div>
  </div>
  <nav class="container" id="mobile-nav" hidden aria-label="<?php echo e(__('Menu mobile')); ?>">
    <div class="nav-links" style="display:flex;flex-direction:column;padding:8px 0 16px;gap:2px">
      <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Accueil')); ?></a>
      <a href="<?php echo e(route('explorer')); ?>"><?php echo e(__('Explorer')); ?></a>
      <a href="<?php echo e(route('explorer', ['artisans' => 1])); ?>"><?php echo e(__('Artisans')); ?></a>
      <?php if($u): ?>
        <a href="<?php echo e($u->isVendeur() ? route('seller.dashboard') : route('client.account')); ?>"><?php echo e(__('Mon espace')); ?></a>
        <form action="<?php echo e(route('logout')); ?>" method="post" style="display:inline">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn btn-ghost btn-sm"><?php echo e(__('Déconnexion')); ?></button>
        </form>
      <?php else: ?>
        <a href="<?php echo e(route('login')); ?>"><?php echo e(__('Se connecter')); ?></a>
        <a href="<?php echo e(route('register')); ?>"><?php echo e(__('Créer un compte')); ?></a>
      <?php endif; ?>
      <?php echo $__env->make('partials.lang-switcher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
  </nav>
</header><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/header.blade.php ENDPATH**/ ?>