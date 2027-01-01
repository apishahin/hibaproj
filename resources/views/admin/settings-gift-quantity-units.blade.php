@extends('layouts.admin')
@section('content')
<div class="mx-auto max-w-4xl space-y-5 pb-24">
  <nav aria-label="{{ __t('সেটিংস বিভাগ') }}" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
    @foreach($groups as $key=>$g)
      <a href="{{ url('/admin/settings/'.$key) }}" @if($key===$group) aria-current="page" @endif class="shrink-0 rounded-full border px-4 py-2 text-sm font-label {{ $key===$group?'border-primary bg-primary text-on-primary':'border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">{{ __t($g['label']) }}</a>
    @endforeach
  </nav>
  <header class="rounded-2xl border border-primary/20 bg-primary-fixed/30 p-4 sm:p-5">
    <h1 class="font-headline text-title-lg text-on-surface">{{ __t('উপহারের পরিমাণের একক') }}</h1>
    <p class="mt-1 text-sm leading-6 text-on-surface-variant">{{ __t('প্রতি লাইনে একটি একক লিখুন। এখানে পরিবর্তন করলে নতুন Gift-এ dropdown বদলাবে; আগে জমা দেওয়া Gift-এর একক বদলাবে না। পরিমাণে সর্বোচ্চ তিন ঘর দশমিক রাখা যায়।') }}</p>
  </header>
  @if($errors->any())<div role="alert" class="rounded-xl border border-error/30 bg-error-container/30 p-4 text-sm text-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
  <form method="POST" action="{{ route('admin.settings.update', ['group'=>$group]) }}" class="space-y-4 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-6">@csrf @method('PUT')
    <label for="quantity_units" class="block font-label text-label-md text-on-surface">{{ __t('চালু এককসমূহ') }}</label>
    <textarea id="quantity_units" name="quantity_units" rows="10" required maxlength="2000" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 font-body text-body-md">{{ old('quantity_units', implode("\n", $units)) }}</textarea>
    <p class="text-xs leading-5 text-on-surface-variant">{{ __t('প্রাথমিক একক: টি, জোড়া, সেট, বাক্স, কেজি, গ্রাম, লিটার ও মিটার। কোনো একক তালিকা থেকে বাদ দিলে নতুন Gift-এ আর দেখাবে না; পুরোনো Gift-এ সংরক্ষিত নাম থাকবে।') }}</p>
    <button class="min-h-11 rounded-xl bg-primary px-5 py-2.5 font-label text-label-md text-on-primary">{{ __t('একক সংরক্ষণ') }}</button>
  </form>
</div>
@endsection
