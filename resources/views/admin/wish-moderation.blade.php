@extends('layouts.admin')

@section('content')
<div class="space-y-5">
  <header class="space-y-1">
    <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('উইশলিস্ট মডারেশন') }}</h1>
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নতুন চাওয়া যাচাই করে প্রকাশ বা প্রত্যাখ্যান করুন। প্রত্যাখ্যানের নোট সদস্যকে জানানো হবে।') }}</p>
  </header>

  <nav class="flex flex-wrap gap-2" aria-label="{{ __t('মডারেশন ফিল্টার') }}">
    @foreach (['pending' => __t('অপেক্ষমাণ'), 'open' => __t('প্রকাশিত'), 'rejected' => __t('প্রত্যাখ্যাত'), 'all' => __t('সব')] as $key => $label)
      <a href="{{ route('admin.wishes.review', ['tab' => $key, 'q' => $search ?: null]) }}"
         class="inline-flex items-center gap-2 rounded-full border px-4 py-2 font-label text-label-md {{ $tab === $key ? 'border-primary bg-primary text-on-primary' : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant' }}">
        {{ $label }}
        @if (isset($counts[$key]))<span class="tabular-nums">{{ \App\Support\Locale::number($counts[$key]) }}</span>@endif
      </a>
    @endforeach
  </nav>

  <form method="GET" action="{{ route('admin.wishes.review') }}" class="flex flex-col gap-2 sm:flex-row"><input type="hidden" name="tab" value="{{ $tab }}"><label class="sr-only" for="wish-search">{{ __t('উইশলিস্ট খুঁজুন') }}</label><input id="wish-search" name="q" value="{{ $search }}" maxlength="100" placeholder="{{ __t('শিরোনাম, বিবরণ বা সদস্যের নামে খুঁজুন') }}" class="min-h-11 min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2"><button class="min-h-11 rounded-xl bg-primary px-5 py-2 font-label text-label-md text-on-primary">{{ __t('খুঁজুন') }}</button>@if($search)<a href="{{ route('admin.wishes.review',['tab'=>$tab]) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 py-2">{{ __t('মুছুন') }}</a>@endif</form>
  <p class="font-body text-body-sm text-on-surface-variant">{{ $wishes->total() }} {{ __t('টি চাওয়া') }}</p>
  @if($errors->any())<div role="alert" class="rounded-xl border border-error/30 bg-error/5 p-3 text-sm text-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
  @if($wishes->isNotEmpty())
    <form id="wish-bulk-approve" method="POST" action="{{ route('admin.wishes.bulk') }}" data-bulk-form class="flex flex-col gap-3 rounded-xl border border-primary/25 bg-primary-fixed/30 p-3 sm:flex-row sm:flex-wrap sm:items-end">
      @csrf
      <input type="hidden" name="tab" value="{{ $tab }}">
      @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
      <label class="inline-flex min-h-10 items-center gap-2 text-sm sm:mr-auto"><input type="checkbox" data-bulk-all class="h-4 w-4 accent-primary">{{ __t('এই পাতার সব বাছুন') }}</label>
      <label class="grid gap-1 font-label text-xs">{{ __t('নির্বাচিত উইশে কাজ') }}
        <select name="action" data-bulk-action required class="min-h-10 rounded-lg border border-outline-variant bg-white px-3 py-2"><option value="">{{ __t('কাজ বাছুন') }}</option><option value="approve">{{ __t('অনুমোদন / প্রকাশ') }}</option><option value="reject">{{ __t('প্রত্যাখ্যান') }}</option><option value="delete">{{ __t('মুছুন') }}</option></select>
      </label>
      <label data-bulk-note-wrap data-required="{{ setting_bool('wishes.review_note_required', true) ? '1' : '0' }}" hidden class="grid min-w-0 gap-1 font-label text-xs sm:min-w-56">{{ __t('প্রত্যাখ্যানের কারণ') }}
        <input name="note" maxlength="1000" data-bulk-note placeholder="{{ __t('নোট লিখুন') }}" class="min-h-10 rounded-lg border border-outline-variant bg-white px-3 py-2 font-body text-sm">
      </label>
      <button type="submit" data-bulk-submit disabled class="min-h-10 rounded-lg bg-primary px-4 py-2 font-label text-sm text-on-primary disabled:cursor-not-allowed disabled:opacity-50">{{ __t('প্রয়োগ করুন') }} (<span data-bulk-count>0</span>)</button>
    </form>
  @endif
  @if ($wishes->isEmpty())
    <x-empty-state icon="volunteer_activism" title="{{ __t('এই তালিকায় কোনো চাওয়া নেই') }}" body="নতুন উইশলিস্ট এলে এখানে দেখাবে।" />
  @else
    <div class="space-y-4">
      @foreach ($wishes as $wish)
        <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                @if($wish->active_handovers_count === 0)<label class="inline-flex items-center gap-2 text-xs text-on-surface-variant"><input type="checkbox" form="wish-bulk-approve" name="ids[]" value="{{ $wish->id }}" data-bulk-select class="h-4 w-4 accent-primary">{{ __t('বাছুন') }}</label>@endif
                <h2 class="font-headline text-title-md text-on-surface">{{ content_t($wish->title) }}</h2>
                <x-status-chip :tone="$wish->status === 'open' ? 'success' : ($wish->status === 'rejected' ? 'danger' : 'warning')">
                  {{ __t(\App\Models\Wish::STATUSES[$wish->status] ?? $wish->status) }}
                </x-status-chip>
              </div>
              <p class="font-body text-body-sm text-on-surface-variant">
                {{ $wish->requester?->name ?? '—' }} · {{ place($wish->category, 'সাধারণ') }} · {{ place($wish->district, 'এলাকা নেই') }} · {{ $wish->urgencyLabel() }}
              </p>
            </div>
            <a href="{{ route('wishes.show', $wish) }}" class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-sm text-primary">
              <span class="material-symbols-outlined text-[16px]">open_in_new</span>{{ __t('বিস্তারিত') }}
            </a>
          </div>

          <p class="font-body text-body-sm text-on-surface-variant whitespace-pre-line">{{ content_t($wish->story) }}</p>
          @if ($wish->is_anonymous)
            <p class="font-body text-body-xs text-on-surface-variant inline-flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">lock</span>{{ __t('সদস্য পরিচয় গোপন রাখতে চেয়েছেন।') }}</p>
          @endif
          @if ($wish->review_note)
            <div class="rounded-xl border border-secondary/30 bg-secondary-container/30 px-3 py-2 font-body text-body-sm text-on-surface"><strong>{{ __t('সর্বশেষ মডারেশন নোট') }}:</strong> {{ content_t($wish->review_note) }}</div>
          @endif

          <div class="flex flex-wrap gap-2 border-t border-outline-variant pt-3">
            @if (auth()->user()->can('wishes.edit'))
              <details class="w-full rounded-xl border border-outline-variant p-3"><summary class="cursor-pointer font-label text-label-md">{{ __t('তথ্য সম্পাদনা') }}</summary>
                <form method="POST" action="{{ route('admin.wishes.update', $wish) }}" class="mt-3 grid gap-3">@csrf @method('PUT')
                  <input name="title" required minlength="4" maxlength="120" value="{{ $wish->title }}" aria-label="{{ __t('শিরোনাম') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2">
                  <textarea name="story" required minlength="20" maxlength="2000" rows="4" aria-label="{{ __t('বিবরণ') }}" class="rounded-lg border border-outline-variant bg-surface px-3 py-2">{{ $wish->story }}</textarea>
                  <select name="urgency" class="rounded-lg border border-outline-variant bg-surface px-3 py-2"><option value="normal" @selected($wish->urgency==='normal')>{{ __t('সাধারণ') }}</option><option value="urgent" @selected($wish->urgency==='urgent')>{{ __t('জরুরি') }}</option><option value="medical" @selected($wish->urgency==='medical')>{{ __t('চিকিৎসা') }}</option></select>
                  <button class="w-fit rounded-lg border border-outline-variant px-3 py-2">{{ __t('সংরক্ষণ') }}</button>
                </form>
              </details>
            @endif
            <form method="POST" action="{{ route('admin.wishes.destroy', $wish) }}" onsubmit="return confirm('{{ __t('এই উইশলিস্ট মুছে ফেলবেন?') }}')">@csrf @method('DELETE')<button class="rounded-lg border border-error px-3 py-2 text-error">{{ __t('মুছুন') }}</button></form>
            @if (in_array($wish->status, ['pending', 'rejected'], true))
              <form method="POST" action="{{ route('admin.wishes.approve', $wish) }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                @csrf
                <input name="note" maxlength="1000" placeholder="{{ __t('ঐচ্ছিক নোট') }}" class="min-h-10 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm sm:w-56">
                <button class="inline-flex min-h-10 w-full items-center justify-center gap-1 rounded-lg bg-primary px-3 py-2 font-label text-label-sm text-on-primary sm:w-auto"><span class="material-symbols-outlined text-[16px]">check_circle</span>{{ $wish->status === 'rejected' ? __t('পুনরায় প্রকাশ') : __t('প্রকাশ করুন') }}</button>
              </form>
            @endif
            @if (in_array($wish->status, ['pending', 'open'], true))
              <form method="POST" action="{{ route('admin.wishes.reject', $wish) }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                @csrf
                <input name="note" maxlength="1000" placeholder="{{ $wish->status === 'pending' ? __t('প্রত্যাখ্যানের কারণ') : __t('কেন প্রকাশ থেকে সরাচ্ছেন?') }}" @required(setting_bool('wishes.review_note_required', true)) class="min-h-10 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm sm:w-56">
                <button class="inline-flex min-h-10 w-full items-center justify-center gap-1 rounded-lg bg-error px-3 py-2 font-label text-label-sm text-on-error sm:w-auto"><span class="material-symbols-outlined text-[16px]">block</span>{{ $wish->status === 'open' ? __t('প্রকাশ থেকে সরান') : __t('প্রত্যাখ্যান') }}</button>
              </form>
            @endif
          </div>
        </article>
      @endforeach
    </div>
    {{ $wishes->links() }}
  @endif
