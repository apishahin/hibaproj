@extends('layouts.admin')
@section('content')
<div class="max-w-5xl space-y-6">
  <div class="flex flex-wrap gap-2">@foreach($groups as $key=>$g)<a href="{{ url('/admin/settings/'.$key) }}" class="rounded-xl px-4 py-2 border font-label text-label-md {{ $key===$group?'bg-primary text-on-primary':'bg-surface-container-lowest border-outline-variant' }}">{{ __t($g['label']) }}</a>@endforeach</div>
  <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm">{{ __t('এখানে উপহারের নাম ও বিবরণের বাধ্যতামূলক/ন্যূনতম দৈর্ঘ্য এবং উপহার তৈরির অতিরিক্ত ফিল্ড নিয়ন্ত্রণ করুন। নিয়মগুলো সার্ভারেও যাচাই হয়; কাস্টম উত্তর অনুমোদিত উপহারের পাতায় প্রকাশিত হবে।') }}</div>
  @if($errors->any())<div class="p-4 rounded-xl border border-error/30 text-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
  <form method="POST" action="{{ route('admin.settings.update',['group'=>'gift_form']) }}" class="space-y-6 bg-surface-container-lowest border border-outline-variant rounded-xl p-5">@csrf @method('PUT')
    <section class="grid md:grid-cols-2 gap-4">
      @foreach(['title'=>'শিরোনাম','description'=>'বিবরণ'] as $key=>$label)
      <div class="rounded-xl border border-outline-variant p-4 space-y-3">
        <h2 class="font-label text-label-lg">{{ __t($label) }}</h2>
        <label class="flex items-center gap-2"><input type="checkbox" name="{{ $key }}_required" value="1" @checked($formRules[$key.'_required'])>{{ __t('বাধ্যতামূলক') }}</label>
        <label class="block font-body text-body-sm">{{ __t('ন্যূনতম অক্ষর (বাধ্যতামূলক হলে)') }}
          <input type="number" min="1" max="{{ $key==='title'?'120':'3000' }}" name="{{ $key }}_min" value="{{ $formRules[$key.'_min'] }}" required class="mt-1 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2">
        </label>
      </div>@endforeach
    </section>
    <section class="space-y-3">
      <div class="flex justify-between items-center"><div><h2 class="font-headline text-title-md">{{ __t('কাস্টম ফিল্ড') }}</h2><p class="text-sm text-on-surface-variant">{{ __t('সর্বোচ্চ ৩০টি। Dropdown অপশন প্রতি লাইনে একটি।') }}</p></div><button type="button" id="gift-add" class="rounded-xl bg-primary text-on-primary px-4 py-2">＋ {{ __t('ফিল্ড যোগ করুন') }}</button></div>
      <div id="gift-fields" class="space-y-3">
      @foreach($customFields as $i=>$field)
        <div data-gift-field class="border border-outline-variant rounded-xl p-4 space-y-3"><input type="hidden" name="custom_fields[{{ $i }}][key]" value="{{ $field['key'] }}">
          <div class="grid sm:grid-cols-4 gap-3"><label class="sm:col-span-2 text-sm">{{ __t('ফিল্ডের নাম') }}<input required maxlength="100" name="custom_fields[{{ $i }}][label]" value="{{ $field['label'] }}" class="w-full rounded-lg border p-2"></label>
          <label class="text-sm">{{ __t('ধরন') }}<select name="custom_fields[{{ $i }}][type]" data-gift-type class="w-full rounded-lg border p-2">@foreach(\App\Support\GiftListingForm::TYPES as $type)<option value="{{ $type }}" @selected($field['type']===$type)>{{ ['text'=>'ছোট লেখা','textarea'=>'অনুচ্ছেদ','select'=>'Dropdown','checkbox'=>'Checkbox','number'=>'সংখ্যা','date'=>'তারিখ'][$type] }}</option>@endforeach</select></label>
          <label class="text-sm">{{ __t('ক্রম') }}<input type="number" name="custom_fields[{{ $i }}][order]" value="{{ $field['order'] }}" min="0" max="999" class="w-full rounded-lg border p-2"></label></div>
          <div data-gift-options class="{{ $field['type']==='select'?'':'hidden' }}"><label class="text-sm">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}<textarea name="custom_fields[{{ $i }}][options]" rows="3" class="w-full rounded-lg border p-2">{{ implode("\n",$field['options']) }}</textarea></label></div>
          <div class="flex justify-between"><div class="flex gap-4"><label><input type="checkbox" name="custom_fields[{{ $i }}][enabled]" value="1" @checked($field['enabled'])> {{ __t('চালু') }}</label><label><input type="checkbox" name="custom_fields[{{ $i }}][required]" value="1" @checked($field['required'])> {{ __t('বাধ্যতামূলক') }}</label></div><button type="button" data-gift-remove class="text-error">{{ __t('মুছুন') }}</button></div>
        </div>
      @endforeach
      </div>
    </section>
    <template id="gift-template"><div data-gift-field class="border border-outline-variant rounded-xl p-4 space-y-3"><input type="hidden" name="custom_fields[__I__][key]" value=""><div class="grid sm:grid-cols-4 gap-3"><label class="sm:col-span-2 text-sm">{{ __t('ফিল্ডের নাম') }}<input required maxlength="100" name="custom_fields[__I__][label]" class="w-full rounded-lg border p-2"></label><label class="text-sm">{{ __t('ধরন') }}<select name="custom_fields[__I__][type]" data-gift-type class="w-full rounded-lg border p-2"><option value="text">{{ __t('ছোট লেখা') }}</option><option value="textarea">{{ __t('অনুচ্ছেদ') }}</option><option value="select">Dropdown</option><option value="checkbox">Checkbox</option><option value="number">{{ __t('সংখ্যা') }}</option><option value="date">{{ __t('তারিখ') }}</option></select></label><label class="text-sm">{{ __t('ক্রম') }}<input type="number" name="custom_fields[__I__][order]" value="__I__" min="0" class="w-full rounded-lg border p-2"></label></div><div data-gift-options class="hidden"><label class="text-sm">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}<textarea name="custom_fields[__I__][options]" rows="3" class="w-full rounded-lg border p-2"></textarea></label></div><div class="flex justify-between"><div class="flex gap-4"><label><input type="checkbox" name="custom_fields[__I__][enabled]" value="1" checked> {{ __t('চালু') }}</label><label><input type="checkbox" name="custom_fields[__I__][required]" value="1"> {{ __t('বাধ্যতামূলক') }}</label></div><button type="button" data-gift-remove class="text-error">{{ __t('মুছুন') }}</button></div></div></template>
    <button class="rounded-xl bg-primary text-on-primary px-5 py-3">{{ __t('সংরক্ষণ করুন') }}</button>
  </form>
</div>
<script>(()=>{const list=document.getElementById('gift-fields'),tpl=document.getElementById('gift-template');let n={{ count($customFields)?max(array_keys($customFields))+1:0 }};document.getElementById('gift-add')?.addEventListener('click',()=>{if(list.children.length>=30){alert(@json(__t('সর্বোচ্চ ৩০টি কাস্টম ফিল্ড যোগ করা যাবে।')));return}const w=document.createElement('div');w.innerHTML=tpl.innerHTML.replaceAll('__I__',String(n++));list.append(w.firstElementChild)});list?.addEventListener('click',e=>{if(e.target.closest('[data-gift-remove]'))e.target.closest('[data-gift-field]').remove()});list?.addEventListener('change',e=>{if(e.target.matches('[data-gift-type]'))e.target.closest('[data-gift-field]').querySelector('[data-gift-options]').classList.toggle('hidden',e.target.value!=='select')});})();</script>
@endsection
