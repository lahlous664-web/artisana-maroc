<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Connexion — Artisana Maroc')); ?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
    <h2><?php echo e(__('Bienvenue sur Artisana')); ?></h2>
    <p class="sub"><?php echo e(__('Connectez-vous à votre espace')); ?></p>

    <div class="role-toggle" id="role-toggle" role="tablist" aria-label="<?php echo e(__('Type de compte')); ?>">
      <button type="button" data-role="client" class="active" role="tab" aria-selected="true">
        <?php echo svg_icon('user', 22); ?><?php echo e(__('Client')); ?><small><?php echo e(__('Découvrir les créations')); ?></small>
      </button>
      <button type="button" data-role="vendeur" role="tab" aria-selected="false">
        <?php echo svg_icon('store', 22); ?><?php echo e(__('Vendeur')); ?><small><?php echo e(__('Présenter mon atelier')); ?></small>
      </button>
    </div>

    <?php if($errors->any()): ?>
      <div class="toast error" style="position:static;animation:none;margin-bottom:16px"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo e(url('/login')); ?>">
      <?php echo csrf_field(); ?>
      <div class="field">
        <label for="email"><?php echo e(__('Adresse e-mail')); ?></label>
        <div class="input-icon">
          <span class="icon"><?php echo svg_icon('mail', 18); ?></span>
          <input class="input" id="email" name="email" type="email" required placeholder="<?php echo e(__('vous@exemple.com')); ?>" autocomplete="email" value="<?php echo e(old('email')); ?>" />
        </div>
      </div>
      <div class="field">
        <label for="password"><?php echo e(__('Mot de passe')); ?></label>
        <div class="input-icon">
          <span class="icon"><?php echo svg_icon('box', 18); ?></span>
          <input class="input" id="password" name="password" type="password" required placeholder="••••••••" autocomplete="current-password" />
        </div>
      </div>
      <a href="<?php echo e(route('password.request')); ?>" class="auth-forgot"><?php echo e(__('Mot de passe oublié ?')); ?></a>
      <button class="btn btn-primary btn-block btn-lg" type="submit"><?php echo e(__('Se connecter')); ?></button>
    </form>

    <p class="auth-alt"><?php echo e(__('Pas encore de compte ?')); ?> <a href="<?php echo e(route('register')); ?>"><?php echo e(__('Créer un compte')); ?></a></p>

    <p class="auth-alt" style="font-size:.78rem;margin-top:14px">
      <?php echo e(__('Comptes de démo (mot de passe')); ?> <strong>demo1234</strong>) :
      <a href="#" data-demo="bouchra.mallouk@example.com"><?php echo e(__('cliente')); ?></a> ·
      <a href="#" data-demo="youssef.atelier@example.com"><?php echo e(__('vendeur')); ?></a>
    </p>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/auth/login.blade.php ENDPATH**/ ?>