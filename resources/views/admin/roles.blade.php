@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div>
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('ভূমিকা ও অনুমতি') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('কোন ভূমিকা কী করতে পারবে — টিক দিয়ে ঠিক করুন। পরিবর্তন সঙ্গে সঙ্গে কার্যকর।') }}</p>
    </div>

    @foreach ($roles as $role)
      <form method="POST" action="{{ route('admin.roles.update', $role) }}"
            class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
        @csrf

        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-outline-variant">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">badge</span>
            <h3 class="font-headline text-title-sm text-on-surface">{{ content_t($role->name) }}</h3>
            <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2 py-0.5 font-label text-label-sm">{{ $role->users_count }} {{ __t('জন ব্যবহারকারী') }}</span>
          </div>
          @if ($role->name === 'super-admin')
            <span class="font-body text-body-sm text-on-surface-variant">{{ __t('সব অনুমতি স্থায়ীভাবে আছে — বদলানো যাবে না') }}</span>
          @endif
        </div>

        @php
          $rolePerms = $role->permissions->pluck('name')->all();
          // সুপার-অ্যাডমিনের সব অনুমতি স্থায়ী — সব টিক দেখাও, বদলানো যায় না
          if ($role->name === 'super-admin') {
              $rolePerms = $allPermissions->all();
          }
        @endphp
        <div class="grid md:grid-cols-2 gap-4">
          @foreach ($groups as $groupLabel => $perms)
            <fieldset class="space-y-1.5">
              <legend class="font-label text-label-md text-on-surface-variant">{{ $groupLabel }}</legend>
              @foreach ($perms as $perm)
                @if ($allPermissions->contains($perm))
                  <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                    <input type="checkbox" name="permissions[]" value="{{ $perm }}"
                           @checked(in_array($perm, $rolePerms, true)) @disabled($role->name === 'super-admin')
                           class="w-4 h-4 rounded border-outline text-primary">
                    <span>{{ ['listings.edit' => __t('অন্য সদস্যের উপহার/প্রোডাক্ট সম্পাদনা'), 'wishes.edit' => __t('অন্য সদস্যের উইশলিস্ট সম্পাদনা'), 'wishes.moderate' => __t('উইশলিস্ট অনুমোদন/প্রত্যাখ্যান')][$perm] ?? $perm }}</span>
                  </label>
                @endif
              @endforeach
            </fieldset>
          @endforeach
        </div>

        @unless ($role->name === 'super-admin')
          <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ') }}
          </button>
        @endunless
      </form>
    @endforeach
  </div>
@endsection
