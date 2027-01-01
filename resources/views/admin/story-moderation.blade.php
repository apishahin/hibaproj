@extends('layouts.admin')
@section('content')
<div class="space-y-5">
  <header class="space-y-1"><h1 class="font-headline text-headline-sm text-on-surface">{{ __t('কৃতজ্ঞতার গল্প মডারেশন') }}</h1><p class="font-body text-body-sm text-on-surface-variant">{{ __t('গল্প যাচাই, সম্পাদনা, প্রকাশ, প্রত্যাখ্যান বা মুছে ফেলুন। লেখকের বেনামি পছন্দ সব সময় সম্মান করুন।') }}</p></header>
  <nav class="flex flex-wrap gap-2" aria-label="{{ __t('গল্পের অবস্থা') }}">
    @foreach (['pending'=>__t('অপেক্ষমাণ'),'approved'=>__t('প্রকাশিত'),'rejected'=>__t('প্রত্যাখ্যাত'),'all'=>__t('সব')] as $key=>$label)
      <a href="{{ route('admin.stories.review',['tab'=>$key,'q'=>$search ?: null]) }}" @if($tab===$key) aria-current="page" @endif class="inline-flex min-h-10 items-center gap-2 rounded-full border px-4 py-2 font-label text-label-md {{ $tab===$key?'border-primary bg-primary text-on-primary':'border-outline-variant bg-surface-container-lowest text-on-surface' }}">{{ $label }} @if(isset($counts[$key]))<span class="rounded-full bg-black/10 px-2 tabular-nums">{{ $counts[$key] }}</span>@endif</a>
    @endforeach
  </nav>
  <form method="GET" action="{{ route('admin.stories.review') }}" class="flex flex-col gap-2 sm:flex-row"><input type="hidden" name="tab" value="{{ $tab }}"><label class="sr-only" for="story-search">{{ __t('গল্প খুঁজুন') }}</label><input id="story-search" name="q" value="{{ $search }}" maxlength="100" placeholder="{{ __t('শিরোনাম, গল্প বা লেখকের নামে খুঁজুন') }}" class="min-h-11 min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2"><button class="min-h-11 rounded-xl bg-primary px-5 py-2 font-label text-label-md text-on-primary">{{ __t('খুঁজুন') }}</button>@if($search)<a href="{{ route('admin.stories.review',['tab'=>$tab]) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 py-2">{{ __t('মুছুন') }}</a>@endif</form>
  <p class="font-body text-body-sm text-on-surface-variant">{{ $stories->total() }} {{ __t('টি গল্প') }}</p>
  @if($errors->any())<div role="alert" class="rounded-xl border border-error/30 bg-error/5 p-3 text-sm text-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
  @if($stories->isNotEmpty())
    <form id="story-bulk-approve" method="POST" action="{{ route('admin.stories.bulk') }}" data-bulk-form class="flex flex-col gap-3 rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 sm:flex-row sm:flex-wrap sm:items-end">
      @csrf
      <input type="hidden" name="tab" value="{{ $tab }}">
      @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
      <label class="inline-flex min-h-10 items-center gap-2 text-sm sm:mr-auto"><input type="checkbox" data-bulk-all class="h-4 w-4 accent-primary">{{ __t('এই পাতার সব বাছুন') }}</label>
      <label class="grid gap-1 font-label text-xs">{{ __t('নির্বাচিত গল্পে কাজ') }}
        <select name="action" data-bulk-action required class="min-h-10 rounded-lg border border-outline-variant bg-white px-3 py-2"><option value="">{{ __t('কাজ বাছুন') }}</option><option value="approve">{{ __t('অনুমোদন / প্রকাশ') }}</option><option value="reject">{{ __t('প্রত্যাখ্যান') }}</option><option value="delete">{{ __t('মুছুন') }}</option></select>
      </label>
      <button type="submit" data-bulk-submit disabled class="min-h-10 rounded-lg bg-primary px-4 py-2 font-label text-sm text-on-primary disabled:cursor-not-allowed disabled:opacity-50">{{ __t('প্রয়োগ করুন') }} (<span data-bulk-count>0</span>)</button>
    </form>
  @endif
  <div class="space-y-3">
    @forelse($stories as $story)
      <article class="min-w-0 space-y-4 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
        <header class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
          <div class="min-w-0"><label class="mb-2 inline-flex items-center gap-2 text-xs text-on-surface-variant"><input type="checkbox" form="story-bulk-approve" name="ids[]" value="{{ $story->id }}" data-bulk-select class="h-4 w-4 accent-primary">{{ __t('বাছুন') }}</label><h2 class="break-words font-headline text-title-md text-on-surface">{{ $story->title ?: __t('শিরোনামহীন গল্প') }}</h2><p class="mt-1 font-body text-body-xs text-on-surface-variant">{{ $story->is_anonymous ? __t('বেনামি সদস্য') : ($story->author?->name ?? '—') }} · {{ $story->created_at->locale(app()->getLocale())->diffForHumans() }} · {{ __t($story->status) }}</p></div>
          <x-status-chip :tone="$story->status==='approved'?'success':($story->status==='rejected'?'danger':'warning')">{{ __t($story->status) }}</x-status-chip>
        </header>
        <details class="rounded-xl border border-outline-variant p-3 sm:p-4"><summary class="min-h-8 cursor-pointer font-label text-label-md text-primary">{{ __t('সম্পাদনা ও সম্পূর্ণ গল্প দেখুন') }}</summary>
          <form method="POST" action="{{ route('admin.stories.update',$story) }}" class="mt-3 grid gap-3">@csrf @method('PUT')
            <label class="grid gap-1 font-label text-label-sm">{{ __t('শিরোনাম') }}<input name="title" maxlength="120" value="{{ $story->title }}" class="min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">{{ __t('গল্প') }}<textarea name="body" rows="6" required minlength="30" maxlength="4000" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ $story->body }}</textarea></label>
            <button class="min-h-11 w-full rounded-lg border border-outline-variant px-4 py-2 font-label text-label-md sm:w-auto">{{ __t('সম্পাদনা সংরক্ষণ') }}</button>
          </form>
        </details>
        <div class="flex flex-col gap-2 border-t border-outline-variant pt-3 sm:flex-row sm:flex-wrap">
          @if($story->status!=='approved')<form method="POST" action="{{ route('admin.stories.decide',[$story,'approved']) }}" class="flex-1 sm:flex-none">@csrf<button class="min-h-11 w-full rounded-lg bg-primary px-4 py-2 font-label text-label-md text-on-primary sm:w-auto">{{ __t('অনুমোদন ও প্রকাশ') }}</button></form>@endif
          @if($story->status!=='rejected')<form method="POST" action="{{ route('admin.stories.decide',[$story,'rejected']) }}" class="flex-1 sm:flex-none">@csrf<button class="min-h-11 w-full rounded-lg bg-error px-4 py-2 font-label text-label-md text-on-error sm:w-auto">{{ __t('প্রত্যাখ্যান') }}</button></form>@endif
          <form method="POST" action="{{ route('admin.stories.destroy',$story) }}" onsubmit="return confirm('{{ __t('গল্পটি স্থায়ীভাবে মুছে ফেলবেন?') }}')" class="flex-1 sm:flex-none">@csrf @method('DELETE')<button class="min-h-11 w-full rounded-lg border border-error px-4 py-2 font-label text-label-md text-error sm:w-auto">{{ __t('মুছুন') }}</button></form>
        </div>
      </article>
    @empty <x-empty-state icon="auto_stories" title="{{ __t('এই তালিকায় কোনো গল্প নেই') }}" body="{{ __t('ফিল্টার বদলে দেখুন অথবা নতুন গল্প জমা হওয়া পর্যন্ত অপেক্ষা করুন।') }}" /> @endforelse
  </div>
  {{ $stories->links() }}
