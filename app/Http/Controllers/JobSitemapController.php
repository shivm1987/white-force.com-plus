<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class JobSitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('job_sitemap_xml', now()->addHours(1), function () {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            Position::where('is_active', 1)
                ->where('is_close', 0)
                ->whereNotNull('position_name')
                ->where('created_at', '>=', now()->subMonths(3))
                ->where('close_date', '>=', now())
                ->orderByDesc('updated_at')
                ->select(['id', 'position_name', 'updated_at'])
                ->chunk(1000, function ($jobs) use (&$xml) {
                    foreach ($jobs as $job) {
                        $xml .= "  <url>\n";
                        $xml .= "<loc>" . "https://white-force.com/job-description/" . $job->id . "/whiteforce" . "</loc>\n";
                        $xml .= " <lastmod>" . $job->updated_at->toDateString() . "</lastmod>\n";
                        $xml .= "    <changefreq>weekly</changefreq>\n";
                        $xml .= "    <priority>0.8</priority>\n";
                        $xml .= "  </url>\n";
                    }
                });

            $xml .= '</urlset>';
            return $xml;
        });
        return response($xml, 200)->header('Content-Type', 'text/xml; charset=UTF-8');
    }
}
