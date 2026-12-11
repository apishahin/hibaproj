<?php $__env->startSection('content'); ?>
  <div class="space-y-6">
  <form id="blocks-form" method="POST" enctype="multipart/form-data"
        action="<?php echo e($page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store')); ?>"
        class="space-y-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
    <?php echo csrf_field(); ?>

    <h2 class="font-headline text-title-md text-on-surface pb-3 border-b border-outline-variant">
      <?php echo e($page->exists ? 'পেজ সম্পাদনা' : 'নতুন পেজ'); ?>

    </h2>

    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'title_bn','label' => 'শিরোনাম (বাংলা)','value' => $page->title_bn,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title_bn','label' => 'শিরোনাম (বাংলা)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->title_bn),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'title_en','label' => 'শিরোনাম (English)','value' => $page->title_en]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'title_en','label' => 'শিরোনাম (English)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->title_en)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'slug','label' => 'ঠিকানা (slug)','value' => $page->slug,'hint' => 'খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে — /p/your-slug']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'slug','label' => 'ঠিকানা (slug)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->slug),'hint' => 'খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে — /p/your-slug']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'menu_label','label' => 'মেনুতে যে নামে দেখাবে','value' => $page->menu_label,'hint' => 'খালি রাখলে শিরোনাম ব্যবহার হবে']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu_label','label' => 'মেনুতে যে নামে দেখাবে','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->menu_label),'hint' => 'খালি রাখলে শিরোনাম ব্যবহার হবে']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'excerpt','label' => 'সংক্ষিপ্ত পরিচিতি','value' => $page->excerpt]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'excerpt','label' => 'সংক্ষিপ্ত পরিচিতি','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->excerpt)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'body_bn','label' => 'মূল লেখা (বাংলা)','type' => 'textarea','value' => $page->body_bn,'rows' => '10','hint' => 'সাধারণ টেক্সট — অনুচ্ছেদ আলাদা করতে ফাঁকা লাইন দিন']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'body_bn','label' => 'মূল লেখা (বাংলা)','type' => 'textarea','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->body_bn),'rows' => '10','hint' => 'সাধারণ টেক্সট — অনুচ্ছেদ আলাদা করতে ফাঁকা লাইন দিন']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'body_en','label' => 'মূল লেখা (English)','type' => 'textarea','value' => $page->body_en,'rows' => '5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'body_en','label' => 'মূল লেখা (English)','type' => 'textarea','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->body_en),'rows' => '5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>

    <div class="grid sm:grid-cols-2 gap-4">
      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'meta_title','label' => 'SEO টাইটেল','value' => $page->meta_title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'meta_title','label' => 'SEO টাইটেল','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->meta_title)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
      <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'meta_description','label' => 'SEO বর্ণনা','value' => $page->meta_description]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'meta_description','label' => 'SEO বর্ণনা','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->meta_description)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
    </div>
    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'sort_order','label' => 'ক্রম (ছোট সংখ্যা আগে)','type' => 'number','value' => $page->sort_order ?? 0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sort_order','label' => 'ক্রম (ছোট সংখ্যা আগে)','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->sort_order ?? 0)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'external_url','label' => 'বাইরের লিংক (ঐচ্ছিক)','value' => $page->external_url,'hint' => 'দিলে মেনুতে ক্লিক করলে সরাসরি এই লিংকে যাবে — পেজের বদলে']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external_url','label' => 'বাইরের লিংক (ঐচ্ছিক)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->external_url),'hint' => 'দিলে মেনুতে ক্লিক করলে সরাসরি এই লিংকে যাবে — পেজের বদলে']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>

    <div class="grid sm:grid-cols-2 gap-4">
      <div class="space-y-2">
        <label for="thumbnail" class="block font-label text-label-md text-on-surface">থাম্বনেইল ছবি</label>
        <?php if($page->thumbUrl()): ?>
          <img src="<?php echo e($page->thumbUrl()); ?>" alt="বর্তমান থাম্বনেইল" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_thumbnail" value="1" class="w-4 h-4 rounded border-outline text-primary"> ছবিটি মুছুন
          </label>
        <?php endif; ?>
        <input id="thumbnail" name="thumbnail" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">হোমপেজের পেজ-কার্ডে দেখাবে (সর্বোচ্চ ৩ MB)।</p>
      </div>
      <div class="space-y-2">
        <label for="hero" class="block font-label text-label-md text-on-surface">হিরো ছবি (পেজের উপরে)</label>
        <?php if($page->heroUrl()): ?>
          <img src="<?php echo e($page->heroUrl()); ?>" alt="বর্তমান হিরো" class="w-32 h-20 object-cover rounded-lg border border-outline-variant">
          <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_hero" value="1" class="w-4 h-4 rounded border-outline text-primary"> ছবিটি মুছুন
          </label>
        <?php endif; ?>
        <input id="hero" name="hero" type="file" accept="image/*"
               class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <p class="font-body text-body-sm text-on-surface-variant">চওড়া ছবি ভালো দেখায় (১৬:৯)।</p>
      </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => ['name' => 'layout','label' => 'লেআউট','type' => 'select','value' => $page->layout ?? 'page']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'layout','label' => 'লেআউট','type' => 'select','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->layout ?? 'page')]); ?>
      <option value="page" <?php if(($page->layout ?? 'page') === 'page'): echo 'selected'; endif; ?>>সাধারণ (পড়ার জন্য সংকীর্ণ)</option>
      <option value="wide" <?php if(($page->layout ?? '') === 'wide'): echo 'selected'; endif; ?>>চওড়া</option>
      <option value="landing" <?php if(($page->layout ?? '') === 'landing'): echo 'selected'; endif; ?>>ল্যান্ডিং (কেন্দ্রীয় শিরোনাম)</option>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>

    <div class="flex flex-wrap gap-5 pt-1">
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="is_published" value="1" <?php if($page->is_published): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"> প্রকাশিত
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_menu" value="1" <?php if($page->show_in_menu): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"> হেডার মেনুতে দেখাও
      </label>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="show_in_footer" value="1" <?php if($page->show_in_footer): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary"> ফুটারে দেখাও
      </label>
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
      <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">save</span> সংরক্ষণ
      </button>
      <a href="<?php echo e(route('admin.cms.pages.index')); ?>" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">ফিরে যান</a>
    </div>
    
    <div class="pt-4 border-t border-outline-variant space-y-3">
      <h3 class="font-label text-label-lg text-on-surface">এই পেজের চেহারা</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="space-y-1">
          <label for="theme_accent" class="block font-label text-label-md text-on-surface">অ্যাকসেন্ট রঙ</label>
          <div class="flex gap-2">
            <input type="color" value="<?php echo e($page->theme['accent'] ?? '#005846'); ?>" oninput="document.getElementById('theme_accent').value=this.value" class="h-10 w-12 rounded border border-outline-variant">
            <input id="theme_accent" name="theme_accent" value="<?php echo e($page->theme['accent'] ?? ''); ?>" placeholder="খালি = সাইটের রঙ" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
          </div>
        </div>
        <div class="space-y-1">
          <label for="theme_width" class="block font-label text-label-md text-on-surface">প্রস্থ</label>
          <select id="theme_width" name="theme_width" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <?php $__currentLoopData = ['narrow' => 'সংকীর্ণ', 'normal' => 'সাধারণ', 'wide' => 'প্রশস্ত']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($v); ?>" <?php if(($page->theme['width'] ?? 'normal') === $v): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="space-y-1">
          <label for="theme_hero_align" class="block font-label text-label-md text-on-surface">হিরোর লেখা</label>
          <select id="theme_hero_align" name="theme_hero_align" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <option value="left" <?php if(($page->theme['hero_align'] ?? 'left') === 'left'): echo 'selected'; endif; ?>>বাম দিকে</option>
            <option value="center" <?php if(($page->theme['hero_align'] ?? '') === 'center'): echo 'selected'; endif; ?>>মাঝখানে</option>
          </select>
        </div>
      </div>
      <label class="flex items-center gap-2 font-body text-body-md text-on-surface">
        <input type="checkbox" name="theme_hide_hero" value="1" <?php if($page->theme['hide_hero'] ?? false): echo 'checked'; endif; ?> class="w-4 h-4 rounded border-outline text-primary">
        হিরো ছবি/ব্যানার লুকিয়ে রাখো
      </label>
    </div>

    <?php echo $__env->make('admin.cms-blocks-editor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  </form>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\hibaproj\resources\views/admin/cms-page-form.blade.php ENDPATH**/ ?>