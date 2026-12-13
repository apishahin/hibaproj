<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index()
    {
        return view('public.stories', [
            'title' => __t('কৃতজ্ঞতা ও গল্প — হীবা'),
            'activeNav' => 'stories.index',
            'stories' => Story::approved()->with('author', 'category')->latest()->paginate(9),
        ]);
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
