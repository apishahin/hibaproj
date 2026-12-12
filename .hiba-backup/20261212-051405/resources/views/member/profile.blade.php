@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex items-center gap-4">
      <div class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-md">
        {{ auth()->user()->initials() }}
      </div>
      <div class="space-y-1">
        <h1 class="font-headline text-title-md text-on-surface">{{ auth()->user()->name }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant">{{ auth()->user()->trustLabel() }} • কার্মা {{ auth()->user()->karma_points }}</p>
        <div class="flex gap-1.5">
          @foreach (auth()->user()->getRoleNames() as $role)
            <x-status-chip tone="neutral">{{ $role }}</x-status-chip>
          @endforeach
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('settings.profile.update') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf @method('PUT')
      <h2 class="font-headline text-title-md text-on-surface">প্রোফাইল তথ্য</h2>
      <x-form.field name="name" label="পূর্ণ নাম" required :value="auth()->user()->name" />
      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="phone" label="মোবাইল নম্বর" required :value="auth()->user()->phone" hint="পাবলিক প্রোফাইলে দেখানো হবে না" />
        <x-form.field name="email" label="ইমেইল" type="email" :value="auth()->user()->email" />
      </div>
      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="division_id" label="বিভাগ" type="select">
          <option value="">নির্বাচন করুন</option>
          @foreach ($divisions as $d)<option value="{{ $d->id }}" @selected(auth()->user()->division_id === $d->id)>{{ $d->name_bn }}</option>@endforeach
        </x-form.field>
        <x-form.field name="district_id" label="জেলা" type="select">
          <option value="">নির্বাচন করুন</option>
          @foreach ($districts as $d)<option value="{{ $d->id }}" @selected(auth()->user()->district_id === $d->id)>{{ $d->name_bn }}</option>@endforeach
        </x-form.field>
      </div>
      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="show_phone" value="1" @checked(auth()->user()->show_phone) class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>হস্তান্তরের সময় প্রমাণিত দাতা/গ্রহীতাকে ফোন নম্বর দেখানোর অনুমতি দিন</span>
      </label>
      <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">save</span> সংরক্ষণ করুন
      </button>
    </form>

    @php($needsPassword = auth()->user()->needsPassword())

    @if ($needsPassword)
      <form method="POST" action="{{ route('settings.password.set') }}" class="bg-secondary-container/30 border border-secondary/30 rounded-xl p-6 space-y-4">
        @csrf @method('PUT')
        <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-secondary">lock_open</span> পাসওয়ার্ড সেট করুন
        </h2>
        <p class="font-body text-body-sm text-on-surface-variant">
          আপনি OTP বা Google দিয়ে ঢুকেছেন — তাই এখনো কোনো পাসওয়ার্ড নেই। চাইলে একটি সেট করে নিন,
          পরে ইমেইল/মোবাইল ও পাসওয়ার্ড দিয়েও লগইন করতে পারবেন।
        </p>
        <div class="grid sm:grid-cols-2 gap-4">
          <x-form.field name="password" label="নতুন পাসওয়ার্ড" type="password" required hint="কমপক্ষে ৮ অক্ষর" />
          <x-form.field name="password_confirmation" label="নিশ্চিত করুন" type="password" required />
        </div>
        <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">save</span> পাসওয়ার্ড সেভ করুন
        </button>
      </form>
    @else
      <form method="POST" action="{{ route('settings.password.update') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        @csrf @method('PUT')
        <h2 class="font-headline text-title-md text-on-surface">পাসওয়ার্ড পরিবর্তন</h2>
        <x-form.field name="current_password" label="বর্তমান পাসওয়ার্ড" type="password" required />
        <div class="grid sm:grid-cols-2 gap-4">
          <x-form.field name="password" label="নতুন পাসওয়ার্ড" type="password" required hint="কমপক্ষে ৮ অক্ষর" />
          <x-form.field name="password_confirmation" label="নিশ্চিত করুন" type="password" required />
        </div>
        <button class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">key</span> পাসওয়ার্ড হালনাগাদ
        </button>
      </form>
    @endif
  </div>
@endsection
