@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">API অ্যাক্সেস টোকেন</h2>
      <p class="font-body text-body-sm text-on-surface-variant">মোবাইল অ্যাপ বা সহযোগী সংস্থার জন্য টোকেন তৈরি করুন। প্রতিটি টোকেনের স্কোপ ও মেয়াদ নির্ধারণযোগ্য।</p>
      <div class="flex flex-wrap gap-2">
        <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg opacity-60 cursor-not-allowed" title="আগামী রিলিজে আসছে">
          <span class="material-symbols-outlined">key</span> নতুন টোকেন
        </button>
        <span class="inline-flex items-center gap-1.5 bg-surface-container text-on-surface-variant rounded-full px-3 py-1 font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px]">info</span> Sanctum-ভিত্তিক — শীঘ্রই
        </span>
      </div>
    </section>
    <x-empty-state icon="key_off" title="কোনো টোকেন নেই" body="এখনো কোনো API টোকেন তৈরি হয়নি।" />
  </div>
@endsection
