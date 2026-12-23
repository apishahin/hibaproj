@extends('layouts.admin')

@section('content')
<div class="space-y-6">
  <section class="rounded-2xl border border-primary/20 bg-primary-fixed/30 p-5 space-y-2">
    <h2 class="font-headline text-title-lg text-on-surface">{{ __t('শুভাকাঙ্ক্ষী ও টিম ডিরেক্টরি') }}</h2>
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখানে আলাদা কমিউনিটি প্রোফাইল তৈরি করুন। সদস্য অ্যাকাউন্টের ব্যক্তিগত তথ্য এই পেজে স্বয়ংক্রিয়ভাবে প্রকাশ হয় না। প্রকাশের আগে ছবি ও তথ্য ব্যবহারের অনুমতি নিশ্চিত করুন।') }}</p>
    <a class="inline-flex items-center gap-1 text-primary font-label text-label-md hover:underline" href="{{ route('community.directory') }}" target="_blank" rel="noopener">
      <span class="material-symbols-outlined text-[18px]">open_in_new</span>{{ __t('ডিরেক্টরি প্রিভিউ') }}
    </a>
  </section>

  <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
    <h3 class="font-headline text-title-md">{{ __t('কে ডিরেক্টরি দেখতে পারবে?') }}</h3>
    <form method="POST" action="{{ route('admin.community-profiles.visibility') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
      @csrf
      <label class="flex-1 space-y-1">
        <span class="block font-label text-label-md">{{ __t('দৃশ্যমানতা') }}</span>
        <select name="visibility" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
          <option value="public" @selected($visibility === 'public')>{{ __t('সবার জন্য প্রকাশ্য') }}</option>
          <option value="members" @selected($visibility === 'members')>{{ __t('শুধু লগ-ইন সদস্য') }}</option>
          <option value="hidden" @selected($visibility === 'hidden')>{{ __t('বন্ধ / লুকানো') }}</option>
        </select>
      </label>
      <button class="rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label">{{ __t('সংরক্ষণ') }}</button>
    </form>
  </section>

  <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 space-y-4">
    <h3 class="font-headline text-title-md">{{ __t('নতুন প্রোফাইল যোগ করুন') }}</h3>
    <form method="POST" action="{{ route('admin.community-profiles.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf
      @include('admin.partials.community-profile-fields', ['profile' => null])
      <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3">
        <label class="inline-flex items-start gap-2 text-body-sm text-on-surface-variant"><input type="checkbox" name="publication_consent" value="1" required class="mt-1 accent-primary"><span>{{ __t('ব্যক্তির অনুমতি নিয়ে তার ছবি ও তথ্য প্রকাশ করছি।') }}</span></label>
        <button class="rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label">{{ __t('প্রোফাইল যোগ করুন') }}</button>
      </div>
    </form>
  </section>

  <section class="space-y-4">
    <div class="flex items-center justify-between gap-3">
      <h3 class="font-headline text-title-md">{{ __t('প্রোফাইলসমূহ') }} <span class="text-on-surface-variant">({{ $profiles->total() }})</span></h3>
    </div>
    @forelse ($profiles as $profile)
      <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
        <form method="POST" action="{{ route('admin.community-profiles.update', $profile) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
          @csrf
          @method('PUT')
          @include('admin.partials.community-profile-fields', ['profile' => $profile])
          <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4 border-t border-outline-variant pt-4">
            <label class="inline-flex items-start gap-2 text-body-sm text-on-surface-variant"><input type="checkbox" name="publication_consent" value="1" required checked class="mt-1 accent-primary"><span>{{ __t('প্রকাশের অনুমতি রয়েছে—এটি নিশ্চিত করছি।') }}</span></label>
            <div class="flex flex-wrap gap-2">
              <button class="rounded-xl bg-primary text-on-primary px-4 py-2 font-label">{{ __t('পরিবর্তন সংরক্ষণ') }}</button>
        </form>
              <form method="POST" action="{{ route('admin.community-profiles.destroy', $profile) }}" onsubmit="return confirm('{{ __t('এই প্রোফাইলটি স্থায়ীভাবে মুছবেন?') }}')">
                @csrf
                @method('DELETE')
                <button class="rounded-xl border border-error/50 text-error px-4 py-2 font-label">{{ __t('মুছুন') }}</button>
              </form>
            </div>
          </div>
      </article>
    @empty
      <div class="rounded-2xl border border-dashed border-outline-variant p-8 text-center text-on-surface-variant">{{ __t('এখনো কোনো প্রোফাইল যোগ করা হয়নি।') }}</div>
    @endforelse
    {{ $profiles->links() }}
  </section>
</div>
@endsection
