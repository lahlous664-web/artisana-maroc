<?php
  $active = $active ?? 'dashboard';
  $items = [
    'dashboard'  => ['label' => __('Tableau de bord'),      'icon' => 'grid', 'route' => 'seller.dashboard'],
    'produits'   => ['label' => __('Mes produits'),         'icon' => 'box',  'route' => 'seller.products'],
    'ajouter'    => ['label' => __('Ajouter un produit'),   'icon' => 'plus', 'route' => 'seller.create'],
    'profil'     => ['label' => __('Mon profil'),           'icon' => 'user', 'route' => 'seller.profile'],
    'assistance' => ['label' => __('Centre d\'assistance'), 'icon' => 'help', 'route' => 'seller.help'],
  ];
?>
<aside class="seller-side">
  <div class="side-title"><?php echo e(__('Espace vendeur')); ?></div>
  <nav class="seller-nav" aria-label="<?php echo e(__('Navigation vendeur')); ?>">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route($it['route'])); ?>" class="<?php echo e($active === $key ? 'active' : ''); ?>"><?php echo svg_icon($it['icon'], 19); ?> <?php echo e($it['label']); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </nav>
  <div class="seller-side-foot">
    <?php echo $__env->make('partials.lang-switcher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </div>
</aside><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/seller-nav.blade.php ENDPATH**/ ?>