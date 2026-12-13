<?php

namespace App\Http\Controllers;

use App\Support\Seo;

/** v16 — sitemap.xml ও robots.txt (অ্যাডমিন থেকে চালু/বন্ধ ও সম্পাদনযোগ্য) */
class SeoController extends Controller
{
    public function sitemap()
    {
        abort_unless(setting_bool('seo.sitemap', true), 404);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach (Seo::urls() as $u) {
            $xml .= '  <url><loc>' . htmlspecialchars($u['loc'], ENT_XML1) . '</loc>';
            if (! empty($u['lastmod'])) {
                $xml .= '<lastmod>' . $u['lastmod'] . '</lastmod>';
            }
            $xml .= '<changefreq>' . ($u['changefreq'] ?? 'weekly') . '</changefreq>';
            $xml .= '<priority>' . ($u['priority'] ?? '0.5') . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $custom = (string) setting('seo.robots', "User-agent: *\nAllow: /");

        $body = $custom . "\n";
        if (setting_bool('seo.sitemap', true)) {
            $body .= 'Sitemap: ' . url('/sitemap.xml') . "\n";
        }

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
