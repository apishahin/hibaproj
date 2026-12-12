@props(['icon' => 'inbox', 'title' => __t('কিছু নেই'), 'body' => null, 'action' => null, 'actionLabel' => null])
<div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-xl p-10 text-center space-y-3">
  <span class="material-symbols-outlined text-on-surface-variant" style="font-size: 48px;">{{ $icon }}</span>
  <h3 class="font-headline text-title-md text-on-surface">{{ $title }}</h3>
  @if ($body)<p class="font-body text-body-sm text-on-surface-variant max-w-md mx-auto">{{ $body }}</p>@endif
  @if ($action)
    <a href="{{ $action }}" class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2 font-label text-label-lg">{{ $actionLabel }}</a>
  @endif
</div>
