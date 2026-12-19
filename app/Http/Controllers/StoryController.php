<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoryController extends Controller
{
    public function index()
    {
        $query = Story::approved()->with('author', 'category')->latest();
        if (auth()->check()) {
            $userId = (int) auth()->id();
            $query->withExists(['lovers as is_loved' => fn ($lovers) => $lovers->where('users.id', $userId)]);
        }

        return view('public.stories', [
            'title' => __t('কৃতজ্ঞতা ও গল্প — হীবা'),
            'activeNav' => 'stories.index',
            'stories' => $query->paginate(9),
        ]);
    }

    public function show(Request $request, Story $story)
    {
        abort_unless($story->status === 'approved', 404);
        $story->load(['author', 'category']);
        $isLoved = $request->user()
            ? $story->lovers()->where('users.id', $request->user()->id)->exists()
            : false;

        return view('public.story-show', [
            'title' => ($story->title ? content_t($story->title).' — ' : '').__t('কৃতজ্ঞতা ও গল্প — হীবা'),
            'activeNav' => 'stories.index',
            'story' => $story,
            'isLoved' => $isLoved,
        ]);
    }

    public function toggleLove(Request $request, Story $story)
    {
        abort_unless($story->status === 'approved', 404);
        $userId = (int) $request->user()->id;

        $isLoved = DB::transaction(function () use ($story, $userId): bool {
            $locked = Story::query()->whereKey($story->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($locked->status === 'approved', 404);

            $existing = DB::table('story_likes')
                ->where('story_id', $locked->id)
                ->where('user_id', $userId)
                ->exists();

            if ($existing) {
                DB::table('story_likes')->where('story_id', $locked->id)->where('user_id', $userId)->delete();
                DB::table('stories')->where('id', $locked->id)->where('likes_count', '>', 0)->decrement('likes_count');
                return false;
            }

            DB::table('story_likes')->insert([
                'story_id' => $locked->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('stories')->where('id', $locked->id)->increment('likes_count');
            return true;
        });

        $destination = $request->input('return_to') === 'index'
            ? route('stories.index')
            : route('stories.show', $story);

        return redirect($destination)
            ->with('status', $isLoved ? __t('আপনার ভালোবাসা যোগ হয়েছে।') : __t('আপনার ভালোবাসা সরানো হয়েছে।'));
    }

    public function create()
    {
        return view('member.story-create', [
            'title' => __t('গল্প শেয়ার করুন — হীবা'),
            'heading' => __t('কৃতজ্ঞতার গল্প'),
            'subheading' => __t('আপনার অভিজ্ঞতা অন্যদের সাহস দেবে'),
            'categories' => Category::active()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['required', 'string', 'min:30', 'max:4000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        Story::create($data + [
            'author_id' => $request->user()->id,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => 'pending',
        ]);

        return redirect()->route('stories.index')
            ->with('status', __t('ধন্যবাদ! আপনার গল্প পর্যালোচনার পর প্রকাশিত হবে।'));
    }
}