</div>
@endsection

@push('scripts')
<script>(()=>{const form=document.querySelector('[data-bulk-form]');if(!form)return;const items=[...document.querySelectorAll('[data-bulk-select]')],all=form.querySelector('[data-bulk-all]'),action=form.querySelector('[data-bulk-action]'),button=form.querySelector('[data-bulk-submit]'),count=form.querySelector('[data-bulk-count]'),noteWrap=form.querySelector('[data-bulk-note-wrap]'),note=form.querySelector('[data-bulk-note]');const sync=()=>{const selected=items.filter(x=>x.checked).length;button.disabled=selected===0||!action.value;if(count)count.textContent=String(selected);if(all){all.checked=items.length>0&&selected===items.length;all.indeterminate=selected>0&&selected<items.length}if(noteWrap){noteWrap.hidden=action.value!=='reject';if(note)note.required=action.value==='reject'&&noteWrap.dataset.required==='1'}};items.forEach(x=>x.addEventListener('change',sync));all?.addEventListener('change',()=>{items.forEach(x=>x.checked=all.checked);sync()});action?.addEventListener('change',sync);form.addEventListener('submit',e=>{const verb=action.value;if(verb==='delete'&&!confirm(@json(__t('নির্বাচিত আইটেমগুলো স্থায়ীভাবে মুছে ফেলবেন? এই কাজ ফিরিয়ে নেওয়া যাবে না।'))))e.preventDefault();if(verb==='reject'&&!confirm(@json(__t('নির্বাচিত আইটেমগুলো প্রত্যাখ্যান করবেন?'))))e.preventDefault()});sync()})();</script>
@endpush
