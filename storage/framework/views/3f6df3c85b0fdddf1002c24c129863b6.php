<?php $__env->startSection('content'); ?>
<?php
  $q = $filters['q'];
  $cats = $filters['cats'];
  $price = $filters['price'];
  $ville = $filters['ville'];
  $artisansMode = $filters['artisansMode'];
  $pageTitle = __('Explorer les créations — Artisana Maroc');
  $activeNav = $artisansMode ? 'artisans' : 'explorer';
?>

<div class="container">
  <div class="breadcrumb">
    <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Accueil')); ?></a><span class="sep">/</span>
    <span><?php echo e($artisansMode ? __('Artisans') : __('Explorer')); ?></span>
  </div>

  <div class="explorer-layout">
    <aside class="filters" id="filters">
      <div class="row between mb-2">
        <h3 class="mb-0"><?php echo e(__('Filtres')); ?></h3>
        <a href="<?php echo e(route('explorer', $artisansMode ? ['artisans' => 1] : [])); ?>" class="btn btn-ghost btn-sm"><?php echo e(__('Réinitialiser')); ?></a>
      </div>

      <form method="get" action="<?php echo e(route('explorer')); ?>" id="filter-form">
        <?php if($artisansMode): ?>
          <input type="hidden" name="artisans" value="1" />
        <?php endif; ?>

        <div class="filter-group">
          <label class="title" for="f-keyword"><?php echo e(__('Mot-clé')); ?></label>
          <div class="input-icon">
            <span class="icon"><?php echo svg_icon('search', 18); ?></span>
            <input class="input" id="f-keyword" name="q" type="search" placeholder="<?php echo e(__('Ex. tajine, Fès…')); ?>" value="<?php echo e($q); ?>" />
          </div>
        </div>

        <?php if (! ($artisansMode)): ?>
          <div class="filter-group">
            <span class="title"><?php echo e(__('Catégorie')); ?></span>
            <div class="checklist" id="f-cats">
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label>
                  <input type="checkbox" name="cat[]" value="<?php echo e($category->name); ?>" <?php echo e(in_array($category->name, $cats, true) ? 'checked' : ''); ?> />
                  <?php echo e(translate_option('categories', $category->name)); ?>

                </label>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>

          <div class="filter-group">
            <span class="title"><?php echo e(__('Prix')); ?></span>
            <div class="range-wrap">
              <input type="range" id="f-price" name="price" min="0" max="2000" step="10" value="<?php echo e($price); ?>" />
              <span class="range-val" id="f-price-val"><?php echo e($price >= 2000 ? __('2000+ MAD') : number_format($price, 0, ',', ' ') . ' MAD'); ?></span>
            </div>
          </div>
        <?php endif; ?>

        <div class="filter-group">
          <label class="title" for="f-city"><?php echo e(__('Ville')); ?></label>
          <select class="select" id="f-city" name="ville">
            <option value=""><?php echo e(__('Toutes les villes')); ?></option>
            <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($city); ?>" <?php echo e($ville === $city ? 'selected' : ''); ?>><?php echo e(translate_option('cities', $city)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>

        <button class="btn btn-primary btn-block" type="submit"><?php echo svg_icon('search', 18); ?> <?php echo e(__('Rechercher')); ?></button>
      </form>
    </aside>

    <section>
      <div class="results-head">
        <p class="count" id="results-count">
          <strong><?php echo e($artisansMode ? $artisans->count() : $products->count()); ?></strong>
          <?php echo e($artisansMode ? __('ateliers trouvés') : __('créations trouvées')); ?>

        </p>
        <button class="btn btn-outline btn-sm mobile-filter-btn" id="mobile-filter-btn" type="button"><?php echo svg_icon('filter', 18); ?> <?php echo e(__('Filtres')); ?></button>
      </div>

      <div id="results-grid">
        <?php if($artisansMode): ?>
          <?php if($artisans->isNotEmpty()): ?>
            <div class="artisans-grid">
              <?php $__currentLoopData = $artisans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $artisan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('artisan.show', $artisan)); ?>" class="artisan-tile">
                  <img class="at-banner" src="<?php echo e(product_image($artisan->banner_url ?: $artisan->avatar_url, $artisan->workshop_name ?: $artisan->full_name)); ?>" alt="" loading="lazy" />
                  <div class="at-body">
                    <img class="avatar" src="<?php echo e(product_image($artisan->avatar_url, $artisan->full_name)); ?>" alt="" loading="lazy" />
                    <div>
                      <div class="t"><?php echo e($artisan->workshop_name ?: $artisan->full_name); ?></div>
                      <div class="muted" style="font-size:.85rem"><?php echo e($artisan->specialty ?: __('Artisan')); ?> · <?php echo e(translate_option('cities', $artisan->city)); ?></div>
                    </div>
                  </div>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php else: ?>
            <div class="empty"><div class="ic"><?php echo svg_icon('store', 40); ?></div><h3><?php echo e(__('Aucun atelier')); ?></h3><p><?php echo e(__('Essayez d\'élargir vos filtres.')); ?></p></div>
          <?php endif; ?>
        <?php else: ?>
          <?php echo $__env->make('partials.product-grid', ['products' => $products], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
      </div>
    </section>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/explorer.blade.php ENDPATH**/ ?>