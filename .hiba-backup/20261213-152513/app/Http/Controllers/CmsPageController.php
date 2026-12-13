<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;

class CmsPageController extends Controller
{
    public function show(CmsPage $page)
    {
        abort_unless($page->is_published, 404);

        return view('public.cms-page', [
            'title' => ($page->meta_title ?: $page->title_bn).__t(' — হীবা'),
            'activeNav' => 'cms',
            'page' => $page,
        ]);
    }
}
