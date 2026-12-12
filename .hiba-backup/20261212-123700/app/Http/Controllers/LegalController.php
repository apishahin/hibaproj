<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use App\Models\Partner;

class LegalController extends Controller
{
    public function show(string $page)
    {
        $pages = [
            'privacy' => ['গোপনীয়তা নীতি', 'আপনার তথ্য কীভাবে সংগ্রহ, ব্যবহার ও সুরক্ষিত রাখা হয়।'],
            'terms' => ['ব্যবহারের শর্তাবলি', 'হীবা ব্যবহারের নিয়ম ও দায়সীমা।'],
            'charter' => ['কমিউনিটি সনদ', 'মর্যাদা, সম্মান ও নিরাপত্তার অঙ্গীকার।'],
            'partners' => ['সহযোগী সংস্থা', 'হীবার সাথে কাজ করা সংস্থাগুলো।'],
        ];
        abort_unless(isset($pages[$page]), 404);

        // অ্যাডমিন একই slug-এ CMS পেজ বানালে সেটিই দেখাবে (কোড না ছুঁয়ে লেখা বদলানো যায়)
        if ($cms = CmsPage::published()->where('slug', $page)->first()) {
            return view('public.cms-page', [
                'title' => ($cms->meta_title ?: $cms->title_bn).' — হীবা',
                'activeNav' => 'cms',
                'page' => $cms,
            ]);
        }

        return view('public.legal', [
            'title' => $pages[$page][0].' — হীবা',
            'page' => $page,
            'heading' => $pages[$page][0],
            'lede' => $pages[$page][1],
            'sections' => $this->sections($page),
            'partners' => $page === 'partners' ? Partner::where('is_active', true)->get() : collect(),
        ]);
    }

    public function how()
    {
        return view('public.how-it-works', [
            'title' => 'কিভাবে কাজ করে — হীবা',
            'activeNav' => 'pages.how',
        ]);
    }

    private function sections(string $page): array
    {
        return match ($page) {
            'privacy' => [
                ['title' => 'আমরা কী তথ্য সংগ্রহ করি', 'body' => 'নিবন্ধনের সময় নাম, মোবাইল নম্বর ও এলাকা সংগ্রহ করা হয়। আপনার ফোন নম্বর কখনোই অন্য সদস্যের কাছে প্রকাশ করা হয় না।'],
                ['title' => 'তথ্যের ব্যবহার', 'body' => 'শুধু হস্তান্তর সমন্বয়, নিরাপত্তা যাচাই ও প্ল্যাটফর্মের স্বচ্ছতা প্রতিবেদনের জন্য তথ্য ব্যবহৃত হয়।'],
                ['title' => 'আপনার অধিকার', 'body' => 'যেকোনো সময় আপনার অ্যাকাউন্ট ডাউনলোড, সংশোধন বা মুছে ফেলার অনুরোধ করতে পারেন — সহায়তা ডেস্কের মাধ্যমে।'],
            ],
            'terms' => [
                ['title' => 'সদস্যতার শর্ত', 'body' => 'হীবা ব্যবহার করতে হলে আপনাকে কমিউনিটি সনদে সম্মতি দিতে হবে এবং সঠিক তথ্য প্রদান করতে হবে।'],
                ['title' => 'নিষিদ্ধ কাজ', 'body' => 'অবৈধ পণ্য, ক্ষতিকর বস্তু বা প্রতারণামূলক তালিকা প্রকাশ করা সম্পূর্ণ নিষিদ্ধ।'],
                ['title' => 'দায়সীমা', 'body' => 'হীবা একটি সহযোগিতা প্ল্যাটফর্ম; হস্তান্তরের সময় নিরাপত্তা বিধি মেনে চলা সদস্যের নিজের দায়িত্ব।'],
            ],
            'charter' => [
                ['title' => 'মর্যাদা', 'body' => 'প্রত্যেক সদস্য সম্মানের সাথে কথা বলবেন; সহায়তা গ্রহীতা কখনো অপমানিত হবেন না।'],
                ['title' => 'গোপনীয়তা', 'body' => 'অন্য সদস্যের পরিচয়, ঠিকানা বা ফোন নম্বর অনুমতি ছাড়া শেয়ার করা যাবে না।'],
                ['title' => 'নিরাপত্তা', 'body' => 'হস্তান্তর কেবল যাচাইকৃত সেফ হাবে, মধ্যস্থতাকারীর উপস্থিতিতে সম্পন্ন হবে।'],
                ['title' => 'স্বচ্ছতা', 'body' => 'প্রতিটি তহবিল ও হস্তান্তরের হিসাব সর্বজনীন — কোনো গোপন লেনদেন নয়।'],
            ],
            default => [],
        };
    }
}
