<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Mon profil — Espace vendeur')); ?>

<div class="seller-layout">
  <?php echo $__env->make('partials.seller-nav', ['active' => 'profil'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="seller-main">
    <h1><?php echo e(__('Mon profil')); ?></h1>
    <p class="welcome-sub"><?php echo e(__('Ces informations apparaissent sur votre page publique.')); ?></p>

    <?php if($errors->any()): ?>
      <div class="card card-pad mb-3" style="border-color:#E7C9CD;background:#FDF3F4">
        <ul style="margin:0;padding-left:18px;color:var(--danger)">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>

    <form class="card card-pad" method="post" action="<?php echo e(route('seller.profile.update')); ?>" enctype="multipart/form-data" style="max-width:760px">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>

      <div class="row mb-3" style="align-items:flex-start;gap:20px;flex-wrap:wrap">
        <div>
          <img id="avatar-preview" src="<?php echo e(product_image($user->avatar_url, $user->full_name)); ?>" alt="" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid var(--border)" />
          <div class="field" style="margin-top:8px;margin-bottom:0">
            <label class="btn btn-outline btn-sm" for="avatar" style="display:inline-block;cursor:pointer"><?php echo svg_icon('upload', 15); ?> <?php echo e(__('Avatar')); ?></label>
            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" hidden />
          </div>
        </div>
        <div style="flex:1;min-width:220px">
          <label style="font-weight:600;font-size:.9rem;display:block;margin-bottom:7px"><?php echo e(__('Bannière de couverture')); ?></label>
          <div id="banner-preview" style="height:110px;border-radius:12px;overflow:hidden;border:1px solid var(--border);background:<?php echo e($user->theme_color ?: '#6B2D38'); ?>;background-size:cover;background-position:center">
            <?php if($user->banner_url): ?>
              <img src="<?php echo e(product_image($user->banner_url, $user->workshop_name ?: $user->full_name)); ?>" alt="" style="width:100%;height:100%;object-fit:cover" />
            <?php endif; ?>
          </div>
          <div class="row mt-1" style="gap:10px;flex-wrap:wrap">
            <label class="btn btn-outline btn-sm" for="banner" style="display:inline-block;cursor:pointer"><?php echo svg_icon('upload', 15); ?> <?php echo e(__('Bannière')); ?></label>
            <input type="file" id="banner" name="banner" accept="image/jpeg,image/png,image/webp" hidden />
            <label class="row" style="gap:8px;align-items:center;font-size:.85rem;color:var(--ink-soft)">
              <?php echo e(__('Couleur')); ?>

              <input type="color" id="theme_color" name="theme_color" value="<?php echo e($user->theme_color ?: '#6B2D38'); ?>" style="width:44px;height:32px;border:1px solid var(--border-strong);border-radius:8px;background:var(--white);cursor:pointer" />
            </label>
          </div>
        </div>
      </div>

      <div class="field"><label for="workshop_name"><?php echo e(__('Nom de l\'atelier')); ?></label>
        <input class="input" id="workshop_name" name="workshop_name" placeholder="<?php echo e(__('Atelier de cuir — Youssef')); ?>" value="<?php echo e(old('workshop_name', $user->workshop_name)); ?>" /></div>

      <div class="form-grid-2">
        <div class="field"><label for="specialty"><?php echo e(__('Spécialité')); ?></label>
          <input class="input" id="specialty" name="specialty" placeholder="<?php echo e(__('Maroquinerie artisanale')); ?>" value="<?php echo e(old('specialty', $user->specialty)); ?>" /></div>
        <div class="field"><label for="city"><?php echo e(__('Ville')); ?></label>
          <input class="input" id="city" name="city" placeholder="<?php echo e(__('Fès')); ?>" value="<?php echo e(old('city', $user->city)); ?>" /></div>
      </div>

      <div class="form-grid-2">
        <div class="field"><label for="full_name"><?php echo e(__('Nom complet')); ?></label>
          <input class="input" id="full_name" name="full_name" value="<?php echo e(old('full_name', $user->full_name)); ?>" required /></div>
        <div class="field"><label for="phone"><?php echo e(__('Téléphone')); ?></label>
          <input class="input" id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" /></div>
      </div>

      <div class="field"><label for="email"><?php echo e(__('E-mail')); ?></label>
        <input class="input" id="email" name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required /></div>

      <div class="field"><label for="bio"><?php echo e(__('À propos de l\'atelier')); ?></label>
        <textarea class="textarea" id="bio" name="bio"><?php echo e(old('bio', $user->bio)); ?></textarea></div>

      <div class="row">
        <button class="btn btn-primary" type="submit"><?php echo svg_icon('check', 18); ?> <?php echo e(__('Enregistrer')); ?></button>
        <a href="<?php echo e(route('artisan.show', $user)); ?>" target="_blank" rel="noopener" class="btn btn-outline"><?php echo e(__('Voir ma page publique')); ?></a>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/seller/profile.blade.php ENDPATH**/ ?>