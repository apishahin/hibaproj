@php($editing = $profile !== null)
<label class="space-y-1">
  <span class="block font-label text-label-md">{{ __t('নাম') }} *</span>
  <input name="name" required maxlength="120" value="{{ old('name', $profile->name ?? '') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
  @error('name')<span class="text-error text-body-sm">{{ $message }}</span>@enderror
</label>
<label class="space-y-1">
  <span class="block font-label text-label-md">{{ __t('পরিচয় / পদবি') }}</span>
  <input name="title" maxlength="120" value="{{ old('title', $profile->title ?? '') }}" placeholder="{{ __t('যেমন: স্বেচ্ছাসেবক সমন্বয়ক') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
</label>
<label class="space-y-1">
  <span class="block font-label text-label-md">{{ __t('ক্যাটাগরি') }} *</span>
  <input name="category" required maxlength="80" value="{{ old('category', $profile->category ?? 'শুভাকাঙ্ক্ষী') }}" placeholder="{{ __t('যেমন: অ্যাডমিন, মোডারেটর, শুভাকাঙ্ক্ষী') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
</label>
<label class="space-y-1">
  <span class="block font-label text-label-md">{{ __t('এলাকা') }}</span>
  <input name="area" maxlength="120" value="{{ old('area', $profile->area ?? '') }}" placeholder="{{ __t('যেমন: মিরপুর, ঢাকা') }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
</label>
<label class="space-y-1 md:col-span-2">
  <span class="block font-label text-label-md">{{ __t('সংক্ষিপ্ত পরিচিতি') }}</span>
  <textarea name="bio" rows="3" maxlength="1200" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">{{ old('bio', $profile->bio ?? '') }}</textarea>
</label>
<label class="space-y-2">
  <span class="block font-label text-label-md">{{ __t('প্রোফাইল ছবি') }} (JPG, PNG, WebP; সর্বোচ্চ ৫ MB)</span>
  @if ($editing && $profile->photoUrl())
    <img src="{{ $profile->photoUrl() }}" alt="{{ $profile->name }}" class="h-20 w-20 rounded-2xl object-cover border border-outline-variant">
    <label class="mt-1 inline-flex items-center gap-2 text-body-sm text-error"><input type="checkbox" name="remove_photo" value="1" class="accent-error">{{ __t('বর্তমান ছবি সরিয়ে দিন') }}</label>
  @endif
  <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-body-sm">
  @error('photo')<span class="text-error text-body-sm">{{ $message }}</span>@enderror
</label>
<div class="grid grid-cols-2 gap-3 items-end">
  <label class="space-y-1">
    <span class="block font-label text-label-md">{{ __t('ক্রম') }}</span>
    <input type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $profile->sort_order ?? 0) }}" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
  </label>
  <label class="inline-flex items-center gap-2 pb-3 font-label text-label-md"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $profile->is_published ?? false)) class="accent-primary">{{ __t('প্রকাশিত') }}</label>
</div>
