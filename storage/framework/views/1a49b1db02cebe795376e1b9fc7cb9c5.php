<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Centre d\'assistance — Espace vendeur')); ?>

<div class="seller-layout">
  <?php echo $__env->make('partials.seller-nav', ['active' => 'assistance'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="seller-main">
    <h1><?php echo e(__('Centre d\'assistance')); ?></h1>
    <p class="welcome-sub"><?php echo e(__('Les réponses aux questions les plus fréquentes.')); ?></p>

    <div class="card card-pad" style="max-width:780px">
      <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <details <?php echo e($i === 0 ? 'open' : ''); ?> style="padding:14px 0;border-bottom:1px solid var(--border)">
          <summary style="font-weight:600;cursor:pointer"><?php echo e($faq[0]); ?></summary>
          <p class="muted" style="margin:10px 0 0"><?php echo e($faq[1]); ?></p>
        </details>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="tip-card mt-3" style="max-width:780px">
      <h3><?php echo svg_icon('mail', 18); ?> <?php echo e(__('Besoin d\'aide supplémentaire ?')); ?></h3>
      <p style="margin:0;color:var(--ink-soft);font-size:.92rem"><?php echo __('Écrivez-nous à :a, nous répondons sous 24h.', ['a' => '<a href="mailto:bonjour@artisana.ma">bonjour@artisana.ma</a>']); ?></p>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/seller/help.blade.php ENDPATH**/ ?>