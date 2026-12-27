<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
        <p><?php echo e(__('L\'art du fait main. La marketplace qui relie directement les artisans marocains aux clients.')); ?></p>
      </div>
      <div>
        <h4><?php echo e(__('Explorer')); ?></h4>
        <a href="<?php echo e(route('explorer')); ?>"><?php echo e(__('Toutes les créations')); ?></a>
        <a href="<?php echo e(route('explorer', ['cat' => 'Poterie'])); ?>"><?php echo e(translate_option('categories', 'Poterie')); ?></a>
        <a href="<?php echo e(route('explorer', ['cat' => 'Tapis et tissage'])); ?>"><?php echo e(translate_option('categories', 'Tapis et tissage')); ?></a>
        <a href="<?php echo e(route('explorer', ['cat' => 'Maroquinerie'])); ?>"><?php echo e(translate_option('categories', 'Maroquinerie')); ?></a>
        <a href="<?php echo e(route('explorer', ['cat' => 'Bijouterie'])); ?>"><?php echo e(translate_option('categories', 'Bijouterie')); ?></a>
      </div>
      <div>
        <h4><?php echo e(__('Artisans')); ?></h4>
        <a href="<?php echo e(route('explorer', ['artisans' => 1])); ?>"><?php echo e(__('Nos ateliers')); ?></a>
        <a href="<?php echo e(route('seller.dashboard')); ?>"><?php echo e(__('Espace vendeur')); ?></a>
        <a href="<?php echo e(route('seller.create')); ?>"><?php echo e(__('Vendre mes créations')); ?></a>
        <a href="<?php echo e(route('seller.help')); ?>"><?php echo e(__('Centre d\'assistance')); ?></a>
      </div>
      <div>
        <h4>Artisana</h4>
        <a href="<?php echo e(route('client.account')); ?>"><?php echo e(__('Mon compte')); ?></a>
        <a href="<?php echo e(route('login')); ?>"><?php echo e(__('Se connecter')); ?></a>
        <a href="<?php echo e(route('home')); ?>"><?php echo e(__('À propos')); ?></a>
        <a href="mailto:bonjour@artisana.ma"><?php echo e(__('Contact')); ?></a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?php echo e(date('Y')); ?> Artisana Maroc — <?php echo e(__('L\'Art du Fait Main. Tous droits réservés.')); ?></span>
      <span><?php echo e(__('Fait avec soin au Maroc')); ?> · <?php echo e(app()->getLocale() === 'ar' ? 'العربية (MAD)' : 'Français (MAD)'); ?></span>
    </div>
  </div>
</footer><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/partials/footer.blade.php ENDPATH**/ ?>