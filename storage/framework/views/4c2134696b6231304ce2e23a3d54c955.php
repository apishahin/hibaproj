
<?php if(\App\Support\Seo::enabled()): ?>
  <?php $__seoDesc = \App\Support\Seo::description($metaDescription ?? null); ?>
  <?php if($__seoDesc): ?><meta name="description" content="<?php echo e($__seoDesc); ?>"><?php endif; ?>
  <?php if($kw = setting('seo.keywords')): ?><meta name="keywords" content="<?php echo e($kw); ?>"><?php endif; ?>
  <link rel="canonical" href="<?php echo e(url()->current()); ?>">
  <meta name="robots" content="<?php echo e(request()->is('admin*', 'dashboard*') ? 'noindex,nofollow' : 'index,follow,max-image-preview:large'); ?>">

  
  <meta property="og:type" content="<?php echo e(isset($seoListing) ? 'product' : 'website'); ?>">
  <meta property="og:site_name" content="<?php echo e(setting('site.name', 'হীবা')); ?>">
  <meta property="og:title" content="<?php echo e($pageTitle); ?>">
  <?php if($__seoDesc): ?><meta property="og:description" content="<?php echo e($__seoDesc); ?>"><?php endif; ?>
  <meta property="og:url" content="<?php echo e(url()->current()); ?>">
  <meta property="og:image" content="<?php echo e(\App\Support\Seo::ogImage($seoListing ?? null, $seoDonor ?? null)); ?>">
  <meta property="og:locale" content="bn_BD">

  
  <meta name="twitter:card" content="summary_large_image">
  <?php if($tw = setting('seo.twitter_site')): ?><meta name="twitter:site" content="<?php echo e($tw); ?>"><?php endif; ?>
  <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
  <?php if($__seoDesc): ?><meta name="twitter:description" content="<?php echo e($__seoDesc); ?>"><?php endif; ?>
  <meta name="twitter:image" content="<?php echo e(\App\Support\Seo::ogImage($seoListing ?? null, $seoDonor ?? null)); ?>">

  <?php if($gv = setting('seo.google_verification')): ?>
    <meta name="google-site-verification" content="<?php echo e($gv); ?>">
  <?php endif; ?>

  <?php $__schema = \App\Support\Seo::schema($seoListing ?? null); ?>
  <?php if($__schema): ?><script type="application/ld+json"><?php echo $__schema; ?></script><?php endif; ?>
<?php endif; ?>
<?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/partials/seo-meta.blade.php ENDPATH**/ ?>