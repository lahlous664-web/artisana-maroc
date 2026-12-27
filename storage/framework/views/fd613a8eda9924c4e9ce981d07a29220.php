<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
  <title><?php echo e($pageTitle ?? __('Artisana Maroc — L\'Art du Fait Main')); ?></title>
  <meta name="description" content="<?php echo e(__('Artisana Maroc, la marketplace qui relie directement les artisans marocains aux clients.')); ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <?php if(app()->getLocale() === 'ar'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet" />
  <?php else: ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <?php endif; ?>
  <?php if(file_exists(public_path('build/manifest.json'))): ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
  <?php else: ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/style.css')); ?>" />
    <script src="<?php echo e(asset('assets/app.js')); ?>" defer></script>
  <?php endif; ?>
  <!-- Firebase SDK (compat) -->
  <script src="https://www.gstatic.com/firebasejs/10.12.0/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.12.0/firebase-auth-compat.js"></script>
  <script src="<?php echo e(asset('assets/firebase-auth.js')); ?>" defer></script>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%235C232E'/%3E%3Ctext x='50' y='68' font-size='54' font-family='Georgia,serif' fill='%23FAF8F5' text-anchor='middle'%3EA%3C/text%3E%3C/svg%3E" />
</head>
<body class="<?php echo e(app()->getLocale() === 'ar' ? 'is-rtl' : ''); ?>">
  <a class="skip-link" href="#main"><?php echo e(__('Aller au contenu')); ?></a>

  <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php if(session('success') || session('error')): ?>
    <div class="container" style="padding-top:16px">
      <?php if(session('success')): ?>
        <div class="toast success" style="position:static;animation:none"><?php echo e(session('success')); ?></div>
      <?php endif; ?>
      <?php if(session('error')): ?>
        <div class="toast error" style="position:static;animation:none"><?php echo e(session('error')); ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <main id="main" class="site-main" tabindex="-1">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\artisana-maroc\resources\views/layouts/app.blade.php ENDPATH**/ ?>