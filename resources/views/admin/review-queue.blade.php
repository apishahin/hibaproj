@extends('layouts.admin')

@section('content')
  <div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মডারেশন কিউ') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('প্রতিটি উপহার যাচাই করে অনুমোদন, সংশোধন বা প্রত্যাখ্যান করুন।') }}</p>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      @foreach (['pending' => __t('অপেক্ষমাণ'), 'changes' => __t('সংশোধন চাওয়া'), 'approved' => __t('অনুমোদিত'), 'rejected' => __t('প্রত্যাখ্যাত'), 'all' => __t('সব')] as $key => $label)
        <a href="{{ route('admin.review.queue', ['tab' => $key, 'q' => $search ?: null]) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border
                  {{ $tab === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          {{ $label }}
          @isset($counts[$key])<span class="rounded-full bg-black/10 px-1.5 text-[11px]">{{ $counts[$key] }}</span>@endisset
        </a>
      @endforeach
    </div>

    <form method="GET" action="{{ route('admin.review.queue') }}" class="flex flex-col gap-2 sm:flex-row">
      <input type="hidden" name="tab" value="{{ $tab }}">
      <label class="sr-only" for="listing-review-search">{{ __t('উপহার খুঁজুন') }}</label>
      <input id="listing-review-search" name="q" value="{{ $search }}" maxlength="100" placeholder="{{ __t('শিরোনাম, বিবরণ বা দাতার নামে খুঁজুন') }}" class="min-h-11 min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2">
      <button class="min-h-11 rounded-xl bg-primary px-5 py-2 font-label text-label-md text-on-primary">{{ __t('খুঁজুন') }}</button>
      @if($search)<a href="{{ route('admin.review.queue',['tab'=>$tab]) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 py-2">{{ __t('মুছুন') }}</a>@endif
    </form>
    <p class="font-body text-body-sm text-on-surface-variant">{{ $listings->total() }} {{ __t('টি উপহার') }}</p>
    @if($errors->any())<div role="alert" class="rounded-xl border border-error/30 bg-error/5 p-3 text-sm text-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @if($listings->isNotEmpty())
      <form id="listing-bulk-approve" method="POST" action="{{ route('admin.review.bulk') }}" data-bulk-form class="flex flex-col gap-3 rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 sm:flex-row sm:flex-wrap sm:items-end">
        @csrf
        <input type="hidden" name="tab" value="{{ $tab }}">
        @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
        <label class="inline-flex min-h-10 items-center gap-2 text-sm sm:mr-auto"><input type="checkbox" data-bulk-all class="h-4 w-4 accent-primary">{{ __t('এই পাতার সব বাছুন') }}</label>
        <label class="grid gap-1 font-label text-xs">{{ __t('নির্বাচিত উপহারে কাজ') }}
          <select name="action" data-bulk-action required class="min-h-10 rounded-lg border border-outline-variant bg-white px-3 py-2">
            <option value="">{{ __t('কাজ বাছুন') }}</option>
            <option value="approve">{{ __t('অনুমোদন') }}</option>
            <option value="reject">{{ __t('প্রত্যাখ্যান') }}</option>
            @can('listings.edit')<option value="delete">{{ __t('মুছুন') }}</option>@endcan
          </select>
        </label>
        <label data-bulk-note-wrap data-required="{{ setting_bool('listings.review_note_required', true) ? '1' : '0' }}" hidden class="grid min-w-0 gap-1 font-label text-xs sm:min-w-56">{{ __t('প্রত্যাখ্যানের কারণ') }}
          <input id="listing-bulk-note" name="note" maxlength="1000" data-bulk-note placeholder="{{ __t('নোট লিখুন') }}" class="min-h-10 rounded-lg border border-outline-variant bg-white px-3 py-2 font-body text-sm">
        </label>
        <button type="submit" data-bulk-submit disabled class="min-h-10 rounded-lg bg-primary px-4 py-2 font-label text-sm text-on-primary disabled:cursor-not-allowed disabled:opacity-50">{{ __t('প্রয়োগ করুন') }} (<span data-bulk-count>0</span>)</button>
      </form>
    @endif

    <div class="space-y-3">
      @forelse ($listings as $listing)
        <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col lg:flex-row lg:items-center gap-4">
          @if($listing->active_handovers_count === 0 && ! in_array($listing->status, ['reserved', 'handed_over'], true))<label class="inline-flex items-center gap-2 text-xs text-on-surface-variant"><input type="checkbox" form="listing-bulk-approve" name="ids[]" value="{{ $listing->id }}" data-bulk-select class="h-4 w-4 accent-primary">{{ __t('বাছুন') }}</label>@endif
          <div class="w-full lg:w-24 h-24 rounded-xl bg-surface-container-high overflow-hidden shrink-0">
            <x-gift-media :listing="$listing" class="w-full h-full" />
          </div>
          <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <h3 class="font-headline text-title-sm text-on-surface">{{ content_t($listing->title) }}</h3>
              @if ($listing->is_featured)
                <span class="rounded-full bg-tertiary-container text-on-tertiary-container px-2 py-0.5 font-label text-label-sm">{{ __t('নির্বাচিত') }}</span>
              @endif
              <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2 py-0.5 font-label text-label-sm">{{ $listing->statusLabel() }}</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ Str::limit($listing->description, 140) }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('পরিমাণ') }}: {{ \App\Support\Locale::number($listing->quantity_total) }} {{ $listing->quantity_unit }} @if($listing->allow_partial) · {{ __t('ভাগ করা যাবে') }}@endif</p>
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ __t('দাতা') }} {{ $listing->donor?->name }} • {{ place($listing->category) }} • {{ place($listing->hub) }}
            </p>
            <p class="break-all font-body text-xs text-on-surface-variant">/gifts/{{ $listing->slug }}</p>
          </div>
          <div class="flex flex-wrap gap-2 shrink-0">
            @if(in_array($listing->status, ['pending', 'changes_requested', 'rejected'], true))
              <form method="POST" action="{{ route('admin.review.approve', $listing) }}">@csrf<button class="inline-flex min-h-10 items-center gap-1 rounded-lg bg-primary px-3 py-2 font-label text-label-sm text-on-primary"><span class="material-symbols-outlined text-[16px]">check_circle</span>{{ __t('অনুমোদন') }}</button></form>
            @endif
            <a href="{{ route('admin.review.show', $listing) }}"
               class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">rate_review</span> {{ __t('পর্যালোচনা') }}
            </a>
            <a href="{{ route('listings.show', $listing) }}" target="_blank"
               class="inline-flex items-center gap-1.5 bg-surface-container text-on-surface rounded-lg px-3 py-2 font-label text-label-md">{{ __t('দেখুন') }}</a>
            @can('listings.edit')
              <form method="POST" action="{{ route('admin.review.destroy', $listing) }}"
                    onsubmit="return confirm('{{ __t('এই উপহার তালিকাটি মুছে ফেলতে চান?') }}')">
                @csrf @method('DELETE')
                <input type="hidden" name="tab" value="{{ $tab }}">
                @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                <button type="submit" class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-error-container px-3 py-2 font-label text-label-md text-on-error-container hover:bg-error/15">
                  <span class="material-symbols-outlined text-[17px]">delete</span> {{ __t('মুছুন') }}
                </button>
              </form>
            @endcan
          </div>
        </article>
      @empty
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-10 text-center">
          <span class="material-symbols-outlined text-[40px] text-primary">task_alt</span>
          <p class="font-body text-body-md text-on-surface mt-2">{{ __t('এই তালিকায় কিছু নেই — সব পরিষ্কার!') }}</p>
        </div>
      @endforelse
    </div>

    {{ $listings->links() }}
  </div>
