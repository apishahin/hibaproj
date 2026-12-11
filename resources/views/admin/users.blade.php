@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach (['member' => 'সদস্য', 'mediator' => 'মধ্যস্থতাকারী', 'moderator' => 'মডারেটর', 'super-admin' => 'সুপার অ্যাডমিন'] as $role => $label)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface-variant">{{ $label }}</p>
          <p class="font-display text-headline-md text-on-surface tabular-nums">{{ number_format($roleCounts[$role] ?? 0) }}</p>
        </div>
      @endforeach
    </div>

    <form method="GET" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[180px] space-y-1">
        <label for="q" class="font-label text-label-md text-on-surface">খুঁজুন</label>
        <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="নাম, ফোন বা ইমেইল"
               class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
      </div>
      <div class="space-y-1">
        <label for="role" class="font-label text-label-md text-on-surface">ভূমিকা</label>
        <select id="role" name="role" class="rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
          <option value="">সব</option>
          @foreach (['member', 'mediator', 'moderator', 'super-admin'] as $role)
            <option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ $role }}</option>
          @endforeach
        </select>
      </div>
      <button class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">search</span> ফিল্টার
      </button>
    </form>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3">সদস্য</th>
            <th class="px-4 py-3">যোগাযোগ</th>
            <th class="px-4 py-3">এলাকা</th>
            <th class="px-4 py-3">ভূমিকা</th>
            <th class="px-4 py-3">তালিকা</th>
            <th class="px-4 py-3">অবস্থা</th>
            <th class="px-4 py-3 text-right">কার্যক্রম</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $user)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3">
                <p class="font-label text-on-surface">{{ $user->name }}</p>
                <p class="text-on-surface-variant text-body-xs">কার্মা {{ $user->karma_points }} • {{ $user->trustLabel() }}</p>
              </td>
              <td class="px-4 py-3 tabular-nums">{{ $user->phone }}<br><span class="text-on-surface-variant text-body-xs">{{ $user->email ?? '—' }}</span></td>
              <td class="px-4 py-3">{{ $user->district->name_bn ?? '—' }}</td>
              <td class="px-4 py-3">
                @can('roles.manage')
                  <form method="POST" action="{{ route('admin.users.roles', $user) }}" class="flex flex-wrap items-center gap-1">
                    @csrf
                    @foreach ($roles ?? [] as $roleName)
                      <label class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-1.5 py-0.5 font-label text-label-sm text-on-surface">
                        <input type="checkbox" name="roles[]" value="{{ $roleName }}" @checked($user->hasRole($roleName)) class="w-3 h-3 rounded border-outline text-primary">
                        {{ $roleName }}
                      </label>
                    @endforeach
                    <button class="rounded-lg bg-primary text-on-primary px-2 py-1 font-label text-label-sm">সংরক্ষণ</button>
                  </form>
                @else
                  @foreach ($user->getRoleNames() as $r)<x-status-chip tone="neutral">{{ $r }}</x-status-chip>@endforeach
                @endcan
              </td>
              <td class="px-4 py-3 tabular-nums">{{ $user->listings_count }}</td>
              <td class="px-4 py-3">
                <x-status-chip :tone="$user->status === 'active' ? 'success' : 'danger'">{{ $user->status === 'active' ? 'সক্রিয়' : 'স্থগিত' }}</x-status-chip>
              </td>
              <td class="px-4 py-3 text-right">
                @if ($user->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="inline-flex items-center gap-1">
                    @csrf
                    <input name="reason" required maxlength="200" placeholder="কারণ" class="w-28 rounded-lg border border-outline-variant bg-surface px-2 py-1 text-body-xs">
                    <button class="inline-flex items-center gap-1 bg-surface-container hover:bg-surface-container-high rounded-lg px-2 py-1 font-label text-label-sm">
                      {{ $user->status === 'active' ? 'স্থগিত' : 'পুনরায় সক্রিয়' }}
                    </button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div>{{ $users->links() }}</div>
  </div>
@endsection
