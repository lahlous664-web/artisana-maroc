<?php $__env->startSection('content'); ?>
<?php ($pageTitle = $product->title . ' — Artisana Maroc'); ?>
<?php ($activeNav = 'explorer'); ?>

<div class="container">
  <nav class="breadcrumb" aria-label="<?php echo e(__('Fil d\'Ariane')); ?>">
    <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Accueil')); ?></a><span class="sep">/</span>
    <a href="<?php echo e(route('explorer', ['cat' => $product->category->name ?? ''])); ?>"><?php echo e(translate_option('categories', $product->category->name ?? '') ?: __('Artisanat')); ?></a><span class="sep">/</span>
    <span><?php echo e($product->title); ?></span>
  </nav>

  <div class="pdp">
    <div class="pdp-media">
      <img class="main-img" id="pdp-main-img" src="<?php echo e(product_image($gallery[0] ?? null, $product->title)); ?>" alt="<?php echo e($product->title); ?>" />
      <?php if(count($gallery) > 1): ?>
        <div class="pdp-thumbs" id="pdp-thumbs">
          <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="pdp-thumb <?php echo e($i === 0 ? 'active' : ''); ?>" data-src="<?php echo e(product_image($path, $product->title)); ?>" aria-label="<?php echo e(__('Photo')); ?> <?php echo e($i + 1); ?>">
              <img src="<?php echo e(product_image($path, $product->title)); ?>" alt="" loading="lazy" />
            </button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="pdp-info">
      <div class="pdp-badges">
        <span class="badge badge-bordeaux"><?php echo e(translate_option('categories', $product->category->name ?? '') ?: __('Artisanat')); ?></span>
        <span class="badge badge-slate"><?php echo svg_icon('pin', 14); ?> <?php echo e(mb_strtoupper(translate_option('cities', $product->city ?? ''))); ?></span>
      </div>
      <h1><?php echo e($product->title); ?></h1>
      <div class="pdp-price"><?php echo e(money($product->price_mad)); ?></div>
      <p class="pdp-desc"><?php echo e(nl2br(e($product->description))); ?></p>

      <div class="pdp-actions">
        <div class="contact-grid">
          <button class="contact-btn whatsapp" data-contact="whatsapp"
                  data-product="<?php echo e($product->id); ?>"
                  data-phone="<?php echo e($product->artisan->phone ?? ''); ?>">
            <?php echo svg_icon('whatsapp', 22); ?> WhatsApp
          </button>
          <button class="contact-btn phone" data-contact="telephone"
                  data-product="<?php echo e($product->id); ?>"
                  data-phone="<?php echo e($product->artisan->phone ?? ''); ?>">
            <?php echo svg_icon('phone', 22); ?> <?php echo e(__('Téléphone')); ?>

          </button>
          <button class="contact-btn email" data-contact="email"
                  data-product="<?php echo e($product->id); ?>"
                  data-email="<?php echo e($product->artisan->email ?? ''); ?>">
            <?php echo svg_icon('mail', 22); ?> <?php echo e(__('E-mail')); ?>

          </button>
        </div>

        <?php if($product->artisan): ?>
          <div class="card card-pad mt-2">
            <span class="pc-cat" style="display:block;margin-bottom:10px"><?php echo e(__('Proposé par')); ?></span>
            <div class="seller-card">
              <img class="avatar" src="<?php echo e(product_image($product->artisan->avatar_url, $product->artisan->full_name)); ?>" alt="" />
              <div style="flex:1">
                <a href="<?php echo e(route('artisan.show', $product->artisan)); ?>" style="font-family:var(--serif);font-weight:700;font-size:1.15rem;color:var(--ink)"><?php echo e($product->artisan->workshop_name ?: $product->artisan->full_name); ?></a>
                <div class="muted" style="font-size:.9rem"><?php echo e($product->artisan->specialty ?: __('Artisan')); ?></div>
                <?php if($product->artisan->is_verified): ?>
                  <span class="verified"><?php echo svg_icon('verified', 16); ?> <?php echo e(__('Profil vérifié')); ?></span>
                <?php endif; ?>
              </div>
            </div>
            <a href="<?php echo e(route('artisan.show', $product->artisan)); ?>" class="btn btn-outline btn-block mt-2"><?php echo e(__('Voir le profil de l\'atelier')); ?></a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if($related->isNotEmpty()): ?>
    <section class="section">
      <div class="section-head">
        <div><h2><?php echo e(__('Vous aimerez aussi')); ?></h2><p><?php echo e(__('D\'autres créations dans la même catégorie.')); ?></p></div>
        <a href="<?php echo e(route('explorer', ['cat' => $product->category->name ?? ''])); ?>" class="section-link"><?php echo e(__('Voir la catégorie')); ?> <?php echo svg_icon('arrow', 18); ?></a>
      </div>
      <?php echo $__env->make('partials.product-grid', ['products' => $related], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/product.blade.php ENDPATH**/ ?>