@endsection

@push('scripts')
<script>(()=>{const form=document.querySelector('[data-bulk-form]');if(!form)return;const items=[...document.querySelectorAll('[data-bulk-select]')],all=form.querySelector('[data-bulk-all]'),action=form.querySelector('[data-bulk-action]'),button=form.querySelector('[data-bulk-submit]'),count=form.querySelector('[data-bulk-count]'),noteWrap=form.querySelector('[data-bulk-note-wrap]'),note=form.querySelector('[data-bulk-note]');const sync=()=>{const selected=items.filter(x=>x.checked).length;button.disabled=selected===0||!action.value;if(count)count.textContent=String(selected);if(all){all.checked=items.length>0&&selected===items.length;all.indeterminate=selected>0&&selected<items.length}if(noteWrap){noteWrap.hidden=action.value!=='reject';if(note)note.required=action.value==='reject'&&noteWrap.dataset.required==='1'}};items.forEach(x=>x.addEventListener('change',sync));all?.addEventListener('change',()=>{items.forEach(x=>x.checked=all.checked);sync()});action?.addEventListener('change',sync);form.addEventListener('submit',e=>{const verb=action.value;if(verb==='delete'&&!confirm(@json(__t('নির্বাচিত উপহারগুলো মুছে ফেলবেন? এই কাজ ফিরিয়ে নেওয়া যাবে না।'))))e.preventDefault();if(verb==='reject'&&!confirm(@json(__t('নির্বাচিত উপহারগুলো প্রত্যাখ্যান করবেন?'))))e.preventDefault()});sync()})();</script>
@endpush
