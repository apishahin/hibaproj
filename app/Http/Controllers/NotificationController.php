<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    public function feed(Request $request): JsonResponse
    {
        $page = $request->user()->notifications()->latest()->paginate(20);

        return response()->json([
            'items' => $page->getCollection()->map(fn ($notification) => [
                'id' => (string) $notification->id,
                'title' => (string) ($notification->data['title'] ?? __t('নোটিফিকেশন')),
                'body' => (string) ($notification->data['body'] ?? ''),
                'icon' => (string) ($notification->data['icon'] ?? 'notifications'),
                'url' => $this->safeUrl($notification->data['url'] ?? null, $request),
                'created_at' => $notification->created_at?->locale(app()->getLocale())->diffForHumans(),
                'read' => $notification->read_at !== null,
            ])->values(),
            'current_page' => $page->currentPage(),
            'has_more' => $page->hasMorePages(),
        ]);
    }

    public function markRead(Request $request, string $notification): JsonResponse
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        if ($record->read_at === null) {
            $record->markAsRead();
            Cache::forget('hiba.msgcounts.'.$request->user()->id);
        }

        return response()->json(['ok' => true]);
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

    public function index()
    {
        return view('member.notifications', [
            'title' => __t('নোটিফিকেশন — হীবা'),
            'heading' => __t('নোটিফিকেশন কেন্দ্র'),
            'subheading' => __t('সব সাম্প্রতিক খবর'),
            'notifications' => auth()->user()->notifications()->paginate(15),
        ]);
    }

    public function readAll()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();
        \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.'.$user->id);

        return back()->with('status', __t('সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত হয়েছে।'));
    }
}
