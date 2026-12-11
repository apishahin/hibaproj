<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        return view('member.notifications', [
            'title' => 'নোটিফিকেশন — হীবা',
            'heading' => 'নোটিফিকেশন কেন্দ্র',
            'subheading' => 'সব সাম্প্রতিক খবর',
            'notifications' => auth()->user()->notifications()->paginate(15),
        ]);
    }

    public function readAll()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত হয়েছে।');
    }
}
