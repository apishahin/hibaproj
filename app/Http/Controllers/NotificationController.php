<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    public function feed(Request $request): JsonResponse
    {
        $page = $request->user()->notifications()
            ->where(fn ($q) => $q->whereNull('data->icon')->orWhere('data->icon', '!=', 'forum'))
            ->latest()->paginate(20);
        $newAfter = now()->subDay();

        return response()->json([
            'items' => $page->getCollection()->map(fn ($notification) => [
                'id' => (string) $notification->id,
                'title' => (string) ($notification->data['title'] ?? __t('নোটিফিকেশন')),
                'body' => (string) ($notification->data['body'] ?? ''),
                'icon' => (string) ($notification->data['icon'] ?? 'notifications'),
                'url' => $this->safeUrl($notification->data['url'] ?? null, $request),
                'created_at' => $notification->created_at?->locale(app()->getLocale())->diffForHumans(),
                'is_new' => $notification->created_at?->greaterThanOrEqualTo($newAfter) ?? false,
                'read' => $notification->read_at !== null,
            ])->values(),
            'current_page' => $page->currentPage(),
            'has_more' => $page->hasMorePages(),
        ]);
    }

    public function open(Request $request, string $notification)
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        if ($record->read_at === null) {
            $record->markAsRead();
            Cache::forget('hiba.msgcounts.'.$request->user()->id);
        }

        $url = $this->safeUrl($record->data['url'] ?? null, $request);

        return redirect()->to($url ?? route('notifications.index'));
    }

    public function markRead(Request $request, string $notification): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        if ($record->read_at === null) {
            $record->markAsRead();
            Cache::forget('hiba.msgcounts.'.$request->user()->id);
        }

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('status', __t('নোটিফিকেশন পঠিত হিসেবে চিহ্নিত হয়েছে।'));
    }

    private function safeUrl(mixed $url, Request $request): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }
        if (! isset($parts['host'])) {
            return str_starts_with($url, '/') && ! str_starts_with($url, '//') ? $url : null;
        }

        return strtolower($parts['host']) === strtolower($request->getHost()) ? $url : null;
    }

    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()
            ->where(fn ($q) => $q->whereNull('data->icon')->orWhere('data->icon', '!=', 'forum'))
            ->latest()->paginate(15);
        $notifications->getCollection()->each(function ($notification) use ($request) {
            $notification->setAttribute('safe_url', $this->safeUrl($notification->data['url'] ?? null, $request));
        });

        return view('member.notifications', [
            'title' => __t('নোটিফিকেশন — হীবা'),
            'heading' => __t('নোটিফিকেশন কেন্দ্র'),
            'subheading' => __t('সব সাম্প্রতিক খবর'),
            'notifications' => $notifications,
        ]);
    }

    public function readAll(Request $request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $user = $request->user();
        $user->unreadNotifications()
            ->where(fn ($q) => $q->whereNull('data->icon')->orWhere('data->icon', '!=', 'forum'))
            ->get()
            ->each(fn ($notification) => $notification->markAsRead());
        Cache::forget('hiba.msgcounts.'.$user->id);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('status', __t('সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত হয়েছে।'));
    }
}
