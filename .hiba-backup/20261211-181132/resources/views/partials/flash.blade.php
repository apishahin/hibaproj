@if (session('status') || session('success') || $errors->any())
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
    @if (session('status') || session('success'))
      <div class="flex items-start gap-2 bg-primary-fixed border border-primary/30 text-on-primary-fixed rounded-xl px-4 py-3" role="status">
        <span class="material-symbols-outlined">check_circle</span>
        <p class="font-body text-body-sm">{{ session('status') ?? session('success') }}</p>
      </div>
    @endif
    @if ($errors->any())
      <div class="flex items-start gap-2 bg-error-container/40 border border-error/40 text-on-error-container rounded-xl px-4 py-3" role="alert">
        <span class="material-symbols-outlined text-error">error</span>
        <ul class="font-body text-body-sm space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
@endif
