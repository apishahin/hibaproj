@extends('layouts.member')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    @if ($listings->isEmpty())
      <x-empty-state icon="bookmark" title="{{ __t('সংরক্ষিত কোনো উপহার নেই') }}"
                     body="পছন্দের উপহারে বুকমার্ক চাপলে সেটি এখানে জমা থাকবে।"
                     :action="route('listings.explore')" action-label="{{ __t('উপহার খুঁজুন') }}" />
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($listings as $listing)
          <x-gift-card :listing="$listing" />
        @endforeach
      </div>
      <div>{{ $listings->links() }}</div>
    @endif
  </div>
@endsection