</div>
@endsection

@push('scripts')
<script>(()=>{const form=document.querySelector('[data-bulk-form]');if(!form)return;const items=[...document.querySelectorAll('[data-bulk-select]')],all=form.querySelector('[data-bulk-all]'),action=form.querySelector('[data-bulk-action]'),button=form.querySelector('[data-bulk-submit]'),count=form.querySelector('[data-bulk-count]'),noteWrap=form.querySelector('[data-bulk-note-wrap]'),note=form.querySelector('[data-bulk-note]');const sync=()=>{const selected=items.filter(x=>x.checked).length;button.disabled=selected===0||!action.value;if(count)count.textContent=String(selected);if(all){all.checked=items.length>0&&selected===items.length;all.indeterminate=selected>0&&selected<items.length}if(noteWrap){noteWrap.hidden=action.value!=='reject';if(note)note.required=action.value==='reject'&&noteWrap.dataset.required==='1'}};items.forEach(x=>x.addEventListener('change',sync));all?.addEventListener('change',()=>{items.forEach(x=>x.checked=all.checked);sync()});action?.addEventListener('change',sync);form.addEventListener('submit',e=>{const verb=action.value;if(verb==='delete'&&!confirm(@json(__t('নির্বাচিত আইটেমগুলো স্থায়ীভাবে মুছে ফেলবেন? এই কাজ ফিরিয়ে নেওয়া যাবে না।'))))e.preventDefault();if(verb==='reject'&&!confirm(@json(__t('নির্বাচিত আইটেমগুলো প্রত্যাখ্যান করবেন?'))))e.preventDefault()});sync()})();</script>
@endpush
