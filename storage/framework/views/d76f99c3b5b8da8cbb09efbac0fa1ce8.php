<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Mot de passe oublié — Artisana Maroc')); ?>
<div class="auth-wrap"><div class="auth-card">
  <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
  <h2><?php echo e(__('Mot de passe oublié')); ?></h2>
  <p class="sub"><?php echo e(__('Entrez votre e-mail pour recevoir un code de réinitialisation.')); ?></p>
  <?php if($errors->any()): ?><div class="toast error" style="position:static;animation:none;margin-bottom:16px"><?php echo e($errors->first()); ?></div><?php endif; ?>
  <?php if(session('success')): ?><div class="toast success" style="position:static;animation:none;margin-bottom:16px"><?php echo e(session('success')); ?></div><?php endif; ?>
  <form method="post" action="<?php echo e(url('/forgot-password')); ?>">
    <?php echo csrf_field(); ?>
    <div class="field"><label for="email"><?php echo e(__('Adresse e-mail')); ?></label>
      <input class="input" id="email" name="email" type="email" required value="<?php echo e(old('email')); ?>" /></div>
    <button class="btn btn-primary btn-block btn-lg" type="submit"><?php echo e(__('Envoyer le code')); ?></button>
  </form>
  <p class="auth-alt" style="margin-top:16px"><a href="<?php echo e(route('login')); ?>"><?php echo e(__('Retour à la connexion')); ?></a></p>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>