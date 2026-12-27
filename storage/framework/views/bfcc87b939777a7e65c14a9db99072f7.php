<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Mon compte — Artisana Maroc')); ?>

<div class="container">
  <div class="account-head">
    <img class="avatar" src="<?php echo e(product_image($user->avatar_url, $user->full_name)); ?>" alt="" />
    <div>
      <h1><?php echo e($user->full_name); ?></h1>
      <p><?php echo e(__('Cliente depuis')); ?> <?php echo e(member_since($user->created_at)); ?></p>
    </div>
  </div>

  <form method="post" action="<?php echo e(route('client.update')); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <div class="account-grid">
      <div>
        <div class="card card-pad mb-3">
          <h3 style="font-size:1.25rem"><?php echo e(__('Informations personnelles')); ?></h3>
          <div class="form-grid-2">
            <div class="field"><label for="full_name"><?php echo e(__('Nom complet')); ?></label>
              <input class="input" id="full_name" name="full_name" value="<?php echo e($user->full_name); ?>" required /></div>
            <div class="field"><label for="phone"><?php echo e(__('Téléphone')); ?></label>
              <input class="input" id="phone" name="phone" value="<?php echo e($user->phone); ?>" /></div>
            <div class="field"><label for="email"><?php echo e(__('E-mail')); ?></label>
              <input class="input" id="email" name="email" type="email" value="<?php echo e($user->email); ?>" required /></div>
            <div class="field"><label for="city"><?php echo e(__('Ville')); ?></label>
              <input class="input" id="city" name="city" value="<?php echo e($user->city); ?>" /></div>
          </div>
          <div class="field mb-0"><label for="bio"><?php echo e(__('À propos')); ?></label>
            <textarea class="textarea" id="bio" name="bio" placeholder="<?php echo e(__('Quelques mots sur vous…')); ?>"><?php echo e($user->bio); ?></textarea></div>
        </div>

        <div class="card card-pad">
          <h3 style="font-size:1.25rem"><?php echo e(__('Mes préférences')); ?></h3>
          <div class="row between mt-2" style="padding-bottom:16px;border-bottom:1px dashed var(--border)">
            <div>
              <div style="font-weight:600"><?php echo e(__('Lettre d\'information')); ?></div>
              <div class="muted" style="font-size:.86rem"><?php echo e(__('Recevoir les nouveautés et les sélections d\'artisans.')); ?></div>
            </div>
            <label class="toggle">
              <input type="checkbox" name="newsletter" id="newsletter" <?php echo e($user->newsletter_opt_in ? 'checked' : ''); ?> />
              <span class="track"></span>
            </label>
          </div>
          <div class="mt-2">
            <div style="font-weight:600;margin-bottom:10px"><?php echo e(__('Catégories favorites')); ?></div>
            <div class="chips">
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="chip <?php echo e(in_array($category, $favorites, true) ? '' : 'off'); ?>" data-chip>
                  <input type="checkbox" name="favorites[]" value="<?php echo e($category); ?>" <?php echo e(in_array($category, $favorites, true) ? 'checked' : ''); ?> hidden />
                  <?php echo e(translate_option('categories', $category)); ?>

                </label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        </div>
      </div>

      <aside>
        <div class="cta-card">
          <h3><?php echo e(__('Prêt à trouver votre coup de cœur ?')); ?></h3>
          <p><?php echo e(__('Explorez des centaines de créations façonnées à la main.')); ?></p>
          <a href="<?php echo e(route('explorer')); ?>" class="btn btn-primary"><?php echo svg_icon('search', 18); ?> <?php echo e(__('Explorer les produits')); ?></a>
        </div>

        <div class="card card-pad mt-3">
          <button class="btn btn-primary btn-block" type="submit"><?php echo svg_icon('check', 18); ?> <?php echo e(__('Enregistrer les modifications')); ?></button>
          <a href="<?php echo e(route('logout')); ?>" class="btn btn-ghost btn-block mt-2"
             onclick="event.preventDefault();this.closest('div').querySelector('#logout-form').submit();">
            <?php echo e(__('Se déconnecter')); ?>

          </a>
          <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="post" style="display:none"><?php echo csrf_field(); ?></form>
        </div>
      </aside>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/client/account.blade.php ENDPATH**/ ?>