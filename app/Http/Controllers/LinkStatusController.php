<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LinkStatusController extends Controller
{
    public function index(): JsonResponse
    {
        $status = Cache::remember('link-status', now()->addMinutes(10), function () {
            $links = config('portfolio.status_links', []);
            if (! $links) {
                return [];
            }

            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn ($url) => $pool->as($url)->timeout(6)->withHeaders(['User-Agent' => 'portfolio-status'])->get($url),
                $links
            ));

            $out = [];
            foreach ($links as $url) {
                $r = $responses[$url] ?? null;
                $out[$url] = ($r instanceof \Illuminate\Http\Client\Response && $r->status() < 500) ? 'up' : 'unknown';
            }

            return $out;
        });

        return response()->json($status)->header('Cache-Control', 'public, max-age=300');
    }
}
