<?php $__env->startSection('content'); ?>
<?php ($pageTitle = __('Ajouter un produit — Espace vendeur')); ?>

<div class="seller-layout">
  <?php echo $__env->make('partials.seller-nav', ['active' => 'ajouter'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="seller-main">
    <h1><?php echo e(__('Ajouter un produit')); ?></h1>
    <p class="welcome-sub"><?php echo e(__('Renseignez les informations de votre création.')); ?></p>

    <?php if($errors->any()): ?>
      <div class="card card-pad mb-3" style="border-color:#E7C9CD;background:#FDF3F4">
        <ul style="margin:0;padding-left:18px;color:var(--danger)">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="dash-grid" style="grid-template-columns:1.6fr .9fr">
      <form class="card card-pad" method="post" action="<?php echo e(route('seller.store')); ?>" enctype="multipart/form-data" id="product-form">
        <?php echo csrf_field(); ?>

        <div class="field"><label for="title"><?php echo e(__('Nom du produit')); ?></label>
          <input class="input" id="title" name="title" required placeholder="<?php echo e(__('Ex. Sac en cuir naturel')); ?>" value="<?php echo e(old('title')); ?>" /></div>

        <div class="form-grid-2">
          <div class="field"><label for="category_id"><?php echo e(__('Catégorie')); ?></label>
            <select class="select" id="category_id" name="category_id" required>
              <option value=""><?php echo e(__('— Choisir —')); ?></option>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php echo e((string) old('category_id') === (string) $category->id ? 'selected' : ''); ?>><?php echo e(translate_option('categories', $category->name)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select></div>
          <div class="field"><label for="price_mad"><?php echo e(__('Prix (MAD)')); ?></label>
            <input class="input" id="price_mad" name="price_mad" type="number" min="0" step="1" required placeholder="650" value="<?php echo e(old('price_mad')); ?>" /></div>
        </div>

        <div class="field"><label for="city"><?php echo e(__('Ville de fabrication')); ?></label>
          <select class="select" id="city" name="city">
            <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option <?php echo e(old('city', 'Fès') === $city ? 'selected' : ''); ?> value="<?php echo e($city); ?>"><?php echo e(translate_option('cities', $city)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select></div>

        <div class="field"><label for="description"><?php echo e(__('Description')); ?></label>
          <textarea class="textarea" id="description" name="description" required placeholder="<?php echo e(__('Décrivez la matière, le savoir-faire, les dimensions…')); ?>"><?php echo e(old('description')); ?></textarea></div>

        <div class="field">
          <label><?php echo e(__('Photos du produit')); ?> <span class="hint"><?php echo e(__('(JPG ou PNG · 4 Mo max. · jusqu\'à 8 photos)')); ?></span></label>
          <label class="dropzone" id="dropzone" for="image">
            <div class="ic"><?php echo svg_icon('upload', 30); ?></div>
            <div><strong><?php echo e(__('Cliquez')); ?></strong> <?php echo e(__('pour importer ou glissez vos images ici')); ?></div>
            <div class="hint" style="margin-top:6px"><?php echo e(__('La première photo sera l\'image principale.')); ?></div>
            <input type="file" id="image" name="images[]" accept="image/jpeg,image/png" multiple hidden />
          </label>
          <div class="file-name" id="file-name"></div>
          <div class="upload-preview" id="upload-preview"></div>
        </div>

        <button class="btn btn-primary btn-lg btn-block" type="submit"><?php echo svg_icon('check', 18); ?> <?php echo e(__('Publier le produit')); ?></button>
      </form>

      <aside class="card card-pad">
        <h3 style="font-size:1.15rem"><?php echo e(__('Guide des photos')); ?></h3>
        <ul class="guidelines mt-2">
          <li><span class="n">1</span><span><?php echo e(__('Lumière naturelle, sans flash.')); ?></span></li>
          <li><span class="n">2</span><span><?php echo e(__('Fond neutre et épuré.')); ?></span></li>
          <li><span class="n">3</span><span><?php echo e(__('Montrer les détails et la texture.')); ?></span></li>
          <li><span class="n">4</span><span><?php echo e(__('Une image nette et bien cadrée.')); ?></span></li>
        </ul>
        <div class="tip-card mt-3" style="background:#F1F6FB;border-color:#DCE7F1">
          <div style="font-weight:700;color:var(--slate);margin-bottom:6px"><?php echo svg_icon('sparkle', 16); ?> <?php echo e(__('Astuce')); ?></div>
          <div style="font-size:.88rem;color:var(--ink-soft)"><?php echo e(__('Les produits avec une belle photo reçoivent 2× plus de contacts.')); ?></div>
        </div>
      </aside>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/seller/create.blade.php ENDPATH**/ ?>