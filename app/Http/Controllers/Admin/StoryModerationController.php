<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryModerationController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['pending', 'approved', 'rejected', 'all'], true) ? $request->query('tab') : 'pending';
        $search = trim((string) $request->query('q', ''));
        $stories = Story::with(['author', 'category'])
            ->when($tab !== 'all', fn ($q) => $q->where('status', $tab))
            ->when($search !== '', fn ($q) => $q->where(function ($where) use ($search) {
                $where->where('title', 'like', '%'.$search.'%')
                    ->orWhere('body', 'like', '%'.$search.'%')
                    ->orWhereHas('author', fn ($author) => $author->where('name', 'like', '%'.$search.'%'));
            }))
            ->latest()->paginate(12)->withQueryString();
        return view('admin.story-moderation', [
            'title' => __t('কৃতজ্ঞতার গল্প মডারেশন — হীবা'), 'activeNav' => 'admin.stories.review', 'tab' => $tab,
            'stories' => $stories, 'search' => $search,
            'counts' => ['pending' => Story::where('status', 'pending')->count(), 'approved' => Story::where('status', 'approved')->count(), 'rejected' => Story::where('status', 'rejected')->count()],
        ]);
    }

    public function update(Request $request, Story $story)
    {
        $data = $request->validate(['title' => ['nullable', 'string', 'max:120'], 'body' => ['required', 'string', 'min:30', 'max:4000']]);
        $story->update($data);
        AuditLog::record('story.edited', $request->user()->id, Story::class, $story->id);
        return back()->with('status', __t('গল্পের সম্পাদনা সংরক্ষিত হয়েছে।'));
    }

    public function decide(Request $request, Story $story, string $status)
    {
        abort_unless(in_array($status, ['approved', 'rejected'], true), 404);
        $story->update(['status' => $status]);
        AuditLog::record('story.'.$status, $request->user()->id, Story::class, $story->id);
        return back()->with('status', $status === 'approved' ? __t('গল্পটি প্রকাশিত হয়েছে।') : __t('গল্পটি প্রত্যাখ্যান করা হয়েছে।'));
    }

    public function destroy(Request $request, Story $story)
    {
        AuditLog::record('story.deleted', $request->user()->id, Story::class, $story->id);
        $story->delete();
        return back()->with('status', __t('গল্পটি মুছে ফেলা হয়েছে।'));
    }
}
