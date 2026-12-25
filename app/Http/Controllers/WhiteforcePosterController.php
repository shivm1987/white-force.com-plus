<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WhiteforcePosterController extends Controller
{
    private string $pageId = '100158924961655';
    private string $accessToken = 'EAANAr6rRFUYBSjuqh6Ei5BgGo8zrgt8zfggfZB9iEBAq1iy6XuLtBOrRKLyXUmm9lcSisE4n0uoG1aZCmAixbsn6cqAxJpkOuhZBpZB9kWqv7aKTlflODm305sxegwqEKZCTtAPeh578ubkNsfMAbOTfDpwaWgtj3f2zk4Ii8UeCSkInG8tahn28ZATLQhgmlZBZAjUZD';

    /**
     * Display Whiteforce Job Posters with Position & Location Filters
     */
    public function index(Request $request)
    {
        // Allow manual refresh to bypass cache
        if ($request->has('refresh') && $request->refresh == 1) {
            Cache::forget('whiteforce_fb_posters_cache');
            return redirect()->route('whiteforce.posters');
        }

        // Cache API response for 60 minutes for high speed
        $allPosters = Cache::remember('whiteforce_fb_posters_cache', 3600, function () {
            return $this->fetchPostersFromGraphApi();
        });

        // Collect unique positions and locations for dropdown filters
        $positions = collect($allPosters)->pluck('position')->filter(fn($p) => !empty($p) && $p !== 'Job Opening')->unique()->sort()->values();
        $locations = collect($allPosters)->pluck('location')->filter(fn($l) => !empty($l) && $l !== 'Pan India')->unique()->sort()->values();

        // Apply filters
        $filtered = collect($allPosters);

        if ($request->filled('position')) {
            $filtered = $filtered->filter(function ($item) use ($request) {
                return stripos($item['position'], $request->position) !== false;
            });
        }

        if ($request->filled('location')) {
            $filtered = $filtered->filter(function ($item) use ($request) {
                return stripos($item['location'], $request->location) !== false;
            });
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $filtered = $filtered->filter(function ($item) use ($s) {
                return stripos($item['message'], $s) !== false
                    || stripos($item['position'], $s) !== false
                    || stripos($item['location'], $s) !== false;
            });
        }

        $totalCount = $filtered->count();

        // Manual pagination for collections (12 items per page)
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 12;
        $currentPageItems = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $posters = new LengthAwarePaginator(
            $currentPageItems,
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('pages.posters.whiteforce_posters', compact('posters', 'positions', 'locations', 'totalCount'));
    }

    /**
     * Stream / Force Download Poster image directly to user machine
     */
    public function downloadPoster(Request $request)
    {
        $imageUrl = $request->query('url');
        if (empty($imageUrl)) {
            return back()->with('error', 'Poster URL is missing.');
        }

        $positionName = $request->query('position', 'Job_Poster');
        $safeName = 'Whiteforce_' . Str::slug($positionName, '_') . '_' . time() . '.jpg';

        try {
            $response = Http::timeout(20)->get($imageUrl);
            if ($response->successful()) {
                return response($response->body(), 200, [
                    'Content-Type' => 'image/jpeg',
                    'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
                    'Cache-Control' => 'no-cache, private',
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Poster download error: ' . $e->getMessage());
        }

        // Fallback: redirect directly to image URL
        return redirect()->away($imageUrl);
    }

    /**
     * Fetch and normalize posts from Meta Graph API
     */
    private function fetchPostersFromGraphApi(): array
    {
        $posters = [];

        try {
            $url = "https://graph.facebook.com/v25.0/{$this->pageId}";
            $response = Http::timeout(35)->get($url, [
                'fields' => 'name,posts.limit(200){message,full_picture,created_time,updated_time,permalink_url,attachments{media,type}}',
                'access_token' => $this->accessToken,
            ]);

            if ($response->successful()) {
                $rawPosts = $response->json('posts.data') ?? [];

                foreach ($rawPosts as $post) {
                    $message = $post['message'] ?? '';
                    $image = $post['full_picture'] ?? null;

                    // Check if high-res image is in attachments
                    if (!empty($post['attachments']['data'][0]['media']['image']['src'])) {
                        $image = $post['attachments']['data'][0]['media']['image']['src'];
                    }

                    // Only keep posts with an image/poster
                    if (empty($image)) {
                        continue;
                    }

                    $parsed = $this->parseMessage($message);

                    $posters[] = [
                        'id'           => $post['id'] ?? uniqid(),
                        'position'     => $parsed['position'],
                        'location'     => $parsed['location'],
                        'message'      => $message,
                        'short_msg'    => Str::limit(strip_tags($message), 140),
                        'image_url'    => $image,
                        'permalink'    => $post['permalink_url'] ?? 'https://www.facebook.com/thewhiteforce',
                        'created_time' => !empty($post['created_time']) ? \Carbon\Carbon::parse($post['created_time'])->format('d M Y, h:i A') : 'Recent',
                        'date_raw'     => $post['created_time'] ?? null,
                    ];
                }
            } else {
                \Log::error('Facebook API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            \Log::error('Facebook API Fetch Exception: ' . $e->getMessage());
        }

        return $posters;
    }

    /**
     * Smart Extraction of Position and Location from Facebook Post Message
     */
    private function parseMessage(string $msg): array
    {
        $pos = 'Job Opening';
        $loc = 'Pan India';

        if (empty($msg)) {
            return ['position' => $pos, 'location' => $loc];
        }

        // ── 1. Position Extraction ───────────────────────────────────────────
        if (preg_match('/(?:we[\s’\']re\s*hiring|we\s*are\s*hiring|hiring)\s*[:|–\-]\s*([^\r\n!|–\-]+)/iu', $msg, $m)) {
            $clean = trim($m[1], " \t\n\r\0\x0B!-–|");
            if (!empty($clean) && strlen($clean) > 2 && strlen($clean) < 60) {
                $pos = ucwords(strtolower($clean));
            }
        } elseif (preg_match('/(?:role|designation|position|job\s*title)\s*[:\-]\s*([^\r\n,]+)/i', $msg, $m)) {
            $clean = trim($m[1], " \t\n\r\0\x0B!-–|,");
            if (!empty($clean) && strlen($clean) > 2 && strlen($clean) < 60) {
                $pos = ucwords(strtolower($clean));
            }
        } elseif (preg_match('/(?:hiring|opening\s*for)\s+([a-zA-Z\s\/]{3,35})(?:\s+in|\s+for|\s*!|\s*\n)/i', $msg, $m)) {
            $candidate = trim($m[1]);
            if (!in_array(strtolower($candidate), ['experienced', 'multiple', 'immediate', 'urgent', 'freshers', 'now', 'candidates'])) {
                $pos = ucwords(strtolower($candidate));
            }
        }

        // ── 2. Location Extraction ───────────────────────────────────────────
        if (preg_match('/(?:location|job\s*location|work\s*location)\s*[:\-]\s*([^\r\n,]+)/i', $msg, $m)) {
            $cleanLoc = trim($m[1], " \t\n\r\0\x0B!-–|,📍");
            if (!empty($cleanLoc)) {
                $loc = ucwords(strtolower($cleanLoc));
            }
        } else {
            // City dictionary check
            $cities = [
                'Bangalore', 'Bengaluru', 'Mumbai', 'Pune', 'Delhi', 'Noida', 'Gurugram', 'Gurgaon',
                'Hyderabad', 'Chennai', 'Kolkata', 'Ahmedabad', 'Surat', 'Indore', 'Bhopal', 'Jaipur',
                'Lucknow', 'Chandigarh', 'Thane', 'Bharuch', 'Vesu', 'Nagpur', 'Vadodara', 'Navi Mumbai',
                'Coimbatore', 'Kochi', 'Patna', 'Bhubaneswar', 'Visakhapatnam'
            ];
            foreach ($cities as $city) {
                if (stripos($msg, $city) !== false) {
                    $loc = ($city === 'Bengaluru') ? 'Bangalore' : $city;
                    break;
                }
            }
        }

        return [
            'position' => $pos,
            'location' => $loc,
        ];
    }
}
