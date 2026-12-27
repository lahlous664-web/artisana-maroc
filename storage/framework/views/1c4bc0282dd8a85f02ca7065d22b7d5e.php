<?php ($isAr = app()->getLocale() === 'ar'); ?>
<a href="<?php echo e(route('locale.switch', $isAr ? 'fr' : 'ar')); ?>" class="lang-switch" rel="nofollow"
   aria-label="<?php echo e($isAr ? 'Passer en français' : 'التبديل إلى العربية'); ?>"
   title="<?php echo e($isAr ? 'Français' : 'العربية'); ?>">
  <?php echo svg_icon('globe', 16); ?>

  <span><?php echo e($isAr ? 'Français' : 'العربية'); ?></span>
</a><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/lang-switcher.blade.php ENDPATH**/ ?>