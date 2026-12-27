<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Créer un compte — Artisana Maroc')); ?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
    <h2><?php echo e(__('Créer votre compte')); ?></h2>
    <p class="sub"><?php echo e(__('Rejoignez l\'art du fait main')); ?></p>

    <?php if($errors->any()): ?>
      <div class="toast error" style="position:static;animation:none;margin-bottom:16px"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <div class="role-toggle" id="role-toggle" role="tablist" aria-label="<?php echo e(__('Type de compte')); ?>">
      <button type="button" data-role="client" class="<?php echo e(($role ?? 'client') !== 'vendeur' ? 'active' : ''); ?>"><?php echo svg_icon('user', 22); ?><?php echo e(__('Client')); ?><small><?php echo e(__('Découvrir les créations')); ?></small></button>
      <button type="button" data-role="vendeur" class="<?php echo e(($role ?? 'client') === 'vendeur' ? 'active' : ''); ?>"><?php echo svg_icon('store', 22); ?><?php echo e(__('Vendeur')); ?><small><?php echo e(__('Présenter mon atelier')); ?></small></button>
    </div>

    <form method="post" action="<?php echo e(url('/register')); ?>">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="role" id="role-input" value="<?php echo e($role ?? 'client'); ?>" />
      <div class="field"><label for="full_name"><?php echo e(__('Nom complet')); ?></label>
        <input class="input" id="full_name" name="full_name" required placeholder="<?php echo e(__('Votre nom')); ?>" value="<?php echo e(old('full_name')); ?>" /></div>
      <div class="field"><label for="email"><?php echo e(__('Adresse e-mail')); ?></label>
        <input class="input" id="email" name="email" type="email" required placeholder="<?php echo e(__('vous@exemple.com')); ?>" value="<?php echo e(old('email')); ?>" /></div>
      <div class="field"><label for="password"><?php echo e(__('Mot de passe')); ?></label>
        <input class="input" id="password" name="password" type="password" required minlength="8" placeholder="<?php echo e(__('8 caractères minimum')); ?>" /></div>
      <div class="field"><label for="password_confirmation"><?php echo e(__('Confirmer le mot de passe')); ?></label>
        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="<?php echo e(__('Répétez le mot de passe')); ?>" /></div>
      <div class="field"><label for="city"><?php echo e(__('Ville')); ?></label>
        <input class="input" id="city" name="city" placeholder="Fès" value="<?php echo e(old('city')); ?>" /></div>
      <button class="btn btn-primary btn-block btn-lg" type="submit"><?php echo e(__('Créer mon compte')); ?></button>
    </form>

    <p class="auth-alt"><?php echo e(__('Déjà inscrit ?')); ?> <a href="<?php echo e(route('login')); ?>"><?php echo e(__('Se connecter')); ?></a></p>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/auth/register.blade.php ENDPATH**/ ?>